<?php /* /neurodivergenz – SAR-65, 21.08.2026.

         DER GESAMTE SICHTBARE TEXT DIESER SEITE IST VON SARAH und damit tabu
         für Umformulierungen (siehe CLAUDE.md). Sie hat ihn am Stück
         geschrieben, mit eigenen Zwischenüberschriften; die Aufteilung auf
         Abschnitte, Listen und Kacheln ist von uns, der Wortlaut nicht.

         WAS AN IHRER VORLAGE VERÄNDERT WURDE, vollständig:
         - Ihre Zwischenüberschriften sind Überschriften geworden (h2), nicht
           erster Satz eines Absatzes. Wortlaut unverändert, samt Satzzeichen –
           „Diagnose? Keine Voraussetzung für ein Gespräch." behält den Punkt.
         - Zwei Aufzählungen sind Listen statt Fließtext (siehe unten).
         - Die letzten zwei Sätze stehen im Schlussband statt im Absatz davor.
         Sonst nichts. Kein Satz gekürzt, keiner ergänzt, keine Reihenfolge
         gedreht.

         WARUM DAS EINE EIGENE SEITE IST und kein Abschnitt auf
         /fahren-mit-handicap: Der Anlass war Sarahs Satz „Ich habe bisher
         nicht ein Wort über die Menschen mit unsichtbaren Behinderungen
         gefunden". Als siebter Abschnitt einer fremden Seite wäre es
         weiterhin nicht gefunden. Dazu kommt, dass die beiden Seiten von
         Verschiedenem handeln: dort Technik am Auto und der Weg über die
         Behörde, hier die Art zu unterrichten.

         KEINE HINWEISKÄSTEN, KEINE RATSCHLÄGE VON UNS. Die Seite richtet sich
         an Menschen, die zu viele Reize schlecht vertragen; jeder Kasten, den
         wir dazuerfinden, ist einer mehr. Was hier steht, steht von ihr. */ ?>
<?php /* SEIT SAR-113 (31.08.2026) EINE ECHTE HERO, wie auf
         /fahren-mit-handicap. Hier stand eine `.page-head`, also das schmale
         Band ohne Bild und ohne Weg weiter. Die Mechanik (`hero--photo`)
         liegt seit SAR-103 ungenutzt in theme.css und ist dieselbe, die dort
         die Startseite getragen hat.

         SEIT SAR-114 (31.08.2026) STEHT HIER EIN SCHAUBILD STATT EINES
         FOTOS: das Neurodivergenz-Spektrum als Kreisbild – ein Kern, darum
         sechs Felder (Hochbegabung, Autismus, Tourette-Syndrom, Dyskalkulie,
         Dyslexie, AD(H)S). Es löst das Autofoto von SAR-113 ab, das ein paar
         Stunden alt war. Dessen Aufgabe war, das Auto zu zeigen, ohne das
         Rollstuhlzeichen zu wiederholen – die Seite handelt von
         Behinderungen, die man nicht sieht. Das Schaubild löst dieselbe
         Aufgabe direkter: Es sagt, worüber die Seite spricht, statt es zu
         umgehen. `hero-fahrschulauto-fenster.jpg` bleibt als Rückfall liegen.

         ES IST KEIN BILD, SONDERN HTML UND CSS – und das ist die eigentliche
         Arbeit an diesem Ticket. Geliefert wurde eine fertige Grafik. Sie
         hatte zwei Probleme, die ein Nachbau beide erledigt:

         · HERKUNFT. Die Vorlage war ein Bildschirmfoto aus einer fremden
           Veröffentlichung, Lizenz ungeklärt – auf einer Seite, die seit
           demselben Tag öffentlich und indexierbar ist. Der Nachbau gehört
           uns.
         · TEXT IM BILD. Jedes Wort darin war gemalt: nicht skalierbar, nicht
           markierbar, für Vorlesesoftware unsichtbar, für Google unlesbar.
           Genau das, was die Konvention dieser Seite ausdrücklich vermeidet.
           Jetzt steht hier eine Liste mit sechs Einträgen. Sie wächst mit der
           Schriftgröße des Browsers, lässt sich kopieren, wird vorgelesen –
           und die Suchmaschine liest „Autismus", „AD(H)S" und
           „Tourette-Syndrom" als Text auf einer Seite, die genau danach
           gefunden werden soll.

         Die Farben sind Sarahs Regenbogen aus theme.css und nicht die der
         Vorlage. Sie sitzen so, wie die Vorlage sie hatte (rot oben, dann im
         Uhrzeigersinn), nur mit den Tönen der Seite.

         DIE REIHENFOLGE IM MARKUP IST DIE VORLESEREIHENFOLGE und zugleich
         der Weg im Kreis: oben anfangen, im Uhrzeigersinn weiter. Die
         Positionen stehen in nd-base.css als `:nth-child`, damit hier nur
         Text steht.

         KEIN NEUER TEXT. Überschrift und Vorspann sind Wort für Wort die
         alten, der Vorspann trägt nur `hero-lead` statt `page-lead`.

         UND KEIN KNOPF, wie auf der Schwesterseite (Sarah über Nils,
         31.08.2026). Kurz stand hier einer. Er ist entfallen: Die Seite
         richtet sich an Menschen, die mit zu vielen Reizen auf einmal
         schlecht zurechtkommen – dieselbe Überlegung, aus der sie ohne
         Hinweiskästen auskommt. Der Weg zum Kontakt steht im Menü, im Fuß und
         im Schlussband. */ ?>
<section class="hero hero--photo hero--photo-auto">
    <div class="container hero-inner">
        <div class="duo duo--narrow-media">
            <div class="hero-content">
                <h1><?= t('neuro.hero.titel') ?></h1>
                <p class="hero-lead"><?= t('neuro.hero.text') ?></p>
            </div>

            <div class="duo-media">
                <figure class="spektrum">
                    <p class="spektrum-kern">Neurodivergenz</p>
                    <ul class="spektrum-ring">
                        <li class="spektrum-feld">Hochbegabung</li>
                        <li class="spektrum-feld">Autismus</li>
                        <li class="spektrum-feld">Tourette-Syndrom</li>
                        <li class="spektrum-feld">Dyskalkulie</li>
                        <li class="spektrum-feld">Dyslexie</li>
                        <li class="spektrum-feld">AD(H)S</li>
                    </ul>
                </figure>
            </div>
        </div>
    </div>
</section>

<?php /* Der Einstieg steht OHNE eigene Überschrift. Sarah hat ihm keine
         gegeben, und eine von uns wäre der einzige Satz auf der Seite, den
         sie nicht geschrieben hat – ausgerechnet der erste. Die Überschrift
         darüber ist die H1, das reicht: Ein Vorspann direkt unter dem Titel
         braucht keine zweite. */ ?>
<section class="section">
    <div class="container">
        <div class="prose">
            <?= t_absaetze('neuro.intro.text') ?>
            
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <div class="section-head-text">
                <h2><?= t('neuro.kraft.titel') ?></h2>
            </div>
        </div>

        <div class="prose">
            <p><?= t('neuro.kraft.einleitung') ?></p>

            <?php /* SECHS EINWORT-SÄTZE ALS LISTE, nicht als Absatz. Sarah hat
                     sie am Stück geschrieben: „Verkehr beobachten. Schilder
                     wahrnehmen. Spiegel kontrollieren. …" – im Fließtext ist das
                     ein Block aus sechs Punkten, der genau das tut, wovon er
                     handelt: alles auf einmal. Untereinander gesetzt liest man
                     sie einzeln, und die Menge wird sichtbar, statt zu erschlagen.

                     Bewusst OHNE Häkchen (`.check-list`): Das sind keine Vorzüge,
                     sondern die Last, um die es im Absatz danach geht. Ein Haken
                     davor läse sich wie eine Erfolgsliste. */ ?>
            <ul class="beat-list">
<?= t_liste('neuro.kraft.liste') ?>
</ul>

            <?= t_absaetze('neuro.kraft.text') ?>
            
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div class="section-head-text">
                <h2><?= t('neuro.lernen.titel') ?></h2>
            </div>
        </div>

        <div class="prose">
            <p><?= t('neuro.lernen.einleitung') ?></p>

            <?php /* Neun Punkte. Einspaltig wäre das eine Kolonne, die über den
                     Bildschirmrand hinausläuft – hier stehen sie ab 720 px in
                     zwei Spalten (`--two`, Regel in nd-base.css). Häkchen sind
                     an dieser Stelle richtig: Sarah zählt auf, was hilft. */ ?>
            <ul class="check-list check-list--two">
<?= t_liste('neuro.lernen.liste') ?>
</ul>

            <?= t_absaetze('neuro.lernen.text') ?>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="duo">
            <div class="duo-media photo-wrap">
                <?php /* ZWEI FOTOS STATT EINEM, seit dem 31.08.2026 (SAR-110,
                         Sarahs Wunsch). Hier stand `sarah-messe.jpg` – sie
                         allein am Messestand. Der Abschnitt steht weiterhin
                         genau hier und aus dem alten Grund: „Du musst dich bei
                         mir nicht verstellen" ist der Absatz, in dem es um sie
                         als Person geht und nicht um Methode. Am TEXT ist
                         nichts geändert.

                         WAS DIE BEIDEN BILDER BESSER KÖNNEN als das Messefoto:
                         Der Absatz spricht von zweien – „sag es", „frag nach",
                         „wir können darüber sprechen". Auf einem Foto, das nur
                         sie zeigt, ist der andere nicht da. Hier ist er es
                         zweimal: einmal die Kollegin, einmal ein Fahrschüler
                         im Auto.

                         DAS ARGUMENT VON FRÜHER GILT WEITER, es ist nur enger
                         geworden: Wer wegen Reizverarbeitung hier liest,
                         braucht eine ruhige Seite. Zwei Bilder in EINEM
                         Abschnitt sind noch ruhig – der Rest der Seite bleibt
                         bildlos, und genau das ist die Grenze. Wer hier ein
                         drittes anhängt, hat sie überschritten.

                         Sie liegen versetzt und gegeneinander gekippt
                         (`.photo-pair`, nd-base.css): das Hochformat links
                         oben, das Querformat rechts darunter und leicht
                         darüberliegend. Nebeneinander wären beide zu klein,
                         gestapelt wäre die Spalte doppelt so hoch wie der Text
                         daneben.

                         `.photo--right` dreht das zweite in die Gegenrichtung.
                         Beide gleich gekippt sähen aus wie ein Versehen im
                         Stylesheet; gegeneinander sieht es nach Hand aus –
                         dieselbe Überlegung wie beim einzelnen Rahmen.

                         DAS MESSEFOTO IST NICHT GELÖSCHT, es liegt weiter als
                         `sarah-messe.jpg` im Ordner. Es lag dort schon einmal
                         ungenutzt, zwischen dem 17.08. und heute. */ ?>
                <div class="photo-pair">
                    <figure class="photo">
                        <img src="<?= asset('img/sarah-und-kollegin.jpg') ?>"
                             alt="Sarah und eine Kollegin am Straßenrand, beide mit
                                  Headset; die Kollegin zeigt den Daumen nach oben"
                             width="900" height="1200" loading="lazy" decoding="async">
                    </figure>
                    <figure class="photo photo--right">
                        <img src="<?= asset('img/sarah-fahrstunde-handicap.jpg') ?>"
                             alt="Sarah und ein Fahrschüler angeschnallt im Auto, hinter
                                  ihnen liegt ein zusammengeklappter Rollstuhl"
                             width="900" height="675" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>

            <div class="duo-text">
                <h2><?= t('neuro.verstellen.titel') ?></h2>
                <?= t_absaetze('neuro.verstellen.text') ?>
                
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div class="section-head-text">
            <?php /* Das Fragezeichen mitten in der Überschrift und der Punkt am
                         Ende sind ihre – nicht glätten. */ ?>
                <h2><?= t('neuro.diagnose.titel') ?></h2>
            </div>
        </div>

        <div class="prose">
            <?= t_absaetze('neuro.diagnose.text') ?>
            
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <?php /* DIESELBE ÜBERSCHRIFT STAND BIS ZUM 21.08.2026 AUCH AUF
                 /fahren-mit-handicap. Dort heißt der Abschnitt seit SAR-84
                 „Was wir vorher klären müssen" – Sarahs eigener Text, der
                 dieselbe Grenze zieht und noch dazu sagt, was sie sehr wohl
                 beurteilen kann.

                 Die beiden Seiten sprechen damit nicht mehr wortgleich, aber
                 im selben Muster: „Ich bin Fahrlehrerin – keine Ärztin und
                 keine Gutachterin" dort, „keine Ärztin und keine
                 Psychotherapeutin" hier. Beide Sätze sind ihre. */ ?>
        <div class="notice" style="--card-accent: var(--accent-surface);">
            <?= icon('shield') ?>
            <div>
                <h3><?= t('neuro.grenze.titel') ?></h3>
                <?= t_absaetze('neuro.grenze.text') ?>
                
            </div>
        </div>

        <?php /* SARAHS ZERTIFIKAT, seit SAR-131 (23.09.2026). Es steht direkt
                 unter „Was ich nicht beurteilen kann", weil es die andere Hälfte
                 davon ist: Ärztin ist sie nicht – ausgebildet für genau diese
                 Menschen aber schon.

                 GEZEIGT ALS VORSCHAU, GEÖFFNET ALS PDF. Ein eingebetteter
                 PDF-Viewer taugt auf dem Handy nicht und ist für die Suche
                 unsichtbar. Die Vorschau ist ein Standbild der einzigen Seite
                 (pdftoppm → magick, 800 px), das PDF öffnet im neuen Tab, dort
                 lässt es sich speichern. Kein `download`-Attribut: Auf dem
                 Handy will man es ansehen, nicht in einem Ordner suchen.

                 Die Wörter hier sind VON UNS – die einzigen auf dieser Seite
                 (siehe Kopf der Datei). Bewusst nur der Titel des Zertifikats
                 und eine Linkzeile, keine Erklärung dazu. */ ?>
        <div class="doc-card">
            <a class="doc-card-preview"
               href="<?= asset('docs/sarah-zertifikat-neurodiversitaetscoach.pdf') ?>"
               target="_blank" rel="noopener" tabindex="-1" aria-hidden="true">
                <img src="<?= asset('img/zertifikat-neurodiversitaetscoach.jpg') ?>"
                     alt="" width="800" height="566" loading="lazy" decoding="async">
            </a>
            <div>
                <h3><?= t('neuro.zertifikat.titel') ?></h3>
                <p>
                    <a href="<?= asset('docs/sarah-zertifikat-neurodiversitaetscoach.pdf') ?>"
                       target="_blank" rel="noopener">Mein Zertifikat ansehen</a>
                    <span class="doc-card-meta">(PDF, 590 KB)</span>
                </p>
            </div>
        </div>

        <?php /* Der Weg zur Nachbarseite. Bewusst eine nüchterne Zeile und kein
                 Kasten mit Werbetext: Die beiden Seiten stehen im Menü
                 nebeneinander, hier steht nur derselbe Weg für alle, die das
                 Menü nicht benutzen. Auf /fahren-mit-handicap steht die
                 spiegelbildliche Zeile. */ ?>
        <p class="cross-link">
            Zum anderen Schwerpunkt:
            <a href="<?= url('/fahren-mit-handicap') ?>">Fahren mit körperlichem Handicap</a>
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div class="section-head-text">
                <h2><?= t('neuro.passen.titel') ?></h2>
            </div>
        </div>

        <div class="prose">
            <?= t_absaetze('neuro.passen.text') ?>
        </div>
    </div>
</section>

<?php /* DAS SCHLUSSBAND IST IHR LETZTER SATZ, unverändert und ungeteilt:
         „Du musst nicht lernen wie alle anderen. Du musst lernen, sicher Auto
         zu fahren." Die beiden Sätze standen bei ihr am Ende des Absatzes
         darüber; hier tragen sie das Band.

         Das ist der Grund, warum auf dieser Seite kein einziges Wort
         Werbetext von uns steht: Jede andere Seite hat im Schlussband einen
         Satz, den wir geschrieben haben („Genau dafür ist das erste Telefonat
         da"). Hier war er nicht nötig – ihr Schluss ist der bessere.

         SEIT SAR-101 (31.08.2026) GILT DAS OHNE EINSCHRÄNKUNG: Bis dahin
         war die Aufschrift des Knopfes die eine Ausnahme. Der Knopf ist
         gefallen, damit ist auf dieser Seite kein Wort mehr von uns. */ ?>
<section class="cta-band">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-text">
                <h2><?= t('neuro.cta.titel') ?></h2>
                <p><?= t('neuro.cta.text') ?></p>
            </div>
            <?php /* HIER STAND DER SANDER-KNOPF – gefallen am 31.08.2026 mit
                     Ticket SAR-101 (Sarah: „zu viel Sander"). Damit ist auch
                     SAR-93 hier zurückgenommen, das ihn am 23.08.2026
                     anstelle von „Lass uns reden" gesetzt hatte.

                     DAMIT STIMMT DER HINWEIS WEITER OBEN WIEDER WÖRTLICH:
                     Auf dieser Seite steht jetzt tatsächlich kein einziges
                     Wort von uns. Die Knopfaufschrift war die letzte
                     Ausnahme, und die ist mit dem Knopf weg. */ ?>
        </div>
    </div>
</section>
