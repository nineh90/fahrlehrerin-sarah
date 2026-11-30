<?php
declare(strict_types=1);

/**
 * Front Controller – Einstiegspunkt für alle Requests.
 *
 * Neue Seite hinzufügen: hier eine Route registrieren, Controller-Methode
 * ergänzen, View unter app/Views/ anlegen. Mehr braucht es nicht.
 */

require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/helpers.php';

// Einfacher Autoloader für app/ (Klassen, auch in Unterordnern Controllers/, Models/).
spl_autoload_register(static function (string $class): void {
    foreach (['', 'Controllers/', 'Controllers/Admin/', 'Models/'] as $dir) {
        $file = APP_ROOT . '/app/' . $dir . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

ensure_session();

$router = new Router();

// ---------------------------------------------------------------------------
// Öffentliche Seiten
// ---------------------------------------------------------------------------
$router->get('/',                    [HomeController::class, 'index']);
$router->get('/ueber-mich',          [PageController::class, 'about']);
$router->get('/fahren-mit-handicap', [PageController::class, 'handicap']);
/* SAR-65. Steht im Menü zusammen mit /fahren-mit-handicap unter
   „Schwerpunkte", ist aber eine eigenständige Seite und kein Unterpfad:
   /neurodivergenz und nicht /fahren-mit-handicap/neurodivergenz. Der Grund
   ist derselbe wie bei der Benennung der Gruppe (partials/nav.php) – eine
   Adresse, die Neurodivergenz unter „Handicap" einsortiert, sagt etwas aus,
   das Sarahs Text auf der Seite ausdrücklich offenlässt. */
$router->get('/neurodivergenz',      [PageController::class, 'neurodivergenz']);
/* SAR-95: /kontakt nimmt seit dem 27.08.2026 auch ein POST entgegen – das
   Kontaktformular. Die GET-Fassung ist deshalb mit umgezogen: Nach einem
   Eingabefehler rendert derselbe Controller die Seite noch einmal mit dem,
   was schon getippt war. */
$router->get('/kontakt',             [ContactController::class, 'index']);
$router->post('/kontakt',            [ContactController::class, 'store']);
/* Die Wegbegleiter – eine Route für alle. Der Slug wird in app/Partners.php
   nachgeschlagen, unbekannte enden mit 404. Eine Übersichtsseite unter
   /wegbegleiter gibt es bewusst nicht: Die Übersicht ist der Abschnitt unten
   auf der Startseite. */
$router->get('/wegbegleiter/{slug}', [PartnerController::class, 'show']);
/* SAR-129: Vorschaubilder der Videos auf der Startseite. Sie liegen in
   storage/ und nicht in public/ – siehe VideoController. */
$router->get('/video-vorschau/{id}', [VideoController::class, 'thumb']);
$router->get('/impressum',           [PageController::class, 'impressum']);
$router->get('/datenschutz',         [PageController::class, 'datenschutz']);
$router->get('/robots.txt',          [RobotsController::class, 'index']);
/* Die Sitemap hängt am selben Schalter wie robots.txt (ALLOW_INDEXING)
   und antwortet bis zum Livegang mit 404 – siehe SitemapController. */
$router->get('/sitemap.xml',         [SitemapController::class, 'index']);

// ---------------------------------------------------------------------------
// Admin-Bereich (Sarah)
// ---------------------------------------------------------------------------
$router->get('/admin/login',   [AdminAuthController::class, 'showLogin']);
$router->post('/admin/login',  [AdminAuthController::class, 'login']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);

$router->get('/admin', [AdminDashboardController::class, 'index']);

/* Ohne Anmeldung erreichbar: Passwort über einen Link setzen (Einladung oder
   Zurücksetzen) und einen solchen Link anfordern. */
$router->get('/admin/zugang/{token}',      [AdminAccessController::class, 'show']);
$router->post('/admin/zugang/{token}',     [AdminAccessController::class, 'store']);
$router->get('/admin/passwort-vergessen',  [AdminAccessController::class, 'forgot']);
$router->post('/admin/passwort-vergessen', [AdminAccessController::class, 'sendReset']);

$router->get('/admin/passwort',  [AdminAccountController::class, 'edit']);
$router->post('/admin/passwort', [AdminAccountController::class, 'update']);
$router->post('/admin/profil',   [AdminAccountController::class, 'updateProfile']);

$router->get('/admin/zugaenge',                    [AdminUserController::class, 'index']);
$router->post('/admin/zugaenge',                   [AdminUserController::class, 'invite']);
$router->post('/admin/zugaenge/{id}/link',         [AdminUserController::class, 'newLink']);
$router->post('/admin/zugaenge/{id}/loeschen',     [AdminUserController::class, 'destroy']);

/* Texte der Website (30.11.2026). vorschau-beenden steht VOR {slug}, sonst
   hielte der Router es für den Namen einer Seite. */
$router->get('/admin/texte',                    [AdminTextController::class, 'index']);
$router->post('/admin/texte/vorschau-beenden',  [AdminTextController::class, 'endPreview']);
$router->get('/admin/texte/{slug}',             [AdminTextController::class, 'edit']);
$router->post('/admin/texte/{slug}/vorschau',   [AdminTextController::class, 'preview']);
$router->post('/admin/texte/{slug}/freigeben',  [AdminTextController::class, 'publish']);
$router->post('/admin/texte/{slug}/verwerfen',  [AdminTextController::class, 'discard']);

$router->get('/admin/videos',                   [AdminVideoController::class, 'index']);
$router->post('/admin/videos',                  [AdminVideoController::class, 'store']);
$router->post('/admin/videos/{id}',             [AdminVideoController::class, 'update']);
$router->post('/admin/videos/{id}/sichtbar',    [AdminVideoController::class, 'toggle']);
$router->post('/admin/videos/{id}/loeschen',    [AdminVideoController::class, 'destroy']);

try {
    $router->dispatch();
} catch (Throwable $e) {
    if (config('app_debug')) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Fehler: ' . $e->getMessage() . "\n\n" . $e->getTraceAsString();
    } else {
        error_log($e->getMessage());
        http_response_code(500);
        render('errors/500', ['title' => 'Serverfehler', 'noindex' => true]);
    }
}
