<?php
declare(strict_types=1);

/**
 * Die Texte der Website, pflegbar in der Schaltzentrale (seit 30.11.2026).
 *
 * WO EIN TEXT STEHT
 *   app/Textverzeichnis/*.php  eine Datei je Seite der Schaltzentrale, mit
 *                              Abschnitten, Feldern und dem Standardtext
 *   Templates                  rufen den Text über t('schluessel') ab
 *   Tabelle texts (Model Text) nur, was Sarah geändert hat
 *
 * NEUE SEITE: Datei im Textverzeichnis anlegen (Nummer vorn = Reihenfolge),
 * im Template die Texte durch t()/t_absaetze() ersetzen – fertig, die
 * Schaltzentrale zeigt die Seite von selbst.
 *
 * ⛔ WAS HIER NICHT HINEINGEHÖRT: alles, was Nils-Digital nennt oder verlinkt
 * (Streifen unter dem Fuß, /wegbegleiter/nils-digital, die Wegbegleiter-
 * Kachel). Der Backlink bleibt in der Hand der Agentur (Nils, 30.11.2026).
 * Der Riegel steht unten in GESPERRT – ein Schlüssel mit diesem Anfang
 * bricht das Laden ab, statt still bearbeitbar zu werden.
 *
 * PLATZHALTER wie {fahrschule} setzt das Template ein (siehe html()). Das
 * Feld nennt sie im Hinweis, damit Sarah weiß, dass sie stehen bleiben.
 *
 * SARAH SCHREIBT KEIN HTML. Ihr Text wird immer escaped. Erlaubt sind:
 *   **Wort**      fett
 *   Zeilenumbruch neue Zeile (<br>), wo das Feld es zulässt
 *   Leerzeile     neuer Absatz, nur in Feldern der Art „absaetze"
 *
 * FELDARTEN
 *   zeile     eine Zeile, ohne Umbruch
 *   zeilen    mehrere Zeilen, Umbruch wird <br>
 *   absaetze  mehrere Absätze, jeder wird ein eigenes <p>
 */
final class Texte
{
    public const ARTEN = ['zeile', 'zeilen', 'absaetze'];

    /** Höchstlänge eines Feldes – ein Feld ist ein Abschnitt, kein Buch. */
    public const MAX_LENGTH = 6000;

    /** Diese Schlüssel-Anfänge dürfen im Verzeichnis nie auftauchen. */
    private const GESPERRT = ['nd.', 'nils', 'wegbegleiter.nils'];

    /** Sitzungsschlüssel: Vorschau eingeschaltet. */
    public const VORSCHAU_KEY = '_text_vorschau';

    /** @var array<string, array>|null */
    private static ?array $seiten = null;

    /** @var array<string, array{0: string, 1: string, 2: string, 3: string, seite: string}>|null */
    private static ?array $felder = null;

    private static ?bool $vorschau = null;

    // -----------------------------------------------------------------------
    // Verzeichnis
    // -----------------------------------------------------------------------

    /** Alle Seiten, sortiert nach der Nummer im Dateinamen. slug => Seite */
    public static function seiten(): array
    {
        if (self::$seiten !== null) {
            return self::$seiten;
        }

        $dateien = glob(APP_ROOT . '/app/Textverzeichnis/*.php') ?: [];
        sort($dateien, SORT_NATURAL);

        self::$seiten = [];
        self::$felder = [];
        foreach ($dateien as $datei) {
            $slug  = preg_replace('/^\d+-/', '', basename($datei, '.php'));
            $seite = require $datei;
            $seite['slug'] = $slug;

            foreach ($seite['abschnitte'] as $abschnitt => $felder) {
                foreach ($felder as $key => $feld) {
                    self::pruefe($key, $feld, $datei);
                    self::$felder[$key] = [
                        $feld[0], $feld[1], $feld[2], $feld[3] ?? '',
                        'seite' => $slug,
                    ];
                }
            }
            self::$seiten[$slug] = $seite;
        }

        return self::$seiten;
    }

    public static function seite(string $slug): ?array
    {
        return self::seiten()[$slug] ?? null;
    }

    /** Alle Schlüssel einer Seite. */
    public static function schluessel(string $slug): array
    {
        $seite = self::seite($slug);
        if ($seite === null) {
            return [];
        }
        $keys = [];
        foreach ($seite['abschnitte'] as $felder) {
            $keys = [...$keys, ...array_keys($felder)];
        }

        return $keys;
    }

    /** [Bezeichnung, Art, Standardtext, Hinweis, 'seite' => slug] */
    public static function feld(string $key): array
    {
        self::seiten();
        if (!isset(self::$felder[$key])) {
            throw new LogicException("Text „{$key}\" steht nicht im Textverzeichnis.");
        }

        return self::$felder[$key];
    }

    private static function pruefe(string $key, array $feld, string $datei): void
    {
        foreach (self::GESPERRT as $anfang) {
            if (str_starts_with($key, $anfang)) {
                throw new LogicException("{$key} in {$datei}: Nils-Digital-Texte sind nicht bearbeitbar.");
            }
        }
        if (isset(self::$felder[$key])) {
            throw new LogicException("{$key} steht doppelt im Textverzeichnis ({$datei}).");
        }
        if (!isset($feld[0], $feld[1], $feld[2]) || !in_array($feld[1], self::ARTEN, true)) {
            throw new LogicException("{$key} in {$datei}: erwartet [Bezeichnung, Art, Standardtext].");
        }
    }

    // -----------------------------------------------------------------------
    // Stände eines Textes
    // -----------------------------------------------------------------------

    public static function standard(string $key): string
    {
        return self::feld($key)[2];
    }

    /** Was Besucher sehen. */
    public static function veroeffentlicht(string $key): string
    {
        return Text::published($key) ?? self::standard($key);
    }

    /** Was die Bearbeitung zeigt: Entwurf, sonst der veröffentlichte Stand. */
    public static function bearbeitet(string $key): string
    {
        return Text::draft($key) ?? self::veroeffentlicht($key);
    }

    /** Der Text, wie er auf der Seite steht – in der Vorschau samt Entwurf. */
    public static function roh(string $key): string
    {
        return self::vorschau() ? self::bearbeitet($key) : self::veroeffentlicht($key);
    }

    /**
     * Läuft gerade eine Vorschau? Nur für angemeldete Personen, und nur, wenn
     * sie sie über „Vorschau" eingeschaltet haben. Besucher sehen nie einen
     * Entwurf.
     */
    public static function vorschau(): bool
    {
        if (self::$vorschau === null) {
            self::$vorschau = session_status() === PHP_SESSION_ACTIVE
                && !empty($_SESSION[self::VORSCHAU_KEY])
                && Auth::check();
        }

        return self::$vorschau;
    }

    public static function vorschauStarten(): void
    {
        ensure_session();
        $_SESSION[self::VORSCHAU_KEY] = true;
        self::$vorschau = null;
    }

    public static function vorschauBeenden(): void
    {
        ensure_session();
        unset($_SESSION[self::VORSCHAU_KEY]);
        self::$vorschau = null;
    }

    // -----------------------------------------------------------------------
    // Eingabe und Ausgabe
    // -----------------------------------------------------------------------

    /** Was aus dem Formular kommt, in eine verlässliche Form bringen. */
    public static function normalisiere(string $key, string $wert): string
    {
        $wert = str_replace(["\r\n", "\r"], "\n", $wert);
        // Steuerzeichen raus, Tab wird Leerzeichen.
        $wert = preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/u', '', str_replace("\t", ' ', $wert)) ?? '';
        $wert = preg_replace('/[ ]+\n/', "\n", $wert) ?? $wert;
        $wert = trim($wert);

        $art = self::feld($key)[1];
        if ($art === 'zeile') {
            $wert = preg_replace('/\s*\n\s*/', ' ', $wert) ?? $wert;
        } elseif ($art === 'zeilen') {
            $wert = preg_replace("/\n{2,}/", "\n", $wert) ?? $wert;
        } else {
            $wert = preg_replace("/\n{3,}/", "\n\n", $wert) ?? $wert;
        }

        return mb_substr($wert, 0, self::MAX_LENGTH);
    }

    /**
     * Ein Text als HTML, ohne umschließendes Element. Für zeile/zeilen.
     *
     * $platzhalter: '{name}' => fertiges HTML. So steht ein Wert aus der
     * Konfiguration mitten im Text (der Link zur Fahrschule), ohne dass
     * Sarah ihn abtippen muss. Ersetzt wird NACH dem Escapen.
     *
     * @param array<string, string> $platzhalter
     */
    public static function html(string $key, array $platzhalter = []): string
    {
        $feld = self::feld($key);
        if ($feld[1] === 'absaetze') {
            return self::absaetze($key, '', $platzhalter);
        }

        return strtr(self::inline(self::roh($key)), $platzhalter);
    }

    /**
     * Ein Absatz-Feld als Folge von <p>, optional mit Klasse.
     * @param array<string, string> $platzhalter
     */
    public static function absaetze(string $key, string $klasse = '', array $platzhalter = []): string
    {
        $auf = $klasse !== '' ? '<p class="' . e($klasse) . '">' : '<p>';
        $html = [];
        foreach (preg_split("/\n\s*\n/", self::roh($key)) ?: [] as $absatz) {
            $absatz = trim($absatz);
            if ($absatz !== '') {
                $html[] = $auf . strtr(self::inline($absatz), $platzhalter) . '</p>';
            }
        }

        return implode("\n", $html);
    }

    /** Ein zeilen-Feld als Liste: jede Zeile ein <li>. */
    public static function liste(string $key, array $platzhalter = []): string
    {
        $html = [];
        foreach (explode("\n", self::roh($key)) as $zeile) {
            $zeile = trim($zeile);
            if ($zeile !== '') {
                $html[] = '<li>' . strtr(self::inline($zeile), $platzhalter) . '</li>';
            }
        }

        return implode("\n", $html);
    }

    /** Escapen, **fett**, Zeilenumbruch. Mehr gibt es nicht – mit Absicht. */
    public static function inline(string $text): string
    {
        // ENT_NOQUOTES: Der Text steht nur zwischen Tags, nie in einem Attribut
        // (dafür gibt es t_roh() + e()). So bleiben Sarahs „…"-Zeichen im HTML,
        // wie sie sind, statt als &quot; zu erscheinen.
        $html = htmlspecialchars($text, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $html = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $html) ?? $html;

        return str_replace("\n", '<br>', $html);
    }
}
