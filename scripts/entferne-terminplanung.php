<?php
declare(strict_types=1);

/**
 * Einmaliges Aufräumen nach dem Entfernen der Terminplanung (30.11.2026).
 *
 * Löscht die fünf Tabellen, die nur die Terminplanung gebraucht hat:
 * notifications, booking_log, bookings, slots, students. Alles andere –
 * Sarahs Zugang, die Videos – bleibt unberührt. Darin standen nur Testdaten
 * (Nils, 30.11.2026).
 *
 * Gedacht für die PRODUKTIONSDATENBANK, auf der migrate.php nie laufen darf.
 * Vorher legt das Skript eine Kopie der Datenbank neben die Datei
 * (database.sqlite.vor-terminplanung-entfernt-<Zeitstempel>.bak).
 * Mehrfach aufrufen schadet nicht: Gibt es die Tabellen nicht mehr, tut es
 * nichts.
 *
 * Aufruf lokal:      php scripts/entferne-terminplanung.php
 * Auf dem Server:    cd /docker/fahrlehrerin-sarah && \
 *                    docker compose -f deploy/docker-compose.yml exec app \
 *                        php scripts/entferne-terminplanung.php
 */

require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/Database.php';

const ALTE_TABELLEN = ['notifications', 'booking_log', 'bookings', 'slots', 'students'];

$pfad = (string) config('db.sqlite_path');
$pdo  = Database::connection();

// fetchAll statt fetchColumn: Eine nicht ganz ausgelesene Abfrage zählt für
// SQLite als laufend, und dann verweigert VACUUM INTO die Sicherung.
$tabellen  = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table'")
    ->fetchAll(PDO::FETCH_COLUMN);
$vorhanden = [];
foreach (array_intersect(ALTE_TABELLEN, $tabellen) as $tabelle) {
    $vorhanden[$tabelle] = (int) $pdo->query("SELECT COUNT(*) FROM $tabelle")->fetchAll(PDO::FETCH_COLUMN)[0];
}

if ($vorhanden === []) {
    echo "✓ Nichts zu tun – die Tabellen der Terminplanung gibt es nicht (mehr).\n";
    exit(0);
}

// Sicherung über SQLite selbst statt per copy(): VACUUM INTO schreibt einen
// in sich stimmigen Stand, auch wenn gerade jemand die Seite aufruft.
$sicherung = $pfad . '.vor-terminplanung-entfernt-' . date('Ymd-His') . '.bak';
$pdo->prepare('VACUUM INTO ?')->execute([$sicherung]);
echo "✓ Sicherung: $sicherung\n";

$pdo->exec('PRAGMA foreign_keys = OFF');
$pdo->beginTransaction();
foreach (array_keys($vorhanden) as $tabelle) {
    $pdo->exec("DROP TABLE IF EXISTS $tabelle");
}
$pdo->commit();
$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec('VACUUM');

foreach ($vorhanden as $tabelle => $anzahl) {
    printf("✓ %-14s entfernt (%d Zeilen)\n", $tabelle, $anzahl);
}

// Wer danach Dateirechte braucht (Server: UID 33), bekommt sie vom
// Deploy-Skript, das bei jedem Lauf `chown -R 33:33 storage` macht.
