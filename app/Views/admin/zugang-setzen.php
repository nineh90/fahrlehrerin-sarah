<?php /** @var ?array $admin @var string $token */ ?>
<div class="card">
    <div class="login-head">
        <span class="brand">
            <img class="login-logo" src="<?= asset('img/logo-sarah-klein.webp') ?>"
                 alt="Fahrlehrerin Sarah" width="255" height="300">
            <span class="brand-sub">Schaltzentrale</span>
        </span>
    </div>

    <?php if ($admin === null): ?>
        <h1>Dieser Link gilt nicht mehr</h1>
        <p class="muted">
            Entweder ist er abgelaufen, schon benutzt worden, oder es wurde
            inzwischen ein neuerer erzeugt – dann gilt nur der.
        </p>
        <p class="muted">
            Hast du schon ein Passwort, kannst du dir über „Passwort vergessen"
            selbst einen neuen Link schicken. Wartest du noch auf deinen ersten
            Zugang, frag die Person, die dich eingeladen hat, nach einem neuen Link.
        </p>
        <div class="form-actions">
            <a class="btn btn-primary btn-block" href="<?= url('/admin/passwort-vergessen') ?>">Passwort vergessen</a>
        </div>
        <a class="login-back" href="<?= url('/admin/login') ?>">&larr; Zur Anmeldung</a>
    <?php else: ?>
        <?php $einladung = $admin['token_purpose'] === 'einladung'; ?>
        <h1><?= $einladung ? 'Willkommen, ' . e(Admin::label($admin)) . '!' : 'Neues Passwort' ?></h1>
        <p class="muted">
            <?= $einladung
                ? 'Vergib jetzt dein Passwort. Danach meldest du dich mit deiner E-Mail-Adresse und diesem Passwort an.'
                : 'Vergib ein neues Passwort für deinen Zugang.' ?>
        </p>

        <form class="form" method="post" action="<?= url('/admin/zugang/' . $token) ?>">
            <?= csrf_field() ?>

            <?php /* Für Passwortmanager: Ohne ein Feld mit dem Benutzernamen
                     speichern sie das neue Passwort ohne zugehörige Adresse. */ ?>
            <input type="email" name="username" value="<?= e($admin['email']) ?>"
                   autocomplete="username" readonly hidden>

            <label>
                E-Mail-Adresse
                <input type="email" value="<?= e($admin['email']) ?>" disabled>
            </label>

            <label>
                Passwort
                <input type="password" name="new" required autocomplete="new-password"
                       minlength="<?= Admin::MIN_PASSWORD_LENGTH ?>" autofocus>
                <span class="form-hint">
                    Mindestens <?= Admin::MIN_PASSWORD_LENGTH ?> Zeichen. Drei, vier
                    zufällige Wörter hintereinander sind gut zu merken und schwer zu erraten.
                </span>
            </label>

            <label>
                Passwort wiederholen
                <input type="password" name="repeat" required autocomplete="new-password"
                       minlength="<?= Admin::MIN_PASSWORD_LENGTH ?>">
            </label>

            <div class="form-actions">
                <button class="btn btn-primary btn-block" type="submit">
                    <?= $einladung ? 'Zugang einrichten' : 'Passwort speichern' ?>
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
