<?php /** @var array $seiten */ ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Welche Seite möchtest du bearbeiten?</h2>
    </div>

    <ul class="text-pages">
        <?php foreach ($seiten as $slug => $seite): ?>
            <li>
                <a class="text-page" href="<?= url('/admin/texte/' . $slug) ?>">
                    <span class="text-page-title"><?= e($seite['titel']) ?></span>
                    <?php if (!empty($seite['beschreibung'])): ?>
                        <span class="text-page-desc"><?= e($seite['beschreibung']) ?></span>
                    <?php endif; ?>
                    <span class="text-page-meta">
                        <?php if ($seite['entwurf'] > 0): ?>
                            <span class="pill pill-warning">Entwurf, noch nicht veröffentlicht</span>
                        <?php endif; ?>
                        <?php if ($seite['geaendert'] > 0): ?>
                            <span class="pill pill-success">
                                <?= $seite['geaendert'] === 1 ? '1 Text' : $seite['geaendert'] . ' Texte' ?> von dir
                            </span>
                        <?php endif; ?>
                        <span class="muted"><?= $seite['felder'] ?> Felder</span>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="admin-card">
    <div class="admin-card-head">
        <h3>So funktioniert es</h3>
    </div>
    <ul class="check-list">
        <li>Du änderst die Texte direkt im Formular – ohne Programmierkenntnisse.</li>
        <li>Mit <strong>Vorschau</strong> siehst du die echte Seite mit deinen Änderungen,
            bevor sie jemand anderes sieht. Gespeichert werden sie dabei als Entwurf.</li>
        <li>Erst mit <strong>Veröffentlichen</strong> stehen sie für alle auf der Website.</li>
        <li>Jeder Text lässt sich auf den ursprünglichen oder einen früheren Stand zurücksetzen.</li>
        <li>Neue Seiten, Bilder und Änderungen am Aussehen macht die Agentur. Danach
            taucht die neue Seite hier von selbst auf.</li>
    </ul>
</div>
