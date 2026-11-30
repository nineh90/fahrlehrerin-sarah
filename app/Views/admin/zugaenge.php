<?php
/**
 * @var array $admins @var array $me
 * @var ?array $neuerLink  frisch erzeugter Link, genau einmal angezeigt
 */
?>

<?php if ($neuerLink !== null): ?>
    <?php $einladung = $neuerLink['purpose'] === 'einladung'; ?>
    <div class="admin-card card-alert">
        <div class="admin-card-head">
            <h2>
                <?= $einladung
                    ? 'Einladung für ' . e($neuerLink['label'])
                    : 'Neuer Link für ' . e($neuerLink['label']) ?>
            </h2>
        </div>

        <p style="margin-top:0;">
            <?php if ($neuerLink['mailed']): ?>
                Der Link ist per Mail an <strong><?= e($neuerLink['email']) ?></strong> unterwegs.
                Kommt nichts an, kannst du ihn auch selbst weitergeben, zum Beispiel per WhatsApp:
            <?php else: ?>
                <strong>Die Mail an <?= e($neuerLink['email']) ?> konnte nicht verschickt werden.</strong>
                Gib den Link bitte selbst weiter, zum Beispiel per WhatsApp:
            <?php endif; ?>
        </p>

        <div class="form-row" style="display:flex; gap:.6rem; align-items:center;">
            <input type="text" id="zugangLink" value="<?= e($neuerLink['url']) ?>" readonly
                   aria-label="Link zum Weitergeben" style="flex:1;">
            <button class="btn btn-primary btn-sm" type="button" data-copy="#zugangLink">Kopieren</button>
        </div>

        <p class="muted" style="margin-bottom:0; font-size:var(--fs-xs);">
            Der Link gilt
            <?= $neuerLink['hours'] >= 24
                ? intdiv($neuerLink['hours'], 24) . ' Tage'
                : $neuerLink['hours'] . ' Stunden' ?>
            und nur einmal. Er wird hier nur dieses eine Mal angezeigt – wer ihn hat,
            kann damit <?= $einladung ? 'den Zugang einrichten' : 'das Passwort neu setzen' ?>.
            Also nur an <?= e($neuerLink['label']) ?> selbst schicken.
        </p>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Wer in die Schaltzentrale darf</h2>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>E-Mail-Adresse</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins as $admin): ?>
                <?php
                $ichSelbst = (int) $admin['id'] === $me['id'];
                $wartet    = Admin::isPending($admin);
                ?>
                <tr>
                    <td data-label="Name"><span>
                        <strong><?= e(Admin::label($admin)) ?></strong>
                        <?php if ($ichSelbst): ?><span class="muted">(du)</span><?php endif; ?>
                        <?php if ($admin['invited_by_name'] !== null || $admin['invited_by_email'] !== null): ?>
                            <br><span class="muted" style="font-size:var(--fs-xs);">
                                eingeladen von <?= e($admin['invited_by_name'] !== '' ? $admin['invited_by_name'] : $admin['invited_by_email']) ?>
                            </span>
                        <?php endif; ?>
                    </span></td>
                    <td data-label="E-Mail"><?= e($admin['email']) ?></td>
                    <td data-label="Status">
                        <?php if ($wartet): ?>
                            <span class="pill pill-neutral">Einladung offen</span>
                        <?php elseif ($admin['last_login_at'] !== null): ?>
                            <span class="muted" style="font-size:var(--fs-xs);">
                                zuletzt angemeldet <?= e(time_ago(dt($admin['last_login_at']))) ?>
                            </span>
                        <?php else: ?>
                            <span class="pill pill-success">aktiv</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="">
                        <?php if ($ichSelbst): ?>
                            <a class="btn btn-ghost btn-sm" href="<?= url('/admin/passwort') ?>">Mein Zugang</a>
                        <?php else: ?>
                            <form class="inline-form" method="post"
                                  action="<?= url('/admin/zugaenge/' . $admin['id'] . '/link') ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-ghost btn-sm" type="submit">
                                    <?= $wartet ? 'Einladung neu schicken' : 'Passwort zurücksetzen' ?>
                                </button>
                            </form>
                            <form class="inline-form" method="post"
                                  action="<?= url('/admin/zugaenge/' . $admin['id'] . '/loeschen') ?>"
                                  data-confirm="<?= e(Admin::label($admin)) ?> wirklich den Zugang entziehen?">
                                <?= csrf_field() ?>
                                <button class="btn btn-ghost btn-sm" type="submit">Entfernen</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="admin-cols">
    <div class="admin-card">
        <div class="admin-card-head">
            <h2>Jemanden einladen</h2>
        </div>

        <form class="form" method="post" action="<?= url('/admin/zugaenge') ?>">
            <?= csrf_field() ?>

            <label>
                Name
                <input type="text" name="name" required maxlength="80" autocomplete="off">
            </label>

            <label>
                E-Mail-Adresse
                <input type="email" name="email" required autocomplete="off">
                <span class="form-hint">Damit meldet sich die Person später an.</span>
            </label>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Einladen</button>
            </div>
        </form>
    </div>

    <div class="admin-card">
        <div class="admin-card-head">
            <h3>So funktioniert es</h3>
        </div>
        <ul class="check-list">
            <li>Die eingeladene Person bekommt einen Link und vergibt darüber ihr
                Passwort selbst. Ein Passwort verschickst du nie.</li>
            <li>Der Link wird dir nach dem Einladen einmal angezeigt. So kannst du ihn
                auch per WhatsApp weitergeben, falls die Mail nicht ankommt.</li>
            <li>Wer eingeladen ist, kann alles, was du auch kannst – auch selbst
                wieder jemanden einladen oder entfernen.</li>
            <li>Hat jemand das Passwort vergessen, erzeugst du hier einen neuen Link.
                Das alte Passwort gilt dann nicht mehr, sobald der Link benutzt wird.</li>
        </ul>
    </div>
</div>
