<?php
/**
 * /ueber-mich (app/Views/pages/ueber-mich.php). Die ganze Seite ist Sarahs
 * eigener Text (siehe CLAUDE.md) – hier pflegt sie ihn selbst.
 * Nicht hier: Orte (CONTACT_AREA), die Kanal-Links in der Info-Box.
 */
return [
    'titel'        => 'Über mich',
    'pfad'         => '/ueber-mich',
    'beschreibung' => 'Deine Vorstellung, die Info-Box und deine Kapitel.',
    'abschnitte'   => [
        'Ganz oben' => [
            'ueber.hero.titel' => ['Große Überschrift', 'zeilen', "Moin ihr Lieben.\nMein Name ist Sarah."],
            'ueber.hero.text'  => ['Satz darunter', 'zeilen', 'Mobilität bedeutet Freiheit, Selbstständigkeit und Teilhabe.'],
            'ueber.hero.knopf' => ['Beschriftung des Knopfs „Kontakt"', 'zeile', 'Kontakt'],
            'ueber.video.unterschrift' => ['Text unter dem Video', 'zeilen',
                '„Mit einem Handicap ist der Weg zum Führerschein oftmals steinig und schwer" – ein Ausschnitt von meinem Kanal'],
        ],
        'Über mich' => [
            'ueber.intro.titel' => ['Überschrift', 'zeile', 'Über mich'],
            'ueber.intro.text'  => ['Text', 'absaetze',
                "Ich bin ausgebildete Heilerziehungspflegerin und Fahrlehrerin aus Leidenschaft. In meiner Arbeit verbinde ich pädagogisches Fachwissen mit fahrpraktischer Kompetenz und einem Erfahrungsschatz, der mich bereits mein ganzes Leben begleitet.\n\n"
                . "Mein besonderer Schwerpunkt liegt in der Fahrausbildung von Menschen mit Handicap und individuellen Beeinträchtigungen.\n\n"
                . 'Denn ich bin überzeugt: Ein Handicap sollte nicht automatisch bedeuten, auf persönliche Mobilität und die damit verbundene Freiheit verzichten zu müssen.'],
        ],
        'Info-Box' => [
            'ueber.fakt1'       => ['1. Punkt', 'zeile', 'Fahrlehrerin und Heilerziehungspflegerin'],
            'ueber.fakt2'       => ['2. Punkt', 'zeile', 'Klasse B und BE'],
            'ueber.fakt3'       => ['3. Punkt', 'zeile', 'Ausbildung mit Handicap'],
            'ueber.fakt4'       => ['4. Punkt', 'zeile', 'Netzwerk aus Fachstellen'],
            'ueber.fakt4.text'  => ['4. Punkt – Zeile darunter', 'zeile', 'Unterstützung auch über die Fahrstunde hinaus'],
            'ueber.fakt5'       => ['5. Punkt', 'zeile', 'Unterwegs in',
                'Die Orte darunter kommen aus den Kontaktdaten.'],
            'ueber.fakt6'       => ['6. Punkt', 'zeile', 'Auch online',
                'Darunter stehen die Links zu TikTok und Instagram.'],
        ],
        '1. Kapitel' => [
            'ueber.kap1.titel'  => ['Überschrift', 'zeile', 'Warum mir diese Arbeit besonders am Herzen liegt'],
            'ueber.kap1.teaser' => ['Erster Absatz (immer sichtbar)', 'zeilen',
                'Aufgewachsen bin ich im schönen Hannover als ältestes von drei Kindern. Meine beiden jüngeren Geschwister kamen mit geistigen und körperlichen Beeinträchtigungen zur Welt.'],
            'ueber.kap1.text'   => ['Weiter mit „Mehr lesen"', 'absaetze',
                "Dadurch durfte ich schon sehr früh lernen, dass Menschen unterschiedliche Voraussetzungen mitbringen – und dass manchmal einfach ein anderer Weg notwendig ist, um das gleiche Ziel zu erreichen.\n\n"
                . 'Diese Erfahrung prägt meine Arbeit bis heute.'],
            'ueber.kap1.satz'   => ['Hervorgehobener Satz am Ende', 'zeilen',
                'Ich sehe nicht zuerst die Einschränkung. Ich schaue auf den Menschen, seine Fähigkeiten, seine Möglichkeiten und darauf, was wir gemeinsam erreichen können.'],
        ],
        '2. Kapitel' => [
            'ueber.kap2.titel'  => ['Überschrift', 'zeile', 'Fahrlehrerin und Pädagogin – eine besondere Kombination'],
            'ueber.kap2.teaser' => ['Erster Absatz (immer sichtbar)', 'zeilen',
                'Meine Ausbildung zur Heilerziehungspflegerin und meine Erfahrung im pädagogischen Bereich ermöglichen es mir, Fahrausbildung noch einmal aus einer anderen Perspektive zu betrachten.'],
            'ueber.kap2.text'   => ['Weiter mit „Mehr lesen"', 'absaetze',
                "Menschen lernen unterschiedlich. Manche benötigen mehr Zeit, andere eine besondere Form der Erklärung, mehr Wiederholungen, klare Strukturen oder individuell angepasste Lernwege.\n\n"
                . "Genau darauf kann ich eingehen.\n\n"
                . "Für mich geht es deshalb nicht darum, eine klassische Fahrausbildung einfach auf einen Menschen mit Handicap zu übertragen. Es geht darum, die Fahrausbildung an den Menschen anzupassen.\n\n"
                . 'Mit Geduld, Ruhe, Empathie und der notwendigen fachlichen Kompetenz möchte ich meinen Fahrschülerinnen und Fahrschülern einen geschützten Rahmen geben, in dem sie lernen, Sicherheit gewinnen und Vertrauen in die eigenen Fähigkeiten entwickeln können.'],
        ],
        '3. Kapitel' => [
            'ueber.kap3.titel'  => ['Überschrift', 'zeile', 'Gemeinsam schauen wir, was möglich ist'],
            'ueber.kap3.teaser' => ['Erster Absatz (immer sichtbar)', 'zeilen',
                'Eine körperliche, geistige oder andere Beeinträchtigung kann viele Fragen rund um den Führerschein mit sich bringen.'],
            'ueber.kap3.fragen' => ['Fragen (nach „Mehr lesen")', 'zeilen',
                "Kann ich überhaupt einen Führerschein machen?\nWelche Voraussetzungen muss ich erfüllen?\nBenötige ich ein speziell angepasstes Fahrzeug?\nWelche Gutachten oder Genehmigungen sind notwendig?\nUnd wer kann mich auf diesem Weg unterstützen?",
                'Jede Zeile wird eine Frage in der Liste.'],
            'ueber.kap3.text'   => ['Text nach den Fragen', 'absaetze',
                "Mit diesen Fragen müssen meine Fahrschülerinnen und Fahrschüler und ihre Familien nicht allein bleiben.\n\n"
                . 'Durch meinen langjährigen Erfahrungsschatz und mein breit gefächertes Netzwerk aus Fachstellen, Hilfsorganisationen und kompetenten Partnern kann ich auch über die eigentliche Fahrstunde hinaus unterstützen, Orientierung geben und bei Bedarf die richtigen Ansprechpartner zusammenbringen.'],
        ],
        'Kasten ganz unten' => [
            'ueber.anmeldung.titel' => ['Überschrift', 'zeile', 'Anmelden kannst du dich nicht bei mir'],
            'ueber.anmeldung.text'  => ['Text', 'absaetze',
                "Ich bin angestellte Fahrlehrerin bei der {fahrschule} – Anmeldung, Ausbildungsvertrag, Theorieunterricht und Preise laufen dort. Bei mir sitzt du im Auto: alle Fahrstunden von der ersten bis zur Prüfung.\n\n"
                . 'Sag bei der Anmeldung einfach, dass du bei mir fahren möchtest.',
                '{fahrschule} bitte stehen lassen – dort steht der Name der Fahrschule als Link.'],
        ],
    ],
];
