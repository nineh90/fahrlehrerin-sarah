<?php
/**
 * Texte, die auf allen Seiten stehen: der Fußbereich und die Seite „gibt es
 * nicht" (404).
 *
 * Bewusst NICHT hier:
 *   - das Menü oben. Der Umschaltpunkt des Headers ist auf die Länge der
 *     Menüpunkte gerechnet (CLAUDE.md) – ein längeres Wort, und das Menü
 *     bricht um. Änderungen dort macht die Agentur.
 *   - Kontaktdaten, Kanäle, Name der Fahrschule (.env).
 *   - ⛔ der Streifen unter dem Fuß (Nils-Digital) – siehe app/Texte.php.
 *   - die Fehlerseite 500: Sie erscheint, wenn etwas kaputt ist, womöglich
 *     auch die Datenbank. Dann darf sie nicht selbst Texte daraus laden.
 */
return [
    'titel'        => 'Auf allen Seiten',
    'pfad'         => '/',
    'beschreibung' => 'Der Fußbereich unten und die Seite „gibt es nicht".',
    'abschnitte'   => [
        'Fußbereich' => [
            'fuss.spalte1'          => ['Überschrift der 1. Spalte', 'zeile', 'Über mich'],
            'fuss.link.ueber'       => ['Link zu „Über mich"', 'zeile', 'Wer ich bin'],
            'fuss.link.handicap'    => ['Link zu „Fahren mit körperlichem Handicap"', 'zeile', 'Körperliches Handicap'],
            'fuss.link.neuro'       => ['Link zu „Neurodivergenz"', 'zeile', 'Neurodivergenz'],
            'fuss.link.wegbegleiter' => ['Link zu den Wegbegleitern', 'zeile', 'Wegbegleiter'],
            'fuss.link.kontakt'     => ['Link zu „Kontakt"', 'zeile', 'Kontakt'],
            'fuss.spalte2'          => ['Überschrift der 2. Spalte', 'zeile', 'Direkt erreichen',
                'Telefon, E-Mail und Kanäle darunter kommen aus den Kontaktdaten.'],
        ],
        'Seite „gibt es nicht" (404)' => [
            'fehler404.titel' => ['Überschrift', 'zeile', 'Diese Seite gibt es nicht'],
            'fehler404.text'  => ['Text', 'zeilen',
                'Vielleicht hast du dich vertippt oder der Link ist veraltet. Zurück zur Startseite geht es hier:'],
            'fehler404.knopf' => ['Knopf', 'zeile', 'Zur Startseite'],
        ],
    ],
];
