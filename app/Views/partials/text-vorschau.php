<?php
/* Hinweisband der Vorschau (Texte der Website, 30.11.2026). Wird im Layout
   nur eingebunden, wenn Texte::vorschau() gilt – also nie für Besucher.
   „Zur Bearbeitung" führt zu der Seite der Schaltzentrale, die diese Seite
   pflegt; ohne passenden Eintrag zur Übersicht. */
$bearbeiten = '/admin/texte';
foreach (Texte::seiten() as $slug => $seite) {
    if ($seite['pfad'] === current_path()) {
        $bearbeiten .= '/' . $slug;
        break;
    }
}
?>
<div class="text-preview-band" role="status">
    <span><strong>Vorschau – noch nicht veröffentlicht.</strong> Nur du siehst diese Fassung.</span>
    <a href="<?= url($bearbeiten) ?>">Zur Bearbeitung</a>
    <form method="post" action="<?= url('/admin/texte/vorschau-beenden') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="zurueck" value="<?= e(current_path()) ?>">
        <button class="btn btn-sm" type="submit">Vorschau beenden</button>
    </form>
</div>
