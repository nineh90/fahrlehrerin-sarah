<?php
declare(strict_types=1);

/**
 * Der Weg in die Schaltzentrale ohne gültiges Passwort:
 *   /admin/zugang/{schlüssel}     Passwort über einen Link vergeben
 *                                 (Einladung oder Zurücksetzen)
 *   /admin/passwort-vergessen     Link per Mail anfordern
 *
 * Beide Seiten sind ohne Anmeldung erreichbar – darum geht es ja.
 */
final class AdminAccessController
{
    /** Anforderungen pro Sitzung und Stunde, bevor Schluss ist. */
    private const MAX_RESETS = 3;

    // -----------------------------------------------------------------------
    // Passwort über einen Link setzen
    // -----------------------------------------------------------------------

    public function show(string $token): void
    {
        $admin = Admin::findByToken($token);

        render('admin/zugang-setzen', [
            'title' => $admin !== null && $admin['token_purpose'] === 'einladung'
                ? 'Willkommen' : 'Neues Passwort',
            'admin' => $admin,
            'token' => $token,
        ], 'admin/auth-layout');
    }

    public function store(string $token): void
    {
        verify_csrf();

        $admin = Admin::findByToken($token);
        if ($admin === null) {
            // Die Seite selbst erklärt, was zu tun ist.
            redirect('/admin/zugang/' . rawurlencode($token));
        }

        $fehler = Admin::validatePassword(
            (string) ($_POST['new'] ?? ''),
            (string) ($_POST['repeat'] ?? '')
        );
        if ($fehler !== null) {
            set_flash('error', $fehler);
            redirect('/admin/zugang/' . $token);
        }

        $warEinladung = $admin['token_purpose'] === 'einladung';
        Admin::setPassword((int) $admin['id'], (string) $_POST['new']);

        // Wer gerade sein Passwort gesetzt hat, muss es nicht sofort noch
        // einmal eintippen. Eine andere Sitzung im selben Browser (jemand
        // anderes war hier angemeldet) wird dabei ersetzt.
        Auth::logout();
        Auth::loginById((int) $admin['id']);

        set_flash('success', $warEinladung
            ? 'Dein Zugang ist eingerichtet. Willkommen in der Schaltzentrale!'
            : 'Dein neues Passwort gilt ab sofort.');
        redirect('/admin');
    }

    // -----------------------------------------------------------------------
    // Passwort vergessen
    // -----------------------------------------------------------------------

    public function forgot(): void
    {
        if (Auth::check()) {
            redirect('/admin/passwort');
        }

        render('admin/passwort-vergessen', ['title' => 'Passwort vergessen'], 'admin/auth-layout');
    }

    /**
     * Die Antwort ist IMMER DIESELBE, ob es die Adresse gibt oder nicht – sonst
     * ließe sich hier ausprobieren, wer einen Zugang hat. Aus demselben Grund
     * sagt sie nicht, ob die Mail rausging; scheitert der Versand, steht das
     * in storage/mail.log, und die Agentur kann über „Zugänge" einen Link
     * erzeugen.
     */
    public function sendReset(): void
    {
        verify_csrf();

        if ($this->darfNochAnfordern()) {
            $admin = Admin::findByEmail((string) ($_POST['email'] ?? ''));
            if ($admin !== null) {
                $purpose = Admin::isPending($admin) ? 'einladung' : 'reset';
                $token   = Admin::issueToken((int) $admin['id'], $purpose);
                $purpose === 'einladung'
                    ? AccessMail::invitation($admin, $token, 'Die Schaltzentrale')
                    : AccessMail::reset($admin, $token);
            }
        }

        set_flash('success', 'Wenn es zu dieser Adresse einen Zugang gibt, ist ein Link '
            . 'unterwegs. Er gilt ' . Admin::RESET_HOURS . ' Stunden. Kommt nichts an, '
            . 'schau im Spam-Ordner nach oder frag die Agentur nach einem neuen Link.');
        redirect('/admin/login');
    }

    /** Bremse gegen Mailbomben auf Sarahs Postfach. */
    private function darfNochAnfordern(): bool
    {
        ensure_session();
        $jetzt = time();
        $liste = array_filter(
            (array) ($_SESSION['_reset_requests'] ?? []),
            static fn ($t) => (int) $t > $jetzt - 3600
        );
        if (count($liste) >= self::MAX_RESETS) {
            $_SESSION['_reset_requests'] = $liste;

            return false;
        }
        $liste[] = $jetzt;
        $_SESSION['_reset_requests'] = $liste;

        return true;
    }
}
