<?php
/**
 * Übersicht der Schaltzentrale (neu gestaltet 30.11.2026).
 *
 * @var string $greeting @var DateTimeImmutable $now @var array $me
 * @var array  $seiten   slug => Seite aus dem Textverzeichnis + geaendert/entwurf/zuletzt
 * @var array  $zuletzt  letzte Änderungen je Seite (slug, titel, zeit, von, anzahl)
 * @var array  $videos   die neuesten Videos @var int $videoCount @var int $videosVisible
 * @var array  $admins   alle Zugänge
 */
$offen = array_filter($seiten, static fn ($s) => $s['entwurf'] > 0);
$vorname = trim(explode(' ', (string) $me['name'])[0] ?? '');
$kuerzel = static function (array $a): string {
    $basis = trim((string) $a['name']) !== '' ? (string) $a['name'] : (string) $a['email'];
    $teile = preg_split('/[\s.@_-]+/', $basis, -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];

    return mb_strtoupper(mb_substr($teile[0], 0, 1) . (isset($teile[1]) && trim((string) $a['name']) !== '' ? mb_substr($teile[1], 0, 1) : ''));
};
?>

<div class="admin-hero dash-hero">
    <div class="admin-hero-text">
        <p class="admin-hero-date">
            <?= e(weekday_long($now)) ?>, <?= e(format_date_long($now)) ?>
        </p>
        <h2><?= e($greeting) ?><?= $vorname !== '' ? ', ' . e($vorname) : '' ?>!</h2>
        <p class="admin-hero-line">
            <span class="dash-live" aria-hidden="true"></span>
            Deine Website ist online. Hier änderst du Texte, trägst Videos ein
            und siehst dir alles vorher in Ruhe an.
        </p>
        <?php if ($vorname === ''): ?>
            <p class="dash-small" style="margin:.5rem 0 0;">
                Wie dürfen wir dich ansprechen?
                <a href="<?= url('/admin/passwort') ?>">Namen eintragen</a>
            </p>
        <?php endif; ?>
    </div>

    <div class="quick-actions">
        <a class="btn btn-primary" href="<?= url('/admin/texte') ?>">Texte bearbeiten</a>
        <a class="btn btn-ghost" href="<?= url('/') ?>" target="_blank" rel="noopener">Website ansehen &nearr;</a>
    </div>
</div>

<?php if ($offen !== []): ?>
    <div class="admin-card card-alert dash-alert">
        <span class="dash-alert-icon" aria-hidden="true"><?= icon('chat') ?></span>
        <p>
            <strong>Noch nicht veröffentlicht:</strong>
            <?php $links = []; foreach ($offen as $slug => $s) {
                $links[] = '<a href="' . url('/admin/texte/' . $slug) . '">' . e($s['titel']) . '</a>';
            } ?>
            Auf <?= implode(', ', $links) ?> wartet ein Entwurf aus der Vorschau.
            Besucher sehen dort weiter den alten Stand, bis du ihn veröffentlichst oder verwirfst.
        </p>
    </div>
<?php endif; ?>

<section class="dash-section">
    <div class="dash-section-head">
        <h2>Deine Seiten</h2>
        <a href="<?= url('/admin/texte') ?>">Alle Texte &rarr;</a>
    </div>

    <div class="dash-pages">
        <?php foreach ($seiten as $slug => $seite): ?>
            <article class="dash-page">
                <h3><a href="<?= url('/admin/texte/' . $slug) ?>"><?= e($seite['titel']) ?></a></h3>
                <?php if (!empty($seite['beschreibung'])): ?>
                    <p class="dash-page-desc"><?= e($seite['beschreibung']) ?></p>
                <?php endif; ?>
                <p class="dash-page-status">
                    <?php if ($seite['entwurf'] > 0): ?>
                        <span class="pill pill-warning">Entwurf offen</span>
                    <?php elseif ($seite['geaendert'] > 0): ?>
                        <span class="pill pill-success">
                            <?= $seite['geaendert'] === 1 ? '1 Text' : $seite['geaendert'] . ' Texte' ?> angepasst
                        </span>
                    <?php else: ?>
                        <span class="muted">noch unverändert</span>
                    <?php endif; ?>
                    <?php if ($seite['zuletzt'] !== null): ?>
                        <span class="muted"><?= e(time_ago(dt($seite['zuletzt']))) ?></span>
                    <?php endif; ?>
                </p>
                <div class="dash-page-actions">
                    <a class="btn btn-primary btn-sm" href="<?= url('/admin/texte/' . $slug) ?>">Bearbeiten</a>
                    <a class="btn btn-ghost btn-sm" href="<?= url($seite['pfad']) ?>" target="_blank" rel="noopener">
                        Ansehen &nearr;<span class="sr-only"> – <?= e($seite['titel']) ?>, öffnet in neuem Tab</span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<div class="dash-cols">
    <section class="admin-card dash-videos">
        <div class="admin-card-head">
            <h2>Neu auf TikTok</h2>
            <a href="<?= url('/admin/videos') ?>">Alle Videos &rarr;</a>
        </div>

        <?php if ($videos === []): ?>
            <p class="muted">Noch kein Video eingetragen. Füg unten einfach den Link ein.</p>
        <?php else: ?>
            <ul class="dash-video-list">
                <?php foreach ($videos as $video): ?>
                    <li>
                        <a href="<?= e($video['url']) ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?= url('/video-vorschau/' . $video['id']) ?>" alt=""
                                 width="<?= (int) $video['thumb_w'] ?>" height="<?= (int) $video['thumb_h'] ?>"
                                 loading="lazy" decoding="async">
                            <span class="dash-video-title"><?= e(Video::displayTitle($video)) ?></span>
                            <span class="dash-video-meta">
                                <?= e(format_date(dt($video['posted_at']))) ?>
                                <?php if ((int) $video['visible'] !== 1): ?> · ausgeblendet<?php endif; ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="muted dash-small">
                <?= $videoCount ?> eingetragen, davon <?= $videosVisible ?> sichtbar.
                Auf der Startseite stehen die drei neuesten sichtbaren.
            </p>
        <?php endif; ?>

        <form class="form dash-video-form" method="post" action="<?= url('/admin/videos') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="von" value="uebersicht">
            <label for="dashVideoLink">Neues Video – Link aus TikTok einfügen</label>
            <div class="dash-inline">
                <input type="url" id="dashVideoLink" name="link" required inputmode="url"
                       placeholder="https://www.tiktok.com/@…/video/…">
                <button class="btn btn-primary" type="submit">Übernehmen</button>
            </div>
            <span class="form-hint">Überschrift, Bild und Datum holt die Seite selbst.</span>
        </form>
    </section>

    <div class="dash-stack">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2>Zuletzt geändert</h2>
            </div>
            <?php if ($zuletzt === []): ?>
                <p class="muted" style="margin:0;">
                    Noch nichts – alle Texte stehen so, wie die Agentur sie gesetzt hat.
                </p>
            <?php else: ?>
                <ul class="dash-feed">
                    <?php foreach ($zuletzt as $eintrag): ?>
                        <li>
                            <a href="<?= url('/admin/texte/' . $eintrag['slug']) ?>"><?= e($eintrag['titel']) ?></a>
                            <span class="muted">
                                <?= $eintrag['anzahl'] === 1 ? '1 Text' : $eintrag['anzahl'] . ' Texte' ?>
                                · <?= e(time_ago(dt($eintrag['zeit']))) ?>
                                <?php if (!empty($eintrag['von'])): ?>· <?= e($eintrag['von']) ?><?php endif; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2>Wer Zugang hat</h2>
                <a href="<?= url('/admin/zugaenge') ?>">Verwalten &rarr;</a>
            </div>
            <ul class="dash-people">
                <?php foreach ($admins as $admin): ?>
                    <li>
                        <span class="dash-avatar" aria-hidden="true"><?= e($kuerzel($admin)) ?></span>
                        <span>
                            <strong><?= e(Admin::label($admin)) ?></strong>
                            <?php if ((int) $admin['id'] === $me['id']): ?><span class="muted">(du)</span><?php endif; ?>
                            <br>
                            <span class="muted dash-small">
                                <?php if (Admin::isPending($admin)): ?>
                                    Einladung offen
                                <?php elseif ($admin['last_login_at'] !== null): ?>
                                    zuletzt da <?= e(time_ago(dt($admin['last_login_at']))) ?>
                                <?php else: ?>
                                    <?= e($admin['email']) ?>
                                <?php endif; ?>
                            </span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>
