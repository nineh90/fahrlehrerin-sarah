<?php
declare(strict_types=1);

/**
 * Zugänge zur Schaltzentrale (30.11.2026).
 *
 * Bis dahin gab es genau einen Zugang, angelegt von migrate.php aus der .env.
 * Jetzt kann jede angemeldete Person weitere einladen – gedacht ist das für
 * Sarah selbst und die Agentur, nicht für eine Rollenverwaltung. Deshalb gibt
 * es keine Rollen: Wer drin ist, darf alles, was die Schaltzentrale kann.
 *
 * KEIN PASSWORT GEHT JE PER MAIL ODER IM KLARTEXT HERUM. Eingeladen wird mit
 * einem Link, über den die Person ihr Passwort selbst vergibt. Derselbe
 * Mechanismus trägt „Passwort vergessen". Gespeichert wird nur der SHA-256
 * des Schlüssels im Link – wer die Datenbank liest, kann damit nichts
 * anfangen. Der Link selbst wird genau einmal angezeigt (und, wenn der
 * Mailversand läuft, gemailt).
 *
 * DIE SPALTEN LEGEN SICH SELBST AN, wie bei Video::db(): Auf der
 * Produktionsdatenbank darf migrate.php nie laufen. `ALTER TABLE ADD COLUMN`
 * beim ersten Zugriff ist der Weg ohne Handgriff auf dem Server. Wer eine
 * Spalte ergänzt, ergänzt sie in COLUMNS und in database/schema.sqlite.sql.
 */
final class Admin
{
    /** Zeichen im Passwort. Kurz genug zum Merken, lang genug. */
    public const MIN_PASSWORD_LENGTH = 10;

    /** Wie lange ein Einladungslink gilt. Großzügig: Eingeladene lesen ihre Mail nicht sofort. */
    public const INVITE_HOURS = 7 * 24;

    /** Wie lange ein Link zum Zurücksetzen gilt. Kurz, weil er auf Zuruf entsteht. */
    public const RESET_HOURS = 2;

    /** Nach so vielen Fehlversuchen in Folge ist die Anmeldung kurz gesperrt … */
    public const MAX_FAILED_LOGINS = 5;

    /** … für so viele Minuten. Kurz genug, dass es niemanden aussperrt. */
    public const LOCK_MINUTES = 10;

    /** Platzhalter-Hash für Eingeladene, die noch kein Passwort haben. Passt zu keinem Passwort. */
    private const NO_PASSWORD = '!';

    /** Spalten, die nach dem ersten Schema dazugekommen sind. */
    private const COLUMNS = [
        'name'             => "TEXT NOT NULL DEFAULT ''",
        'token_hash'       => 'TEXT',
        'token_purpose'    => 'TEXT',
        'token_expires_at' => 'DATETIME',
        'invited_by'       => 'INTEGER',
        'last_login_at'    => 'DATETIME',
        'failed_logins'    => 'INTEGER NOT NULL DEFAULT 0',
        'locked_until'     => 'DATETIME',
    ];

    private static bool $ready = false;

    private static function db(): PDO
    {
        $pdo = Database::connection();
        if (!self::$ready) {
            $vorhanden = array_column($pdo->query('PRAGMA table_info(admins)')->fetchAll(), 'name');
            foreach (self::COLUMNS as $spalte => $definition) {
                if (!in_array($spalte, $vorhanden, true)) {
                    $pdo->exec("ALTER TABLE admins ADD COLUMN $spalte $definition");
                }
            }
            self::$ready = true;
        }

        return $pdo;
    }

    // -----------------------------------------------------------------------
    // Lesen
    // -----------------------------------------------------------------------

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM admins WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        // Groß/klein egal: „Sarah@…" und „sarah@…" sind dieselbe Person.
        $stmt = self::db()->prepare('SELECT * FROM admins WHERE lower(email) = lower(?)');
        $stmt->execute([trim($email)]);

        return $stmt->fetch() ?: null;
    }

    /** Alle Zugänge, älteste zuerst. */
    public static function all(): array
    {
        return self::db()->query(
            'SELECT a.*, i.name AS invited_by_name, i.email AS invited_by_email
               FROM admins a
          LEFT JOIN admins i ON i.id = a.invited_by
           ORDER BY a.id'
        )->fetchAll();
    }

    public static function count(): int
    {
        return (int) self::db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    }

    /** Hat die Person schon ein eigenes Passwort, oder wartet die Einladung noch? */
    public static function isPending(array $admin): bool
    {
        return $admin['password_hash'] === self::NO_PASSWORD;
    }

    /** Anzeigename: der Name, sonst die Adresse. */
    public static function label(array $admin): string
    {
        $name = trim((string) ($admin['name'] ?? ''));

        return $name !== '' ? $name : (string) $admin['email'];
    }

    // -----------------------------------------------------------------------
    // Anmelden
    // -----------------------------------------------------------------------

    /**
     * Prüft E-Mail und Passwort. Gibt den Datensatz zurück oder null.
     *
     * Die Sperre zählt pro Zugang, nicht pro Rechner: Wer Sarahs Passwort
     * durchprobiert, wechselt die IP schneller als wir sie zählen. Zehn
     * Minuten sind kurz genug, dass Sarah sich selbst nicht aussperrt, und
     * lang genug, dass Durchprobieren sinnlos wird.
     *
     * @return array{admin: ?array, locked: bool}
     */
    public static function verifyLogin(string $email, string $password): array
    {
        $admin = self::findByEmail($email);
        if ($admin === null) {
            // Gleiche Rechenzeit wie bei einem echten Zugang, damit sich an
            // der Antwortzeit nicht ablesen lässt, welche Adressen es gibt.
            password_hash($password, PASSWORD_DEFAULT);

            return ['admin' => null, 'locked' => false];
        }

        if ($admin['locked_until'] !== null && dt($admin['locked_until']) > new DateTimeImmutable('now')) {
            return ['admin' => null, 'locked' => true];
        }

        if (!password_verify($password, $admin['password_hash'])) {
            $fehler = (int) $admin['failed_logins'] + 1;
            $sperre = $fehler >= self::MAX_FAILED_LOGINS
                ? (new DateTimeImmutable('now'))->modify('+' . self::LOCK_MINUTES . ' minutes')->format('Y-m-d H:i:s')
                : null;
            self::db()->prepare(
                'UPDATE admins SET failed_logins = ?, locked_until = ? WHERE id = ?'
            )->execute([$sperre !== null ? 0 : $fehler, $sperre, $admin['id']]);

            return ['admin' => null, 'locked' => $sperre !== null];
        }

        self::db()->prepare(
            "UPDATE admins SET failed_logins = 0, locked_until = NULL,
                    last_login_at = datetime('now','localtime')
              WHERE id = ?"
        )->execute([$admin['id']]);

        return ['admin' => $admin, 'locked' => false];
    }

    // -----------------------------------------------------------------------
    // Einladen, Link erzeugen, Passwort setzen
    // -----------------------------------------------------------------------

    /**
     * Legt einen Zugang ohne Passwort an und gibt den Schlüssel für den
     * Einladungslink zurück.
     *
     * @return array{id: ?int, token: ?string, error: ?string}
     */
    public static function invite(string $name, string $email, int $invitedBy): array
    {
        $name  = trim($name);
        $email = trim($email);

        if ($name === '') {
            return ['id' => null, 'token' => null, 'error' => 'Bitte einen Namen angeben.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['id' => null, 'token' => null, 'error' => 'Das sieht nicht nach einer E-Mail-Adresse aus.'];
        }
        if (self::findByEmail($email) !== null) {
            return ['id' => null, 'token' => null, 'error' => 'Für diese Adresse gibt es schon einen Zugang.'];
        }

        self::db()->prepare(
            'INSERT INTO admins (email, name, password_hash, must_change_password, invited_by)
             VALUES (?, ?, ?, 0, ?)'
        )->execute([$email, $name, self::NO_PASSWORD, $invitedBy]);
        $id = (int) self::db()->lastInsertId();

        return ['id' => $id, 'token' => self::issueToken($id, 'einladung'), 'error' => null];
    }

    /**
     * Erzeugt einen neuen Link für einen bestehenden Zugang. Ein älterer
     * Link verfällt dabei – es gilt immer nur der zuletzt erzeugte.
     *
     * Wartet die Einladung noch, ist es wieder eine Einladung (7 Tage),
     * sonst ein Link zum Zurücksetzen (2 Stunden).
     */
    public static function issueToken(int $id, ?string $purpose = null): string
    {
        $admin   = self::find($id);
        $purpose ??= ($admin !== null && self::isPending($admin)) ? 'einladung' : 'reset';
        $hours   = $purpose === 'einladung' ? self::INVITE_HOURS : self::RESET_HOURS;

        $token = bin2hex(random_bytes(32));
        self::db()->prepare(
            'UPDATE admins SET token_hash = ?, token_purpose = ?, token_expires_at = ? WHERE id = ?'
        )->execute([
            hash('sha256', $token),
            $purpose,
            (new DateTimeImmutable('now'))->modify("+$hours hours")->format('Y-m-d H:i:s'),
            $id,
        ]);

        return $token;
    }

    /** Der Zugang zu einem noch gültigen Link, sonst null. */
    public static function findByToken(string $token): ?array
    {
        if (!preg_match('/^[0-9a-f]{64}$/', $token)) {
            return null;
        }
        $stmt = self::db()->prepare("SELECT * FROM admins WHERE token_hash = ?");
        $stmt->execute([hash('sha256', $token)]);
        $admin = $stmt->fetch() ?: null;

        if ($admin === null || $admin['token_expires_at'] === null
            || dt($admin['token_expires_at']) < new DateTimeImmutable('now')) {
            return null;
        }

        return $admin;
    }

    /** Gibt die Fehlermeldung zurück, wenn das Passwort nicht taugt, sonst null. */
    public static function validatePassword(string $new, string $repeat): ?string
    {
        if (mb_strlen($new) < self::MIN_PASSWORD_LENGTH) {
            return sprintf('Das Passwort muss mindestens %d Zeichen haben.', self::MIN_PASSWORD_LENGTH);
        }
        if ($new !== $repeat) {
            return 'Die beiden Passwörter stimmen nicht überein.';
        }

        return null;
    }

    /**
     * Setzt das Passwort und räumt alles auf, was am alten hing: Link,
     * Einmalpasswort-Kennzeichen, Sperre. Danach ist jeder Link verbraucht.
     */
    public static function setPassword(int $id, string $password): void
    {
        self::db()->prepare(
            "UPDATE admins
                SET password_hash = ?, must_change_password = 0,
                    password_changed_at = datetime('now','localtime'),
                    token_hash = NULL, token_purpose = NULL, token_expires_at = NULL,
                    failed_logins = 0, locked_until = NULL
              WHERE id = ?"
        )->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    // -----------------------------------------------------------------------
    // Eigene Daten, Entfernen
    // -----------------------------------------------------------------------

    /** @return ?string Fehlermeldung oder null */
    public static function updateProfile(int $id, string $name, string $email): ?string
    {
        $name  = trim($name);
        $email = trim($email);

        if ($name === '') {
            return 'Bitte einen Namen angeben.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Das sieht nicht nach einer E-Mail-Adresse aus.';
        }
        $andere = self::findByEmail($email);
        if ($andere !== null && (int) $andere['id'] !== $id) {
            return 'Diese Adresse gehört schon zu einem anderen Zugang.';
        }

        self::db()->prepare('UPDATE admins SET name = ?, email = ? WHERE id = ?')
            ->execute([$name, $email, $id]);

        return null;
    }

    public static function delete(int $id): void
    {
        $pdo = self::db();
        // Wer eingeladen wurde, bleibt – nur der Verweis auf die Einladende fällt weg.
        $pdo->prepare('UPDATE admins SET invited_by = NULL WHERE invited_by = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]);
    }
}
