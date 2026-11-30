<?php
/**
 * @var string $greeting @var DateTimeImmutable $now
 * @var int $videoCount @var int $videosVisible
 * @var int $seitenCount @var array<string, string> $entwuerfe slug => Seitentitel
 */
?>

<div class="admin-hero">
    <div class="admin-hero-text">
        <p class="admin-hero-date">
            <?= e(weekday_long($now)) ?>, <?= e(format_date_long($now)) ?>
        </p>
        <h2><?= e($greeting) ?>!</h2>
        <p class="admin-hero-line">
            Hier pflegst du, was auf deiner Website steht.
        </p>
    </div>

    <div class="quick-actions">
        <a class="btn btn-primary" href="<?= url('/admin/texte') ?>">Texte bearbeiten</a>
        <a class="btn btn-ghost" href="<?= url('/admin/videos') ?>">Video eintragen</a>
        <a class="btn btn-ghost" href="<?= url('/') ?>" target="_blank" rel="noopener">Website ansehen &nearr;</a>
    </div>
</div>

<?php if ($entwuerfe !== []): ?>
    <div class="admin-card card-alert">
        <p style="margin:0;">
            <strong>Entwurf, noch nicht veröffentlicht:</strong>
            <?php $links = []; foreach ($entwuerfe as $slug => $titel) {
                $links[] = '<a href="' . url('/admin/texte/' . $slug) . '">' . e($titel) . '</a>';
            } ?>
            <?= implode(', ', $links) ?>.
            Besucher sehen dort weiter den alten Stand, bis du den Entwurf
            veröffentlichst oder verwirfst.
        </p>
    </div>
<?php endif; ?>

<div class="stat-grid">
    <a class="stat-card" href="<?= url('/admin/texte') ?>">
        <span class="stat-value"><?= $seitenCount ?></span>
        <span class="stat-label">Seiten mit Texten</span>
        <span class="stat-meta">bearbeiten und vorab ansehen</span>
    </a>
    <a class="stat-card" href="<?= url('/admin/videos') ?>">
        <span class="stat-value"><?= $videoCount ?></span>
        <span class="stat-label">TikTok-Videos</span>
        <span class="stat-meta">davon <?= $videosVisible ?> sichtbar</span>
    </a>
    <a class="stat-card" href="<?= url('/admin/passwort') ?>">
        <span class="stat-value"><?= icon('shield') ?></span>
        <span class="stat-label">Mein Zugang</span>
        <span class="stat-meta">Passwort ändern</span>
    </a>
</div>
