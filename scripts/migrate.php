<?php
declare(strict_types=1);

/**
 * Migrationsskript: legt die SQLite-Datenbank an, spielt das Schema ein und
 * erstellt Sarahs Admin-Zugang.
 *
 * Aufruf:  php scripts/migrate.php
 *
 * Demo-Daten gibt es seit dem 30.11.2026 nicht mehr – sie bestanden nur aus
 * Fahrschüler:innen, Terminen und Buchungen, und die Terminplanung ist
 * entfernt. `--ohne-demo` wird deshalb stillschweigend ignoriert.
 */

require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/Database.php';

function out(string $msg): void
{
    fwrite(STDOUT, $msg . PHP_EOL);
}

/**
 * Zählt, was an Bestand da ist. Tabellen, die es noch nicht gibt (erster
 * Lauf), zählen als null – deshalb je Tabelle ein eigenes try.
 *
 * @return array<string,int> nur die Tabellen, in denen etwas steht
 */
function bestand(PDO $pdo): array
{
    $tabellen = [
        'videos'        => 'Videos',
        'students'      => 'alte Fahrschüler:innen',
        'slots'         => 'alte Termine',
        'bookings'      => 'alte Buchungen',
    ];

    $gefunden = [];
    foreach ($tabellen as $tabelle => $bezeichnung) {
        try {
            $anzahl = (int) $pdo->query("SELECT COUNT(*) FROM $tabelle")->fetchColumn();
            if ($anzahl > 0) {
                $gefunden[$bezeichnung] = $anzahl;
            }
        } catch (Throwable) {
            // Tabelle gibt es noch nicht – dann steht dort auch nichts drin.
        }
    }

    return $gefunden;
}

/**
 * Fragt nach, bevor Bestand gelöscht wird.
 *
 * Drei Ausgänge, und der dritte ist der wichtigste:
 *   - leere Datenbank        -> läuft ohne Rückfrage durch (erster Aufbau)
 *   - Bestand + Eingabe      -> es muss "LÖSCHEN" getippt werden
 *   - Bestand + keine Eingabe (Cronjob, Skript, docker exec ohne -it)
 *                            -> Abbruch. NICHT durchlaufen lassen: Genau so
 *                               sieht ein versehentlicher Aufruf aus.
 *
 * `--ja-wirklich` überspringt die Frage für den bewussten Skriptbetrieb.
 */
function bestaetigung_einholen(PDO $pdo, array $argv): void
{
    $vorhanden = bestand($pdo);
    if ($vorhanden === []) {
        return;   // nichts zu verlieren
    }

    out('');
    out('╭─ ACHTUNG ─────────────────────────────────────────────────╮');
    out('│ In dieser Datenbank stehen bereits Daten. Dieses Skript    │');
    out('│ spielt das Schema mit DROP TABLE ein – ALLES davon geht    │');
    out('│ verloren, es wird nichts ergänzt und nichts behalten.      │');
    out('╰───────────────────────────────────────────────────────────╯');
    out('');
    out('  Datenbank: ' . config('db.sqlite_path'));
    foreach ($vorhanden as $bezeichnung => $anzahl) {
        // sprintf polstert nach BYTES, nicht nach Zeichen. „Fahrschüler:innen"
        // hat wegen des Umlauts ein Byte mehr als Zeichen und stünde sonst um
        // genau diese Stelle versetzt. Also die Sollbreite um die Differenz
        // erhöhen.
        $zeichen = preg_split('//u', $bezeichnung, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $breite  = 28 + (strlen($bezeichnung) - count($zeichen));
        out(sprintf('  %-' . $breite . 's %d', $bezeichnung, $anzahl));
    }
    out('');

    if (in_array('--ja-wirklich', $argv, true)) {
        out('· --ja-wirklich angegeben, es wird nicht nachgefragt.');

        return;
    }

    // Ohne Eingabemöglichkeit wird NICHT gelöscht. Ein Cronjob oder ein
    // `docker compose exec` ohne -it landet hier – und beides ist mit
    // Sicherheit kein bewusster Löschbefehl.
    if (!stream_isatty(STDIN)) {
        out('✗ Abgebrochen: keine Eingabe möglich (kein Terminal).');
        out('  Gewollt? Dann mit --ja-wirklich noch einmal aufrufen.');
        exit(1);
    }

    fwrite(STDOUT, 'Wirklich alles löschen? Tippe LÖSCHEN: ');
    $antwort = trim((string) fgets(STDIN));

    if ($antwort !== 'LÖSCHEN') {
        out('✗ Abgebrochen, es wurde nichts verändert.');
        exit(1);
    }

    out('');
}

try {
    $pdo = Database::connection();
    out('✓ SQLite-Datenbank: ' . config('db.sqlite_path'));

    // 0) Bremse. Das Schema kommt mit DROP TABLE herein – dieser Aufruf ist
    //    also immer ein Totalverlust, nie eine Ergänzung – auf einer
    //    Datenbank mit Sarahs Videos und Texten der Super-GAU.
    // Kein Standardpasswort mehr in .env.example (30.11.2026) – das Repo ist
    // öffentlich. Ohne eigenen Wert gibt es keinen Zugang, statt eines leeren.
    if (strlen((string) config('admin.password')) < 10) {
        out('✗ ADMIN_PASSWORD in der .env fehlt oder ist kürzer als 10 Zeichen.');
        exit(1);
    }

    bestaetigung_einholen($pdo, $argv);

    // 1) Schema einspielen (setzt die Datenbank neu auf)
    $pdo->exec(file_get_contents(APP_ROOT . '/database/schema.sqlite.sql'));
    out('✓ Schema eingespielt.');

    // 2) Admin-Zugang für Sarah aus der .env.
    //    Das Passwort steht dort im Klartext, ist also ein EINMALpasswort:
    //    must_change_password = 1 zwingt Sarah beim ersten Anmelden zum Wechsel.
    $email = (string) config('admin.email');
    $hash  = password_hash((string) config('admin.password'), PASSWORD_DEFAULT);
    $pdo->prepare(
        'INSERT OR REPLACE INTO admins (email, password_hash, must_change_password)
         VALUES (?, ?, 1)'
    )->execute([$email, $hash]);
    out("✓ Admin-Zugang '$email' angelegt (Passwortwechsel beim ersten Anmelden).");

    $base = BASE_PATH !== '' ? BASE_PATH : '';
    out('');
    out('Fertig. Los geht es mit:  php -S localhost:8000 -t public');
    out('');
    out('  Admin (Sarah):   ' . $base . '/admin/login');
    out("    E-Mail:        $email");
    out('    Passwort:      (aus .env – ADMIN_PASSWORD)');
} catch (Throwable $e) {
    fwrite(STDERR, 'Fehler bei der Migration: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
