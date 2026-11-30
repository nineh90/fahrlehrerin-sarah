<?php
declare(strict_types=1);

/**
 * Die beiden Mails rund um den Zugang zur Schaltzentrale: Einladung und
 * „Passwort vergessen".
 *
 * BEIDE MAILS SIND NUR EIN BEQUEMER WEG, NIE DER EINZIGE. Die Einladung zeigt
 * den Link zusätzlich einmal in der Schaltzentrale an, damit er auch dann
 * weitergegeben werden kann, wenn der Versand nicht läuft (Stand 30.11.2026:
 * auf dem Server ist er seit dem Umzug zu Google Workspace nicht wieder
 * eingerichtet). Für „Passwort vergessen" gibt es denselben Ausweg über die
 * Liste der Zugänge: Jede angemeldete Person kann für jede andere einen neuen
 * Link erzeugen.
 *
 * Gibt zurück, ob die Mail rausging. Ein Fehlschlag wirft nie.
 */
final class AccessMail
{
    public static function link(string $token): string
    {
        return absolute_url('/admin/zugang/' . $token);
    }

    public static function invitation(array $admin, string $token, string $invitedBy): bool
    {
        $text = sprintf(
            "Hallo %s,\n\n"
            . "%s hat dir einen Zugang zur Schaltzentrale von fahrlehrerinsarah.de eingerichtet.\n\n"
            . "Über diesen Link vergibst du dein eigenes Passwort:\n%s\n\n"
            . "Der Link gilt %d Tage und nur einmal. Danach meldest du dich unter\n%s\n"
            . "mit dieser E-Mail-Adresse und deinem Passwort an.\n\n"
            . "Falls du damit nichts anfangen kannst, ignorier diese Mail einfach –\n"
            . "ohne den Link passiert nichts.\n",
            Admin::label($admin),
            $invitedBy,
            self::link($token),
            intdiv(Admin::INVITE_HOURS, 24),
            absolute_url('/admin/login')
        );

        return Mailer::send((string) $admin['email'], 'Dein Zugang zur Schaltzentrale', $text);
    }

    public static function reset(array $admin, string $token): bool
    {
        $text = sprintf(
            "Hallo %s,\n\n"
            . "für deinen Zugang zur Schaltzentrale von fahrlehrerinsarah.de wurde ein\n"
            . "neues Passwort angefordert. Über diesen Link vergibst du es:\n%s\n\n"
            . "Der Link gilt %d Stunden und nur einmal.\n\n"
            . "Hast du das nicht angefordert? Dann ignorier diese Mail – dein bisheriges\n"
            . "Passwort gilt weiter, solange niemand den Link benutzt.\n",
            Admin::label($admin),
            self::link($token),
            Admin::RESET_HOURS
        );

        return Mailer::send((string) $admin['email'], 'Neues Passwort für die Schaltzentrale', $text);
    }
}
