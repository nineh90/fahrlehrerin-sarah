-- Fahrlehrerin Sarah – Datenbankschema (SQLite)
--
-- Wird von scripts/migrate.php eingespielt. Die DROP-Anweisungen machen den
-- Aufruf wiederholbar: jede Migration setzt die Datenbank neu auf.
-- ACHTUNG: Das löscht vorhandene Daten – im Demo-Betrieb ist das gewollt.

-- Die fünf Tabellen der Terminplanung (notifications, booking_log, bookings,
-- slots, students) gibt es seit dem 30.11.2026 nicht mehr. Ihre DROP-Zeilen
-- bleiben stehen, damit ein neuer Aufbau auch alte Datenbanken aufräumt.
DROP TABLE IF EXISTS videos;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS booking_log;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS slots;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS texts;
DROP TABLE IF EXISTS text_history;

-- Sarah selbst (Backend-Zugang).
--
-- must_change_password = 1 bedeutet: das Passwort stammt aus der .env und ist
-- damit ein Einmalpasswort. Solange die Eins steht, landet jeder Aufruf im
-- Adminbereich auf der Passwortseite – so kann der Zugang gar nicht dauerhaft
-- mit dem Passwort laufen, das im Klartext in einer Datei stand.
--
-- Seit dem 30.11.2026 mehrere Zugänge mit Einladungslink (app/Models/Admin.php).
-- password_hash = '!' heißt: eingeladen, Passwort noch nicht vergeben.
-- token_hash ist der SHA-256 des Schlüssels im Link, nie der Schlüssel selbst.
-- Die Spalten ab `name` legt Admin::db() auf älteren Datenbanken selbst an –
-- wer hier eine ergänzt, ergänzt sie dort in COLUMNS mit.
CREATE TABLE admins (
    id                   INTEGER PRIMARY KEY AUTOINCREMENT,
    email                TEXT NOT NULL UNIQUE,
    password_hash        TEXT NOT NULL,
    must_change_password INTEGER NOT NULL DEFAULT 0,
    password_changed_at  DATETIME,
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    name                 TEXT NOT NULL DEFAULT '',
    token_hash           TEXT,
    token_purpose        TEXT,
    token_expires_at     DATETIME,
    invited_by           INTEGER,
    last_login_at        DATETIME,
    failed_logins        INTEGER NOT NULL DEFAULT 0,
    locked_until         DATETIME
);

-- Sarahs Videos für die Startseite (SAR-129), eingetragen per Link unter
-- /admin/videos. Dieselbe Anweisung steht in app/Models/Video.php und legt
-- die Tabelle auf der Produktionsdatenbank beim ersten Zugriff an – dort
-- läuft migrate.php nie. Wer hier eine Spalte ändert, ändert sie dort mit.
CREATE TABLE IF NOT EXISTS videos (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    platform    TEXT    NOT NULL DEFAULT 'tiktok' CHECK (platform IN ('tiktok')),
    external_id TEXT    NOT NULL,
    url         TEXT    NOT NULL,
    caption     TEXT    NOT NULL DEFAULT '',
    title       TEXT,
    thumb_file  TEXT    NOT NULL,
    thumb_w     INTEGER NOT NULL,
    thumb_h     INTEGER NOT NULL,
    posted_at   TEXT    NOT NULL,
    visible     INTEGER NOT NULL DEFAULT 1,
    created_at  TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    UNIQUE (platform, external_id)
);

-- Texte der Website (30.11.2026). Nur Sarahs Änderungen stehen hier; der
-- Standardtext kommt aus app/Textverzeichnis/. Legt Text::db() auf dem
-- Server selbst an – migrate.php läuft dort nie.
CREATE TABLE IF NOT EXISTS texts (
    key         TEXT PRIMARY KEY,
    published   TEXT,
    draft       TEXT,
    updated_at  TEXT NOT NULL DEFAULT (datetime('now','localtime')),
    updated_by  INTEGER
);

CREATE TABLE IF NOT EXISTS text_history (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    key         TEXT NOT NULL,
    value       TEXT NOT NULL,
    replaced_at TEXT NOT NULL DEFAULT (datetime('now','localtime')),
    replaced_by INTEGER
);
CREATE INDEX IF NOT EXISTS idx_text_history_key ON text_history (key, id);
