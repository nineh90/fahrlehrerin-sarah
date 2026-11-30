<?php
declare(strict_types=1);

/**
 * Session-basierte Anmeldung für die Schaltzentrale.
 *
 * Die Daten selbst liegen im Model `Admin`; hier geht es nur um die Sitzung.
 *
 * ZWEI PRÜFUNGEN BEI JEDEM AUFRUF, nicht nur beim Anmelden:
 *   1. Gibt es den Zugang noch? Wer entfernt wurde, fliegt beim nächsten
 *      Klick raus und nicht erst, wenn die Sitzung von selbst abläuft.
 *   2. Gilt noch das Passwort, mit dem die Sitzung begonnen hat? In der
 *      Sitzung steht ein Fingerabdruck des Passwort-Hashes. Ändert sich das
 *      Passwort – selbst geändert oder über „Passwort vergessen" –, sind alle
 *      ANDEREN Sitzungen dieses Zugangs damit beendet. Genau das will man,
 *      wenn man sein Passwort ändert, weil jemand anderes es kennt.
 */
final class Auth
{
    /** Mindestlänge für Passwörter. Steht am Model, hier nur weitergereicht. */
    public const MIN_PASSWORD_LENGTH = Admin::MIN_PASSWORD_LENGTH;

    /** Route, die auch bei erzwungenem Passwortwechsel erreichbar bleiben muss. */
    private const PASSWORD_PATH = '/admin/passwort';

    /** Im Lauf eines Requests nur einmal aus der Datenbank lesen. */
    private static ?array $current = null;

    /**
     * @return 'ok'|'falsch'|'gesperrt'
     */
    public static function attempt(string $email, string $password): string
    {
        ['admin' => $admin, 'locked' => $locked] = Admin::verifyLogin($email, $password);

        if ($admin === null) {
            return $locked ? 'gesperrt' : 'falsch';
        }

        self::startSession($admin);

        return 'ok';
    }

    /** Meldet einen Zugang direkt an – nach dem Setzen des Passworts über einen Link. */
    public static function loginById(int $id): void
    {
        $admin = Admin::find($id);
        if ($admin !== null) {
            self::startSession($admin);
        }
    }

    public static function check(): bool
    {
        return self::current() !== null;
    }

    /** @return ?array{id:int, email:string, name:string} */
    public static function user(): ?array
    {
        $admin = self::current();
        if ($admin === null) {
            return null;
        }

        return [
            'id'    => (int) $admin['id'],
            'email' => (string) $admin['email'],
            'name'  => (string) $admin['name'],
        ];
    }

    /**
     * Erzwingt Login; leitet sonst zur Login-Seite um.
     *
     * Steht das Einmalpasswort-Kennzeichen, geht es zusätzlich zwangsweise auf
     * die Passwortseite – ausgenommen die Seite selbst, sonst dreht sich die
     * Weiterleitung im Kreis.
     */
    public static function require(): void
    {
        if (!self::check()) {
            set_flash('error', 'Bitte zuerst anmelden.');
            redirect('/admin/login');
        }

        if (self::mustChangePassword() && current_path() !== self::PASSWORD_PATH) {
            set_flash('info', 'Dein Zugang läuft noch mit dem Startpasswort. '
                . 'Bitte vergib jetzt dein eigenes.');
            redirect(self::PASSWORD_PATH);
        }
    }

    /**
     * Läuft der Zugang noch mit dem Passwort aus der .env – UND soll das
     * erzwungen werden?
     *
     * Zwei Bedingungen mit Absicht: Die Datenbankspalte hält fest, DASS das
     * Passwort aus der .env stammt. Der Schalter `ADMIN_FORCE_PASSWORD_CHANGE`
     * entscheidet, ob daraus eine Sperre wird. Im Testbetrieb steht er auf
     * false – sonst vergibt die erste Person, die sich anmeldet, ein eigenes
     * Passwort und sperrt damit alle anderen aus. Vor dem Livegang auf true,
     * dann greift die Sperre sofort, ohne dass an der Datenbank etwas passieren
     * muss.
     */
    public static function mustChangePassword(): bool
    {
        if (!config('admin.force_password_change')) {
            return false;
        }
        $admin = self::current();

        return $admin !== null && (int) $admin['must_change_password'] === 1;
    }

    /**
     * Setzt ein neues Passwort. Gibt null bei Erfolg zurück, sonst die
     * Fehlermeldung.
     */
    public static function changePassword(string $current, string $new, string $repeat): ?string
    {
        $admin = self::current();
        if ($admin === null) {
            return 'Du bist nicht angemeldet.';
        }
        if (!password_verify($current, $admin['password_hash'])) {
            return 'Das aktuelle Passwort stimmt nicht.';
        }
        $fehler = Admin::validatePassword($new, $repeat);
        if ($fehler !== null) {
            return $fehler;
        }
        if ($new === $current) {
            return 'Das neue Passwort ist dasselbe wie das alte.';
        }

        Admin::setPassword((int) $admin['id'], $new);
        // Die eigene Sitzung läuft weiter (frische ID, neuer Fingerabdruck),
        // alle anderen dieses Zugangs sind damit beendet.
        self::startSession(Admin::find((int) $admin['id']));

        return null;
    }

    /** Prüft das Passwort der angemeldeten Person – vor Änderungen am eigenen Zugang. */
    public static function confirmPassword(string $password): bool
    {
        $admin = self::current();

        return $admin !== null && password_verify($password, $admin['password_hash']);
    }

    public static function logout(): void
    {
        ensure_session();
        unset($_SESSION['admin_id'], $_SESSION['admin_pw']);
        self::$current = null;
    }

    // -----------------------------------------------------------------------

    private static function startSession(array $admin): void
    {
        ensure_session();
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_pw'] = self::fingerprint($admin);
        self::$current = $admin;
    }

    /**
     * Fingerabdruck des Passwort-Hashes. Nicht der Hash selbst: Der hätte in
     * der Sitzungsdatei nichts zu suchen.
     */
    private static function fingerprint(array $admin): string
    {
        return hash('sha256', 'sitzung|' . $admin['password_hash']);
    }

    /** Der angemeldete Datensatz aus der Datenbank (nicht aus der Session). */
    private static function current(): ?array
    {
        if (self::$current !== null) {
            return self::$current;
        }

        ensure_session();
        if (empty($_SESSION['admin_id'])) {
            return null;
        }

        $admin = Admin::find((int) $_SESSION['admin_id']);
        if ($admin === null || !hash_equals(self::fingerprint($admin), (string) ($_SESSION['admin_pw'] ?? ''))) {
            // Zugang entfernt oder Passwort inzwischen geändert.
            unset($_SESSION['admin_id'], $_SESSION['admin_pw']);

            return null;
        }

        return self::$current = $admin;
    }
}
