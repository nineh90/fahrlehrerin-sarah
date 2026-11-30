<?php
declare(strict_types=1);

/**
 * Startseite des Backends.
 *
 * Bis zum 30.11.2026 stand hier Sarahs Tagesplan: Fahrstunden, Posteingang,
 * Zahlen zur Terminplanung. Mit der Terminplanung ist all das entfallen – die
 * Fahrschule hat ein eigenes System. Was bleibt, ist ein Einstieg in die
 * Bereiche, die Sarah selbst pflegt.
 */
final class AdminDashboardController
{
    public function index(): void
    {
        Auth::require();

        $now    = new DateTimeImmutable('now');
        $videos = Video::all();

        // Seiten mit offenem Entwurf – die Übersicht erinnert daran, damit
        // eine Vorschau nicht unbemerkt liegen bleibt.
        $entwuerfe = [];
        foreach (Texte::seiten() as $slug => $seite) {
            foreach (Texte::schluessel($slug) as $key) {
                if (Text::draft($key) !== null) {
                    $entwuerfe[$slug] = $seite['titel'];
                    break;
                }
            }
        }

        render('admin/dashboard', [
            'title'         => 'Übersicht',
            'now'           => $now,
            'greeting'      => $this->greeting($now),
            'videoCount'    => count($videos),
            'videosVisible' => count(array_filter($videos, static fn ($v) => (int) $v['visible'] === 1)),
            'seitenCount'   => count(Texte::seiten()),
            'entwuerfe'     => $entwuerfe,
        ], 'admin/layout');
    }

    /** Tageszeitliche Begrüßung – dieselbe Ansprache wie im Rest der Seite. */
    private function greeting(DateTimeInterface $now): string
    {
        $hour = (int) $now->format('G');

        return match (true) {
            $hour < 5  => 'Noch wach',
            $hour < 11 => 'Guten Morgen',
            $hour < 18 => 'Hallo',
            default    => 'Guten Abend',
        };
    }
}
