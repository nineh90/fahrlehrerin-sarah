<?php
declare(strict_types=1);

/**
 * /admin/texte – Sarah pflegt die Texte ihrer Website (seit 30.11.2026).
 *
 * Der Ablauf, und warum er so ist:
 *   1. Sie ändert im Formular.
 *   2. „Vorschau" legt ihre Änderungen als ENTWURF ab und öffnet die echte
 *      Seite in einem neuen Tab – mit Entwurf, mit Hinweisband, nur für sie.
 *      Sie muss dafür nichts speichern oder freigeben.
 *   3. „Veröffentlichen" macht den Entwurf für alle sichtbar.
 *      „Verwerfen" wirft ihn weg.
 *
 * Welche Texte es gibt, steht im Textverzeichnis (app/Texte.php). Was dort
 * nicht steht, lässt sich hier auch nicht ändern – darüber bleibt alles von
 * Nils-Digital außen vor.
 */
final class AdminTextController
{
    public function index(): void
    {
        Auth::require();

        $seiten = [];
        foreach (Texte::seiten() as $slug => $seite) {
            $geaendert = 0;
            $entwurf = 0;
            foreach (Texte::schluessel($slug) as $key) {
                $geaendert += Text::published($key) !== null ? 1 : 0;
                $entwurf   += Text::draft($key) !== null ? 1 : 0;
            }
            $seiten[$slug] = $seite + [
                'felder'    => count(Texte::schluessel($slug)),
                'geaendert' => $geaendert,
                'entwurf'   => $entwurf,
            ];
        }

        render('admin/texte', [
            'title'  => 'Texte',
            'seiten' => $seiten,
        ], 'admin/layout');
    }

    public function edit(string $slug): void
    {
        Auth::require();
        $seite = $this->seiteOder404($slug);
        $keys = Texte::schluessel($slug);

        render('admin/texte-bearbeiten', [
            'title'   => 'Texte: ' . $seite['titel'],
            'seite'   => $seite,
            'history' => Text::history($keys),
            'entwurf' => count(array_filter($keys, static fn ($k) => Text::draft($k) !== null)),
        ], 'admin/layout');
    }

    /** Entwurf ablegen und die Seite in der Vorschau öffnen (neuer Tab). */
    public function preview(string $slug): void
    {
        Auth::require();
        verify_csrf();
        $seite = $this->seiteOder404($slug);

        $this->entwuerfeAblegen($slug, $this->eingaben($slug));
        Texte::vorschauStarten();

        redirect($seite['pfad']);
    }

    public function publish(string $slug): void
    {
        Auth::require();
        verify_csrf();
        $seite = $this->seiteOder404($slug);
        $werte = $this->eingaben($slug);

        $fehler = $this->pruefen($werte);
        if ($fehler !== []) {
            // Nichts geht verloren: Was sie getippt hat, liegt als Entwurf da.
            $this->entwuerfeAblegen($slug, $werte);
            set_flash('error', 'Noch nicht veröffentlicht. ' . implode(' ', $fehler));
            redirect('/admin/texte/' . $slug);
        }

        $neu = [];
        foreach ($werte as $key => $wert) {
            // Gleich dem Standardtext = keine eigene Fassung. So kommt eine
            // spätere Änderung der Agentur an diesem Text auch an.
            $neu[$key] = $wert === Texte::standard($key) ? null : $wert;
        }
        Text::publish($neu, Auth::user()['id']);

        set_flash('success', 'Veröffentlicht – „' . $seite['titel'] . '" zeigt jetzt deine Fassung.');
        redirect('/admin/texte/' . $slug);
    }

    public function discard(string $slug): void
    {
        Auth::require();
        verify_csrf();
        $this->seiteOder404($slug);

        Text::discardDrafts(Texte::schluessel($slug));
        set_flash('info', 'Entwurf verworfen. Es gilt wieder der veröffentlichte Text.');
        redirect('/admin/texte/' . $slug);
    }

    /** Aus dem Hinweisband der Vorschau heraus. */
    public function endPreview(): void
    {
        Auth::require();
        verify_csrf();
        Texte::vorschauBeenden();

        $zurueck = (string) ($_POST['zurueck'] ?? '/');
        // Nur eigene Pfade – kein Sprungbrett auf fremde Seiten.
        if (!str_starts_with($zurueck, '/') || str_starts_with($zurueck, '//') || str_contains($zurueck, '\\')) {
            $zurueck = '/';
        }
        redirect($zurueck);
    }

    // -----------------------------------------------------------------------

    private function seiteOder404(string $slug): array
    {
        $seite = Texte::seite($slug);
        if ($seite === null) {
            http_response_code(404);
            render('errors/404', ['title' => 'Seite nicht gefunden', 'noindex' => true]);
            exit;
        }

        return $seite;
    }

    /** Formularwerte der Seite, bereinigt. Fehlt ein Feld, gilt der bisherige Stand. */
    private function eingaben(string $slug): array
    {
        $post = (array) ($_POST['t'] ?? []);
        $werte = [];
        foreach (Texte::schluessel($slug) as $key) {
            $werte[$key] = isset($post[$key]) && is_string($post[$key])
                ? Texte::normalisiere($key, $post[$key])
                : Texte::bearbeitet($key);
        }

        return $werte;
    }

    /** @param array<string, string> $werte */
    private function entwuerfeAblegen(string $slug, array $werte): void
    {
        $entwuerfe = [];
        foreach ($werte as $key => $wert) {
            // Gleich dem, was ohnehin online steht, ist kein Entwurf.
            $entwuerfe[$key] = $wert === Texte::veroeffentlicht($key) ? null : $wert;
        }
        Text::saveDrafts($entwuerfe, Auth::user()['id']);
    }

    /** @param array<string, string> $werte @return string[] */
    private function pruefen(array $werte): array
    {
        $leer = [];
        $platzhalter = [];
        foreach ($werte as $key => $wert) {
            $feld = Texte::feld($key);
            if ($wert === '') {
                $leer[] = '„' . $feld[0] . '"';
            }
            preg_match_all('/\{[a-z]+\}/', $feld[2], $treffer);
            foreach ($treffer[0] as $muss) {
                if (!str_contains($wert, $muss)) {
                    $platzhalter[] = '„' . $feld[0] . '" (' . $muss . ')';
                }
            }
        }

        $fehler = [];
        if ($leer !== []) {
            $fehler[] = 'Leer sind: ' . implode(', ', $leer) . '. Ein leeres Feld hinterlässt '
                . 'eine Lücke auf der Seite – über „Ursprünglichen Text einsetzen" kommt der alte zurück.';
        }
        if ($platzhalter !== []) {
            $fehler[] = 'Hier fehlt ein Platzhalter in geschweiften Klammern: '
                . implode(', ', $platzhalter) . '. Er muss stehen bleiben, dort setzt die Seite den Namen ein.';
        }

        return $fehler;
    }
}
