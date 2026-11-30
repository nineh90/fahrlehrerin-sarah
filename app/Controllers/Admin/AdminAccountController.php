<?php
declare(strict_types=1);

/**
 * Der eigene Zugang: Name, E-Mail-Adresse und Passwort.
 *
 * Vor dem Livegang bekommt sie ein Einmalpasswort aus der .env. Solange das
 * gilt (`admins.must_change_password = 1`), lässt `Auth::require()` sie nur
 * auf diese Seite – erst nach dem Wechsel ist der Rest wieder erreichbar.
 */
final class AdminAccountController
{
    public function edit(): void
    {
        Auth::require();

        render('admin/passwort', [
            'title'   => 'Mein Zugang',
            'erzwingt' => Auth::mustChangePassword(),
        ], 'admin/layout');
    }

    public function update(): void
    {
        Auth::require();
        verify_csrf();

        $fehler = Auth::changePassword(
            (string) ($_POST['current'] ?? ''),
            (string) ($_POST['new'] ?? ''),
            (string) ($_POST['repeat'] ?? '')
        );

        if ($fehler !== null) {
            set_flash('error', $fehler);
            redirect('/admin/passwort');
        }

        set_flash('success', 'Neues Passwort gespeichert. Andere Sitzungen mit deinem '
            . 'Zugang sind damit abgemeldet.');
        redirect('/admin');
    }

    /**
     * Name und Anmeldeadresse ändern. Verlangt das aktuelle Passwort: Wer
     * an einem offen stehenden Rechner die Adresse auf seine eigene umstellt,
     * könnte sich sonst über „Passwort vergessen" den Zugang holen.
     */
    public function updateProfile(): void
    {
        Auth::require();
        verify_csrf();

        if (!Auth::confirmPassword((string) ($_POST['password'] ?? ''))) {
            set_flash('error', 'Das Passwort stimmt nicht – Name und Adresse sind unverändert.');
            redirect('/admin/passwort');
        }

        $fehler = Admin::updateProfile(
            Auth::user()['id'],
            (string) ($_POST['name'] ?? ''),
            (string) ($_POST['email'] ?? '')
        );
        if ($fehler !== null) {
            set_flash('error', $fehler);
            redirect('/admin/passwort');
        }

        set_flash('success', 'Gespeichert. Ab jetzt meldest du dich mit dieser Adresse an.');
        redirect('/admin/passwort');
    }
}
