<?php
/**
 * Startseite (app/Views/home.php).
 * Aufbau jedes Feldes: [Bezeichnung für Sarah, Art, Standardtext, Hinweis]
 * Arten und erlaubte Auszeichnung: siehe app/Texte.php.
 *
 * Nicht hier, mit Absicht: die Augenbraue über der Überschrift (Name der
 * Fahrschule aus der .env), die Orte (CONTACT_AREA), der Knopf zur Fahrschule
 * und die Wegbegleiter (Nils-Digital-Kachel, siehe app/Texte.php).
 */
return [
    'titel'        => 'Startseite',
    'pfad'         => '/',
    'beschreibung' => 'Die erste Seite, die Besucher sehen.',
    'abschnitte'   => [
        'Ganz oben' => [
            'start.hero.titel' => ['Große Überschrift', 'zeilen',
                "Führerschein\nfür Menschen\nmit Handicap",
                'Jede Zeile steht auch auf der Seite in einer eigenen Zeile.'],
            'start.hero.text' => ['Begrüßung', 'zeilen',
                "Moin ihr Lieben.\nMein Name ist Sarah. Ich bin Fahrlehrerin für die Klassen B und BE. Spezialisiert habe ich mich auf die Führerschein-Ausbildung für Menschen mit Handicap."],
            'start.hero.knopf' => ['Beschriftung des Knopfs „Über mich"', 'zeile', 'Über mich'],
        ],
        'Video und Kanäle' => [
            'start.video.unterschrift' => ['Text unter dem Video', 'zeilen',
                '„Führerschein mit Trisomie 21 – ist das möglich?" – ein Ausschnitt von meinem Kanal'],
            'start.kanaele.titel' => ['Überschrift', 'zeile', 'Was wirklich passiert'],
            'start.kanaele.text' => ['Text', 'absaetze',
                "Auf meinen Kanälen zeige ich meinen Arbeitsalltag: Situationen, die in der Prüfung immer wieder schiefgehen, Fragen, die mir jede Woche gestellt werden, und wie ein angepasstes Fahrzeug von innen aussieht.\n\n"
                . 'Kein Hochglanz, keine Werbung – einfach das, was ich sowieso den ganzen Tag erkläre. Ein Beispiel siehst du hier direkt.'],
            'start.tiktok.titel' => ['Überschrift über den TikTok-Videos', 'zeile', 'Neu auf TikTok',
                'Erscheint nur, wenn unter „Videos" welche eingetragen sind.'],
            'start.tiktok.link' => ['Link zu allen Videos', 'zeile', 'Alle Videos ansehen'],
        ],
        'Zitat' => [
            'start.zitat.text' => ['Zitat', 'zeilen',
                '„Ich sehe nicht zuerst die Einschränkung. Ich schaue auf den Menschen, seine Fähigkeiten, seine Möglichkeiten und darauf, was wir gemeinsam erreichen können."'],
            'start.zitat.name' => ['Name darunter', 'zeile', 'Sarah'],
        ],
        'Wobei ich dich begleite' => [
            'start.karten.titel' => ['Überschrift', 'zeile', 'Wobei ich dich begleite'],
            'start.karte1.titel' => ['1. Karte – Überschrift', 'zeile', 'Klasse B'],
            'start.karte1.text'  => ['1. Karte – Text', 'zeilen',
                'Der Autoführerschein – von der ersten Runde auf dem Parkplatz bis zur Prüfungsfahrt. Automatik oder Schaltung – wir finden gemeinsam das passende Fahrzeug für dich.'],
            'start.karte2.titel' => ['2. Karte – Überschrift', 'zeile', 'Klasse BE'],
            'start.karte2.text'  => ['2. Karte – Text', 'zeilen',
                'Fahren mit Anhänger: Vor allem Rangieren – rückwärts um die Ecke will geübt sein.'],
            'start.karte3.titel' => ['3. Karte – Überschrift', 'zeile', 'Ausbildung mit Handicap'],
            'start.karte3.text'  => ['3. Karte – Text', 'zeilen',
                'Ganz gleich, ob körperliches oder seelisches Handicap. Ich gebe dir die Hilfestellung, es selbst zu schaffen. Gemeinsam erarbeiten wir den perfekten Weg zur Mobilität für dich.'],
            'start.karte4.titel' => ['4. Karte – Überschrift', 'zeile', 'Ausbildung mit Hörschädigung'],
            'start.karte4.text'  => ['4. Karte – Text', 'zeilen',
                'Was ich sage, hörst du nicht – also zeige ich es dir. Meine Anweisungen erscheinen als Pop-up auf einem Bildschirm im Auto. Unsere eigens entwickelte App dafür heißt FahrSignal und befindet sich gerade in der Testphase.'],
            'start.karte5.titel' => ['5. Karte – Überschrift', 'zeile', 'Neurodivergenz'],
            'start.karte5.text'  => ['5. Karte – Text', 'zeilen',
                'ADHS, Autismus, PTBS oder andere unsichtbare Beeinträchtigungen müssen kein Hindernis für den Führerschein sein. Manchmal braucht es einfach mehr Verständnis, individuelle Unterstützung und eine Fahrausbildung, die an **dich** angepasst wird.'],
            'start.karte6.titel' => ['6. Karte – Überschrift', 'zeile', 'Angstfrei ans Steuer'],
            'start.karte6.text'  => ['6. Karte – Text', 'zeilen',
                'Prüfung mehrfach nicht bestanden? Seit dem Unfall nicht mehr gefahren? Wir nehmen uns gemeinsam die Zeit, die du benötigst, um zu deinem persönlichen Ziel zu kommen.'],
        ],
        'Wie du bei mir Fahrschüler:in wirst' => [
            'start.anmeldung.titel' => ['Überschrift', 'zeile', 'Wie du bei mir Fahrschüler:in wirst'],
            'sander.text' => ['Text in der Karte', 'zeilen',
                'Ich bin angestellte Fahrlehrerin, keine eigene Fahrschule. Die Anmeldung läuft deshalb nicht über diese Seite, sondern über {fahrschule}. Sag dort einfach, dass du bei mir fahren möchtest.',
                '{fahrschule} bitte stehen lassen – dort steht der Name der Fahrschule als Link. Die Karte steht auch auf der Kontaktseite.'],
            'sander.liste.titel' => ['Überschrift der Liste', 'zeile', '{fahrschule} übernimmt',
                '{fahrschule} bitte stehen lassen – dort steht der Name der Fahrschule.'],
            'sander.liste' => ['Liste', 'zeilen',
                "Anmeldung und Ausbildungsvertrag\nTheorieunterricht und Lernmaterial\nPreise und Abrechnung\nAnmeldung zur Prüfung bei der Führerscheinstelle",
                'Jede Zeile wird ein Punkt der Liste.'],
        ],
    ],
];
