<?php
/**
 * @var array $seite   aus dem Textverzeichnis
 * @var array $history key => frühere Fassungen
 * @var int   $entwurf Anzahl der Felder mit Entwurf
 */
$slug = $seite['slug'];
?>

<p class="text-back">
    <a href="<?= url('/admin/texte') ?>">&larr; Alle Seiten</a>
    · <a href="<?= url($seite['pfad']) ?>" target="_blank" rel="noopener">Veröffentlichte Seite ansehen &nearr;</a>
</p>

<?php if ($entwurf > 0): ?>
    <div class="admin-card card-alert text-draft-note">
        <p>
            <strong>Hier liegt ein Entwurf</strong> –
            <?= $entwurf === 1 ? 'ein Text ist' : $entwurf . ' Texte sind' ?> geändert,
            aber noch nicht veröffentlicht. Besucher sehen weiter den alten Stand.
        </p>
        <form class="inline-form" method="post" action="<?= url('/admin/texte/' . $slug . '/verwerfen') ?>"
              data-confirm="Entwurf wirklich verwerfen? Deine noch nicht veröffentlichten Änderungen an dieser Seite gehen verloren.">
            <?= csrf_field() ?>
            <button class="btn btn-ghost btn-sm" type="submit">Entwurf verwerfen</button>
        </form>
    </div>
<?php endif; ?>

<details class="text-help">
    <summary>Wie schreibe ich hier? (Fett, Zeilen, Absätze)</summary>
    <ul class="check-list">
        <li>Schreib einfach, wie du es sonst auch tust.</li>
        <li>Ein Wort <strong>fett</strong>: zwei Sternchen davor und dahinter –
            <code>**Wort**</code>.</li>
        <li>Ein Zeilenumbruch im Feld ist auch auf der Seite ein Zeilenumbruch.</li>
        <li>Wo „Absätze" steht, beginnt nach einer leeren Zeile ein neuer Absatz.</li>
        <li>Steht etwas in geschweiften Klammern, z.&nbsp;B. <code>{fahrschule}</code>,
            lass es stehen – dort setzt die Seite selbst etwas ein.</li>
    </ul>
</details>

<form class="form text-form" id="textForm" method="post"
      action="<?= url('/admin/texte/' . $slug . '/freigeben') ?>" data-text-form>
    <?= csrf_field() ?>

    <?php foreach ($seite['abschnitte'] as $abschnitt => $felder): ?>
        <section class="admin-card">
            <div class="admin-card-head">
                <h2><?= e($abschnitt) ?></h2>
            </div>

            <?php foreach ($felder as $key => $_): ?>
                <?php
                [$label, $art, $standard, $hinweis] = Texte::feld($key);
                $wert      = Texte::bearbeitet($key);
                $istEntwurf = Text::draft($key) !== null;
                $istEigen   = Text::published($key) !== null;
                $id        = 'f-' . str_replace('.', '-', $key);
                $zeilen    = max(2, min(14, (int) ceil(mb_strlen($wert) / 70) + substr_count($wert, "\n")));
                ?>
                <div class="text-field<?= $istEntwurf ? ' is-draft' : '' ?>">
                    <label for="<?= e($id) ?>">
                        <?= e($label) ?>
                        <?php if ($istEntwurf): ?>
                            <span class="pill pill-warning">Entwurf</span>
                        <?php elseif ($istEigen): ?>
                            <span class="pill pill-success">von dir geändert</span>
                        <?php endif; ?>
                        <?php if ($art === 'absaetze'): ?>
                            <span class="muted text-kind">Absätze</span>
                        <?php endif; ?>
                    </label>

                    <?php if ($art === 'zeile'): ?>
                        <input type="text" id="<?= e($id) ?>" name="t[<?= e($key) ?>]"
                               value="<?= e($wert) ?>" maxlength="<?= Texte::MAX_LENGTH ?>"
                               data-standard="<?= e($standard) ?>">
                    <?php else: ?>
                        <textarea id="<?= e($id) ?>" name="t[<?= e($key) ?>]" rows="<?= $zeilen ?>"
                                  maxlength="<?= Texte::MAX_LENGTH ?>" data-autogrow
                                  data-standard="<?= e($standard) ?>"><?= e($wert) ?></textarea>
                    <?php endif; ?>

                    <?php if ($hinweis !== ''): ?>
                        <span class="form-hint"><?= e($hinweis) ?></span>
                    <?php endif; ?>

                    <div class="text-field-tools">
                        <button class="link-button" type="button" data-text-reset="#<?= e($id) ?>"
                                <?= $wert === $standard ? 'hidden' : '' ?>>Ursprünglichen Text einsetzen</button>

                        <?php if (!empty($history[$key])): ?>
                            <details class="text-history">
                                <summary>Frühere Fassungen (<?= count($history[$key]) ?>)</summary>
                                <ul>
                                    <?php foreach ($history[$key] as $i => $alt): ?>
                                        <li>
                                            <span class="muted">bis <?= e(format_datetime(dt($alt['replaced_at']))) ?></span>
                                            <span class="text-history-value"><?= e($alt['value']) ?></span>
                                            <button class="link-button" type="button"
                                                    data-text-set="#<?= e($id) ?>"
                                                    data-value="<?= e($alt['value']) ?>">Diese Fassung einsetzen</button>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>

    <div class="text-actions">
        <p class="text-actions-note" data-text-dirty hidden>Ungespeicherte Änderungen</p>
        <button class="btn btn-ghost" type="submit" formtarget="_blank"
                formaction="<?= url('/admin/texte/' . $slug . '/vorschau') ?>" data-text-preview>
            Vorschau<span class="text-actions-lang"> ansehen</span> &nearr;
        </button>
        <button class="btn btn-primary" type="submit" data-text-publish>Veröffentlichen</button>
    </div>
</form>
