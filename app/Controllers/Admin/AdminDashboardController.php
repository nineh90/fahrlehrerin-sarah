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

        render('admin/dashboard', [
            'title'         => 'Übersicht',
            'now'           => $now,
            'greeting'      => $this->greeting($now),
            'videoCount'    => count($videos),
            'videosVisible' => count(array_filter($videos, static fn ($v) => (int) $v['visible'] === 1)),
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
