<?php
declare(strict_types=1);

/**
 * /admin/zugaenge – wer in die Schaltzentrale darf.
 *
 * Jede angemeldete Person kann einladen, neue Links erzeugen und andere
 * entfernen. Rollen gibt es bewusst nicht: Die Schaltzentrale haben Sarah und
 * die Agentur, und beide sollen alles können (Nils, 30.11.2026).
 *
 * Zwei Grenzen, die nicht verhandelbar sind:
 *   - Den eigenen Zugang entfernt man hier nicht. Sonst sperrt man sich mit
 *     einem Fehlklick selbst aus.
 *   - Der letzte Zugang bleibt. Ohne ihn käme niemand mehr hinein, außer über
 *     die Kommandozeile auf dem Server.
 */
final class AdminUserController
{
    /** Unter diesem Schlüssel wartet ein frisch erzeugter Link auf seine einmalige Anzeige. */
    private const LINK_KEY = '_zugang_link';

    public function index(): void
    {
        Auth::require();

        ensure_session();
        $neuerLink = $_SESSION[self::LINK_KEY] ?? null;
        unset($_SESSION[self::LINK_KEY]);

        render('admin/zugaenge', [
            'title'     => 'Zugänge',
            'admins'    => Admin::all(),
            'me'        => Auth::user(),
            'neuerLink' => $neuerLink,
        ], 'admin/layout');
    }

    public function invite(): void
    {
        Auth::require();
        verify_csrf();

        $me = Auth::user();
        $ergebnis = Admin::invite(
            (string) ($_POST['name'] ?? ''),
            (string) ($_POST['email'] ?? ''),
            $me['id']
        );

        if ($ergebnis['error'] !== null) {
            set_flash('error', $ergebnis['error']);
            redirect('/admin/zugaenge');
        }

        $admin  = Admin::find($ergebnis['id']);
        $mailOk = AccessMail::invitation($admin, $ergebnis['token'], $me['name'] !== '' ? $me['name'] : $me['email']);
        $this->rememberLink($admin, $ergebnis['token'], 'einladung', $mailOk);

        redirect('/admin/zugaenge');
    }

    /** Neuer Link für einen anderen Zugang – Einladung erneuern oder Passwort zurücksetzen. */
    public function newLink(string $id): void
    {
        Auth::require();
        verify_csrf();

        $admin = Admin::find((int) $id);
        if ($admin === null) {
            set_flash('error', 'Diesen Zugang gibt es nicht mehr.');
            redirect('/admin/zugaenge');
        }
        if ((int) $admin['id'] === Auth::user()['id']) {
            set_flash('info', 'Dein eigenes Passwort änderst du unter „Mein Zugang".');
            redirect('/admin/zugaenge');
        }

        $purpose = Admin::isPending($admin) ? 'einladung' : 'reset';
        $token   = Admin::issueToken((int) $admin['id'], $purpose);
        $me      = Auth::user();
        $mailOk  = $purpose === 'einladung'
            ? AccessMail::invitation($admin, $token, $me['name'] !== '' ? $me['name'] : $me['email'])
            : AccessMail::reset($admin, $token);

        $this->rememberLink($admin, $token, $purpose, $mailOk);
        redirect('/admin/zugaenge');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        verify_csrf();

        $admin = Admin::find((int) $id);
        if ($admin === null) {
            redirect('/admin/zugaenge');
        }
        if ((int) $admin['id'] === Auth::user()['id']) {
            set_flash('error', 'Deinen eigenen Zugang kannst du nicht entfernen.');
            redirect('/admin/zugaenge');
        }
        if (Admin::count() <= 1) {
            set_flash('error', 'Der letzte Zugang bleibt – sonst kommt niemand mehr hinein.');
            redirect('/admin/zugaenge');
        }

        Admin::delete((int) $admin['id']);
        set_flash('success', Admin::label($admin) . ' hat keinen Zugang mehr.');
        redirect('/admin/zugaenge');
    }

    /**
     * Legt den Link für genau eine Anzeige in die Sitzung. Nicht in die
     * Flash-Meldung: Die wird escaped und hat keinen Kopierknopf – und ein
     * Link, den man abtippen muss, wird abgetippt.
     */
    private function rememberLink(array $admin, string $token, string $purpose, bool $mailOk): void
    {
        ensure_session();
        $_SESSION[self::LINK_KEY] = [
            'label'   => Admin::label($admin),
            'email'   => (string) $admin['email'],
            'url'     => AccessMail::link($token),
            'purpose' => $purpose,
            'mailed'  => $mailOk,
            'hours'   => $purpose === 'einladung' ? Admin::INVITE_HOURS : Admin::RESET_HOURS,
        ];
    }
}
