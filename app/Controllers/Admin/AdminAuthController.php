<?php
declare(strict_types=1);

/** Anmeldung für die Schaltzentrale. */
final class AdminAuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }

        render('admin/login', ['title' => 'Anmelden'], 'admin/auth-layout');
    }

    public function login(): void
    {
        verify_csrf();

        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $ergebnis = Auth::attempt($email, $password);
        if ($ergebnis === 'ok') {
            redirect('/admin');
        }

        set_flash('error', $ergebnis === 'gesperrt'
            ? 'Zu viele Fehlversuche. Die Anmeldung ist für ' . Admin::LOCK_MINUTES
                . ' Minuten gesperrt – oder setz dein Passwort über „Passwort vergessen" neu.'
            : 'E-Mail oder Passwort stimmen nicht.');
        redirect('/admin/login');
    }

    public function logout(): void
    {
        verify_csrf();
        Auth::logout();
        set_flash('success', 'Du bist abgemeldet.');
        redirect('/admin/login');
    }
}
