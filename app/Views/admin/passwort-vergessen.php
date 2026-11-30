<div class="card">
    <div class="login-head">
        <span class="brand">
            <img class="login-logo" src="<?= asset('img/logo-sarah-klein.webp') ?>"
                 alt="Fahrlehrerin Sarah" width="255" height="300">
            <span class="brand-sub">Schaltzentrale</span>
        </span>
    </div>

    <h1>Passwort vergessen</h1>
    <p class="muted">
        Gib die E-Mail-Adresse ein, mit der du dich anmeldest. Du bekommst einen
        Link, über den du ein neues Passwort vergibst.
    </p>

    <form class="form" method="post" action="<?= url('/admin/passwort-vergessen') ?>">
        <?= csrf_field() ?>

        <label>
            E-Mail-Adresse
            <input type="email" name="email" required autocomplete="username" autofocus>
        </label>

        <div class="form-actions">
            <button class="btn btn-primary btn-block" type="submit">Link schicken</button>
        </div>
    </form>

    <a class="login-back" href="<?= url('/admin/login') ?>">&larr; Zurück zur Anmeldung</a>
</div>
