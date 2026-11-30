<?php
declare(strict_types=1);

/**
 * Gespeicherte Texte der Website (seit 30.11.2026).
 *
 * In der Tabelle steht NUR, was Sarah geändert hat. Alles andere kommt aus
 * dem Textverzeichnis unter app/Texte/ – dort steht der Text, wie die
 * Agentur ihn gesetzt hat. Wer einen Text wieder auf den Stand der Agentur
 * zurücksetzt, löscht damit seine Zeile; ändert die Agentur später den
 * Standardtext, kommt die Änderung dort also an.
 *
 * Pro Text zwei Fassungen:
 *   published  das, was Besucher sehen (NULL = Standardtext)
 *   draft      Entwurf aus der Vorschau, noch nicht freigegeben (NULL = keiner)
 *
 * Jede ersetzte veröffentlichte Fassung wandert nach text_history, damit
 * Sarah zu einer früheren zurückkann.
 *
 * DIE TABELLEN LEGEN SICH SELBST AN, wie bei Video und Admin – auf dem Server
 * läuft migrate.php nie.
 */
final class Text
{
    /** So viele frühere Fassungen werden je Text angeboten. */
    public const HISTORY_SHOWN = 5;

    private static bool $ready = false;

    /** @var array<string, array{published: ?string, draft: ?string}>|null */
    private static ?array $cache = null;

    private static function db(): PDO
    {
        $pdo = Database::connection();
        if (!self::$ready) {
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS texts (
                    key         TEXT PRIMARY KEY,
                    published   TEXT,
                    draft       TEXT,
                    updated_at  TEXT NOT NULL DEFAULT (datetime('now','localtime')),
                    updated_by  INTEGER
                )"
            );
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS text_history (
                    id          INTEGER PRIMARY KEY AUTOINCREMENT,
                    key         TEXT NOT NULL,
                    value       TEXT NOT NULL,
                    replaced_at TEXT NOT NULL DEFAULT (datetime('now','localtime')),
                    replaced_by INTEGER
                )"
            );
            $pdo->exec('CREATE INDEX IF NOT EXISTS idx_text_history_key ON text_history (key, id)');
            self::$ready = true;
        }

        return $pdo;
    }

    /** Alle gespeicherten Texte, einmal pro Request geladen. */
    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (self::db()->query('SELECT key, published, draft FROM texts') as $row) {
                self::$cache[$row['key']] = [
                    'published' => $row['published'],
                    'draft'     => $row['draft'],
                ];
            }
        }

        return self::$cache;
    }

    public static function published(string $key): ?string
    {
        return self::all()[$key]['published'] ?? null;
    }

    public static function draft(string $key): ?string
    {
        return self::all()[$key]['draft'] ?? null;
    }

    /**
     * Schreibt Entwürfe. $drafts: key => Entwurf (NULL = kein Entwurf).
     * Ob ein Entwurf vom veröffentlichten Stand abweicht, entscheidet der Aufrufer.
     *
     * @param array<string, ?string> $drafts
     */
    public static function saveDrafts(array $drafts, int $by): void
    {
        self::db();
        Database::transaction(function (PDO $pdo) use ($drafts, $by): void {
            $upsert = $pdo->prepare(
                "INSERT INTO texts (key, draft, updated_at, updated_by)
                 VALUES (?, ?, datetime('now','localtime'), ?)
                 ON CONFLICT(key) DO UPDATE SET draft = excluded.draft,
                     updated_at = excluded.updated_at, updated_by = excluded.updated_by"
            );
            foreach ($drafts as $key => $draft) {
                $upsert->execute([$key, $draft, $by]);
            }
            self::cleanup($pdo);
        });
        self::$cache = null;
    }

    /**
     * Veröffentlicht. $values: key => neuer Stand (NULL = Standardtext).
     * Löscht zugleich die Entwürfe dieser Texte.
     *
     * @param array<string, ?string> $values
     */
    public static function publish(array $values, int $by): void
    {
        self::db();
        Database::transaction(function (PDO $pdo) use ($values, $by): void {
            $alt = $pdo->prepare('SELECT published FROM texts WHERE key = ?');
            $history = $pdo->prepare('INSERT INTO text_history (key, value, replaced_by) VALUES (?, ?, ?)');
            $upsert = $pdo->prepare(
                "INSERT INTO texts (key, published, draft, updated_at, updated_by)
                 VALUES (?, ?, NULL, datetime('now','localtime'), ?)
                 ON CONFLICT(key) DO UPDATE SET published = excluded.published, draft = NULL,
                     updated_at = excluded.updated_at, updated_by = excluded.updated_by"
            );
            foreach ($values as $key => $value) {
                $alt->execute([$key]);
                $vorher = $alt->fetchColumn();
                $alt->closeCursor();
                if ($vorher === $value) {
                    $upsert->execute([$key, $value, $by]);
                    continue;
                }
                if (is_string($vorher)) {
                    $history->execute([$key, $vorher, $by]);
                }
                $upsert->execute([$key, $value, $by]);
            }
            self::cleanup($pdo);
        });
        self::$cache = null;
    }

    /** @param string[] $keys */
    public static function discardDrafts(array $keys): void
    {
        if ($keys === []) {
            return;
        }
        $platz = implode(',', array_fill(0, count($keys), '?'));
        $pdo = self::db();
        $pdo->prepare("UPDATE texts SET draft = NULL WHERE key IN ($platz)")->execute(array_values($keys));
        self::cleanup($pdo);
        self::$cache = null;
    }

    /**
     * Frühere veröffentlichte Fassungen, neueste zuerst, ohne Doppelte.
     * @param string[] $keys
     * @return array<string, list<array{value: string, replaced_at: string}>>
     */
    public static function history(array $keys): array
    {
        if ($keys === []) {
            return [];
        }
        $platz = implode(',', array_fill(0, count($keys), '?'));
        $stmt = self::db()->prepare(
            "SELECT key, value, replaced_at FROM text_history
             WHERE key IN ($platz) ORDER BY id DESC"
        );
        $stmt->execute(array_values($keys));

        $liste = [];
        foreach ($stmt->fetchAll() as $row) {
            $key = $row['key'];
            $liste[$key] ??= [];
            if (count($liste[$key]) >= self::HISTORY_SHOWN) {
                continue;
            }
            foreach ($liste[$key] as $schon) {
                if ($schon['value'] === $row['value']) {
                    continue 2;
                }
            }
            $liste[$key][] = ['value' => $row['value'], 'replaced_at' => $row['replaced_at']];
        }

        return $liste;
    }

    /**
     * Die zuletzt bearbeiteten Texte, neueste zuerst – für die Übersicht.
     * @return list<array{key: string, updated_at: string, has_draft: int, has_published: int, by_name: ?string, by_email: ?string}>
     */
    public static function recent(int $limit = 60): array
    {
        $stmt = self::db()->prepare(
            'SELECT t.key, t.updated_at,
                    t.draft IS NOT NULL     AS has_draft,
                    t.published IS NOT NULL AS has_published,
                    a.name AS by_name, a.email AS by_email
             FROM texts t LEFT JOIN admins a ON a.id = t.updated_by
             ORDER BY t.updated_at DESC LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Zeilen ohne Inhalt brauchen niemand – der Standardtext gilt dann ohnehin. */
    private static function cleanup(PDO $pdo): void
    {
        $pdo->exec('DELETE FROM texts WHERE published IS NULL AND draft IS NULL');
    }
}
