<?php

declare(strict_types=1);

define('ROOT_PATH', __DIR__);
require ROOT_PATH . '/includes/bootstrap.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = ROOT_PATH . '/app/' . $relative . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

use App\Repositories\ContentRepository;
use App\Services\ContactMailer;

$routes = config('routes', []);
$requestPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/');
$basePath = trim((string) config('base_url', ''), '/');

$requestPath = normalize_request_slug($requestPath, $basePath);

$pageFromQuery = isset($_GET['page']) && is_string($_GET['page'])
    ? normalize_request_slug($_GET['page'], $basePath)
    : null;

$pageSlug = $pageFromQuery ?? $requestPath;
$pageKey = resolve_page_key($pageSlug !== '' ? $pageSlug : null, $routes);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pageKey === 'contact') {
    $token = $_POST['_token'] ?? null;

    if (!verify_csrf(is_string($token) ? $token : null)) {
        redirect('kontak?error=csrf');
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $topic = trim((string) ($_POST['topic'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    $errors = [];

    if ($name === '' || mb_strlen($name) > 120) {
        $errors[] = 'name';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'email';
    }

    if ($topic === '' || mb_strlen($topic) > 200) {
        $errors[] = 'topic';
    }

    if ($message === '' || mb_strlen($message) > 5000) {
        $errors[] = 'message';
    }

    if ($errors !== []) {
        $_SESSION['contact_form'] = compact('name', 'email', 'topic', 'message');
        redirect('kontak?error=validation');
    }

    $mailer = new ContactMailer();
    $sent = $mailer->send([
        'name' => $name,
        'email' => $email,
        'topic' => $topic,
        'message' => $message,
    ]);

    unset($_SESSION['contact_form']);

    if ($sent) {
        redirect('kontak?sent=1');
    }

    $_SESSION['contact_form'] = compact('name', 'email', 'topic', 'message');
    redirect('kontak?error=send');
}

$meta = $pageKey === '404'
    ? ['title' => '404 | ' . config('name'), 'description' => 'Page not found']
    : page_meta($pageKey);

$lang = current_lang();
$contentRepo = new ContentRepository();

$viewData = [
    'page' => $pageKey,
    'meta' => $meta,
    'lang' => $lang,
    'contentRepo' => $contentRepo,
];

extract($viewData, EXTR_SKIP);

require ROOT_PATH . '/views/layout/main.php';
