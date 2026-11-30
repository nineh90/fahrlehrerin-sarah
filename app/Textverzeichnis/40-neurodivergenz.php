<?php
/**
 * Fahrschule & Neurodivergenz (app/Views/pages/neurodivergenz.php).
 * Aufbau jedes Feldes: [Bezeichnung für Sarah, Art, Standardtext, Hinweis] – siehe app/Texte.php.
 * Nicht hier: das Spektrum-Schaubild im Kopf (Gestaltung – die Felder
 * sind auf ihre Länge gerechnet), Bildbeschreibungen, der Zertifikat-Link
 * und der Querverweis.
 */
return [
    'titel'        => 'Fahrschule & Neurodivergenz',
    'pfad'         => '/neurodivergenz',
    'beschreibung' => 'Wie du Menschen mit ADHS, Autismus und mehr unterrichtest.',
    'abschnitte'   => [
        'Ganz oben' => [
            'neuro.hero.titel' => ['Große Überschrift', 'zeile',
                'Fahrschule & Neurodivergenz'],
            'neuro.hero.text' => ['Text darunter', 'zeilen',
                'Autismus, ADHS oder eine andere Art der Reizverarbeitung müssen kein Hindernis für den Führerschein sein. Manchmal braucht es einfach eine Fahrausbildung, die anders funktioniert.'],
        ],
        'Einleitung' => [
            'neuro.intro.text' => ['Text', 'absaetze',
                'Vielleicht fällt es dir schwer, gleichzeitig auf den Verkehr zu achten, Anweisungen zu verarbeiten und das Fahrzeug zu bedienen. Vielleicht überfordern dich viele Reize auf einmal. Vielleicht brauchst du klare Abläufe, mehr Wiederholungen oder möchtest vorher genau wissen, was in der nächsten Fahrstunde passiert. Oder du hast in einer anderen Fahrschule die Erfahrung gemacht, dass dein Verhalten als Desinteresse, Unaufmerksamkeit oder fehlende Motivation verstanden wurde.' . "\n\n" . 'Bei mir musst du nicht so lernen wie alle anderen. Wir schauen, wie du am besten lernen kannst.'],
        ],
        'Wenn Fahrschule mehr Kraft kostet' => [
            'neuro.kraft.titel' => ['Überschrift', 'zeile',
                'Wenn Fahrschule mehr Kraft kostet'],
            'neuro.kraft.einleitung' => ['Satz vor der Aufzählung', 'zeilen',
                'Eine Fahrstunde ist eine ziemlich anspruchsvolle Situation.'],
            'neuro.kraft.liste' => ['Aufzählung', 'zeilen',
                'Verkehr beobachten.' . "\n" . 'Schilder wahrnehmen.' . "\n" . 'Spiegel kontrollieren.' . "\n" . 'Geschwindigkeit einschätzen.' . "\n" . 'Entscheidungen treffen.' . "\n" . 'Das Fahrzeug bedienen.', 'Jede Zeile wird ein Punkt.'],
            'neuro.kraft.text' => ['Text danach', 'absaetze',
                'Und gleichzeitig spricht neben dir noch jemand.' . "\n\n" . 'Für Menschen mit ADHS, Autismus oder einer anderen Form von Neurodivergenz kann diese Menge an Informationen besonders herausfordernd sein. Das bedeutet nicht automatisch, dass du nicht fahren kannst. Es kann bedeuten, dass wir die Art, wie wir es lernen, anpassen müssen.'],
        ],
        'Was dir beim Lernen helfen kann' => [
            'neuro.lernen.titel' => ['Überschrift', 'zeile',
                'Was dir beim Lernen helfen kann'],
            'neuro.lernen.einleitung' => ['Text vor der Liste', 'zeilen',
                'Es gibt nicht die eine Methode, die für jeden neurodivergenten Menschen funktioniert. Deshalb möchte ich zunächst herausfinden, was dir hilft. Vielleicht sind es:'],
            'neuro.lernen.liste' => ['Liste', 'zeilen',
                'klare und direkte Anweisungen' . "\n" . 'möglichst wenig unnötiges Reden während anspruchsvoller Situationen' . "\n" . 'Abläufe, die wir vorher besprechen' . "\n" . 'feste Routinen' . "\n" . 'einzelne Schritte statt vieler Informationen gleichzeitig' . "\n" . 'Wiederholungen, ohne dass daraus Druck entsteht' . "\n" . 'kurze Erklärpausen' . "\n" . 'eine klare Rückmeldung dazu, was bereits funktioniert und woran wir noch arbeiten' . "\n" . 'die Möglichkeit, Fragen auch mehrmals zu stellen', 'Jede Zeile wird ein Punkt.'],
            'neuro.lernen.text' => ['Text nach der Liste', 'absaetze',
                'Und vielleicht brauchst du etwas ganz anderes. Du kennst dich selbst am besten. Wenn du bereits weißt, was dir beim Lernen hilft oder was dich schnell überfordert, darfst du mir das sagen.'],
        ],
        'Du musst dich bei mir nicht verstellen' => [
            'neuro.verstellen.titel' => ['Überschrift', 'zeile',
                'Du musst dich bei mir nicht verstellen'],
            'neuro.verstellen.text' => ['Text', 'absaetze',
                'Manche Menschen haben gelernt, ihre Schwierigkeiten möglichst gut zu überspielen. Das musst du in meiner Fahrschule nicht. Wenn du gerade eine Pause brauchst, sag es. Wenn eine Anweisung für dich nicht eindeutig war, frag nach. Wenn dich etwas überfordert, können wir darüber sprechen. Und wenn du eine Erklärung anders brauchst, versuche ich es anders.' . "\n\n" . 'Ich kann dir nicht versprechen, dass jede Fahrstunde entspannt sein wird. Autofahren bedeutet auch, mit unerwarteten Situationen umgehen zu lernen. Aber ich kann darauf achten, wie wir dich darauf vorbereiten.'],
        ],
        'Diagnose' => [
            'neuro.diagnose.titel' => ['Überschrift', 'zeile',
                'Diagnose? Keine Voraussetzung für ein Gespräch.'],
            'neuro.diagnose.text' => ['Text', 'absaetze',
                'Vielleicht hast du eine Diagnose. Vielleicht bist du gerade in einer Diagnostik. Vielleicht vermutest du selbst, dass du neurodivergent bist. Oder du möchtest dich überhaupt keinem Begriff zuordnen und weißt einfach: So, wie andere lernen, funktioniert es für mich nicht besonders gut. Auch dann kannst du dich bei mir melden.' . "\n\n" . 'Für unsere Zusammenarbeit interessiert mich vor allem, was dir beim Lernen hilft und wo du Unterstützung brauchst.'],
        ],
        'Was ich nicht beurteilen kann' => [
            'neuro.grenze.titel' => ['Kasten – Überschrift', 'zeile',
                'Was ich nicht beurteilen kann'],
            'neuro.grenze.text' => ['Kasten – Text', 'absaetze',
                'Ich bin Fahrlehrerin – keine Ärztin und keine Psychotherapeutin. Ich diagnostiziere weder Autismus noch ADHS und kann nicht beurteilen, ob eine medizinische oder behördliche Abklärung in deinem individuellen Fall erforderlich ist. Wenn entsprechende Fragen für deine Fahrerlaubnis geklärt werden müssen, gehören diese zu den zuständigen Fachleuten und Behörden.' . "\n\n" . 'Meine Aufgabe beginnt dort, wo Fahrausbildung beginnt: Ich möchte herausfinden, wie ich dir etwas so vermitteln kann, dass du es verstehen, anwenden und schließlich selbstständig umsetzen kannst.'],
            'neuro.zertifikat.titel' => ['Zertifikat – Überschrift', 'zeile',
                'Ausbildung zum Neurodiversitätscoach'],
        ],
        'Passen wir zusammen?' => [
            'neuro.passen.titel' => ['Überschrift', 'zeile',
                'Du bist unsicher, ob wir zusammenpassen?'],
            'neuro.passen.text' => ['Text', 'absaetze',
                'Dann können wir genau darüber sprechen. Du musst mir beim ersten Kontakt weder deine Lebensgeschichte erzählen noch eine Diagnose erklären. Sag mir einfach, was dir beim Lernen wichtig ist oder womit du bisher Schwierigkeiten hattest. Dann schauen wir gemeinsam, ob meine Art der Fahrausbildung zu dir passt.'],
        ],
        'Abschluss' => [
            'neuro.cta.titel' => ['Überschrift', 'zeile',
                'Du musst nicht lernen wie alle anderen.'],
            'neuro.cta.text' => ['Text', 'zeilen',
                'Du musst lernen, sicher Auto zu fahren.'],
        ],
    ],
];
