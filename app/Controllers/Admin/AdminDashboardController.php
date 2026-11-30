<?php
declare(strict_types=1);

/**
 * /admin – die Übersicht, Sarahs Einstieg (neu gestaltet 30.11.2026).
 *
 * Sie beantwortet beim Ankommen drei Fragen, in dieser Reihenfolge:
 *   1. Liegt noch etwas halb fertig herum?  → Hinweis auf offene Entwürfe
 *   2. Was kann ich hier bearbeiten?        → ihre Seiten als Kacheln
 *   3. Was ist zuletzt passiert?            → Videos, Änderungen, Zugänge
 * Ein neues TikTok-Video trägt sie gleich hier ein, ohne Umweg.
 */
final class AdminDashboardController
{
    /** So viele Videos zeigt die Übersicht – dieselbe Zahl wie die Startseite. */
    private const VIDEOS = Video::HOME_LIMIT;

    public function index(): void
    {
        Auth::require();

        $now    = new DateTimeImmutable('now');
        $videos = Video::all();
        $seiten = $this->seiten($zuletzt);

        render('admin/dashboard', [
            'title'         => 'Übersicht',
            'now'           => $now,
            'greeting'      => $this->greeting($now),
            'me'            => Auth::user(),
            'seiten'        => $seiten,
            'zuletzt'       => $zuletzt,
            'videos'        => array_slice($videos, 0, self::VIDEOS),
            'videoCount'    => count($videos),
            'videosVisible' => count(array_filter($videos, static fn ($v) => (int) $v['visible'] === 1)),
            'admins'        => Admin::all(),
        ], 'admin/layout');
    }

    /**
     * Die Seiten der Textpflege mit ihrem Stand, dazu (per Referenz) die
     * letzten Änderungen je Seite für „Zuletzt geändert".
     */
    private function seiten(?array &$zuletzt): array
    {
        $proSeite = [];
        foreach (Text::recent() as $row) {
            try {
                $slug = Texte::feld($row['key'])['seite'];
            } catch (LogicException) {
                continue; // Text, den es im Verzeichnis nicht mehr gibt
            }
            $proSeite[$slug] ??= ['zeit' => $row['updated_at'], 'von' => $row['by_name'] ?: $row['by_email'], 'anzahl' => 0];
            $proSeite[$slug]['anzahl']++;
        }

        $seiten = [];
        foreach (Texte::seiten() as $slug => $seite) {
            $geaendert = 0;
            $entwurf = 0;
            foreach (Texte::schluessel($slug) as $key) {
                $geaendert += Text::published($key) !== null ? 1 : 0;
                $entwurf   += Text::draft($key) !== null ? 1 : 0;
            }
            $seiten[$slug] = $seite + [
                'geaendert' => $geaendert,
                'entwurf'   => $entwurf,
                'zuletzt'   => $proSeite[$slug]['zeit'] ?? null,
            ];
        }

        $zuletzt = [];
        foreach ($proSeite as $slug => $info) {
            $zuletzt[] = $info + ['slug' => $slug, 'titel' => Texte::seite($slug)['titel']];
        }
        $zuletzt = array_slice($zuletzt, 0, 5);

        return $seiten;
    }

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
