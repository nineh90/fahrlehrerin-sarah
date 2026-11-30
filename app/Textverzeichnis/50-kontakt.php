<?php
/**
 * Kontakt (app/Views/pages/kontakt.php).
 * Aufbau jedes Feldes: [Bezeichnung für Sarah, Art, Standardtext, Hinweis] – siehe app/Texte.php.
 * Nicht hier: Telefon, E-Mail, Handles und Orte (.env), die Auswahl
 * „Worum geht es?" und die Fehlermeldungen (app/Contact.php), die
 * Einwilligung mit dem Link zur Datenschutzerklärung. Die Karte der
 * Fahrschule pflegt die Startseite (sander.*).
 */
return [
    'titel'        => 'Kontakt',
    'pfad'         => '/kontakt',
    'beschreibung' => 'Wie man dich erreicht, und das Formular.',
    'abschnitte'   => [
        'Ganz oben' => [
            'kontakt.hero.text' => ['Text darunter', 'zeilen',
                'Am schnellsten geht ein Anruf. Wenn ich gerade fahre, gehe ich nicht ran – {formular}, ich melde mich zurück.',
                '{formular} bitte stehen lassen – dort steht der Link zum Formular (Text: nächstes Feld).'],
            'kontakt.hero.link' => ['Text des Links zum Formular', 'zeile', 'schreib mir dann einfach'],
            'kontakt.hero.titel' => ['Überschrift', 'zeile',
                'Kontakt'],
        ],
        'So erreichst du mich' => [
            'kontakt.wege.titel' => ['Überschrift', 'zeile',
                'So erreichst du mich'],
        ],
        'Formular' => [
            'kontakt.form.augenbraue' => ['Kleine Zeile über der Überschrift', 'zeile',
                'Schreib mir'],
            'kontakt.form.titel' => ['Überschrift', 'zeile',
                'Lieber tippen als telefonieren?'],
            'kontakt.form.anliegen' => ['Frage 1', 'zeile',
                'Worum geht es?'],
            'kontakt.form.anliegen.hinweis' => ['Frage 1 – Hinweis', 'zeilen',
                'Nimm das Nächstliegende – ganz genau muss es nicht passen.'],
            'kontakt.form.nachricht' => ['Frage 2', 'zeile', 'Willst du mir noch etwas sagen?'],
            'kontakt.form.nachricht.hinweis' => ['Frage 2 – Hinweis', 'zeilen',
                'Wenn dir etwas wichtig ist, schreib es hier rein. Sonst einfach weiter.'],
            'kontakt.form.name' => ['Frage 3', 'zeile', 'Wie heißt du?'],
            'kontakt.form.rueckweg' => ['Frage 4', 'zeile',
                'Wie melde ich mich zurück?'],
            'kontakt.form.rueckweg.hinweis' => ['Frage 4 – Hinweis', 'zeilen',
                'Eins von beidem reicht. Nur mit E-Mail-Adresse bekommst du gleich eine kurze Bestätigung.'],
            'kontakt.form.knopf' => ['Knopf', 'zeile',
                'Nachricht abschicken'],
            'kontakt.form.erfolg' => ['Überschrift nach dem Absenden', 'zeile',
                'Angekommen.'],
        ],
        'Was danach passiert' => [
            'kontakt.danach.titel' => ['Überschrift', 'zeile',
                'Was danach passiert'],
            'kontakt.danach1.titel' => ['1. Schritt', 'zeile',
                'Deine Angaben gehen als E-Mail an mich'],
            'kontakt.danach1.text' => ['1. Schritt – Text', 'zeilen',
                'Direkt in mein Postfach. Auf dieser Website wird nichts davon gespeichert – es gibt keine Liste, in der du danach stehst.'],
            'kontakt.danach2.titel' => ['2. Schritt', 'zeile',
                'Du bekommst eine kurze Bestätigung'],
            'kontakt.danach2.text' => ['2. Schritt – Text', 'zeilen',
                'Automatisch und sofort, damit du weißt, dass es angekommen ist – wenn du eine E-Mail-Adresse angegeben hast.'],
            'kontakt.danach3.titel' => ['3. Schritt', 'zeile',
                'Ich melde mich'],
            'kontakt.danach3.text' => ['3. Schritt – Text', 'zeilen',
                'Das kann ein, zwei Tage dauern – tagsüber sitze ich im Auto. Wenn es eilig ist, ruf mich lieber an.'],
        ],
    ],
];
