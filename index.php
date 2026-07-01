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
    $whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $topic = trim((string) ($_POST['topic'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    $errors = [];

    if ($name === '' || mb_strlen($name) > 120) {
        $errors[] = 'name';
    }

    if ($whatsapp === '' || mb_strlen($whatsapp) > 30) {
        $errors[] = 'whatsapp';
    }

    if ($address === '' || mb_strlen($address) > 255) {
        $errors[] = 'address';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'email';
    }

    if ($topic === '' || mb_strlen($topic) > 200) {
        $errors[] = 'topic';
    }

    if ($message === '' || mb_strlen($message) > 5000) {
        $errors[] = 'message';
    }

    if ($errors !== []) {
        $_SESSION['contact_form'] = compact('name', 'whatsapp', 'address', 'email', 'topic', 'message');
        redirect('kontak?error=validation');
    }

    $lines = [
        'Halo ASH & Partners, saya ingin konsultasi hukum.',
        '',
        'Nama: ' . $name,
        'No. Hp/WhatsApp: ' . $whatsapp,
        'Alamat: ' . $address,
        'Topik: ' . $topic,
    ];

    if ($email !== '') {
        $lines[] = 'Email: ' . $email;
    }

    $lines[] = '';
    $lines[] = 'Pesan:';
    $lines[] = $message;

    $template = implode("\n", $lines);
    $whatsappLink = (string) config('contact.whatsapp_link', '');

    if ($whatsappLink === '') {
        $_SESSION['contact_form'] = compact('name', 'whatsapp', 'address', 'email', 'topic', 'message');
        redirect('kontak?error=send');
    }

    unset($_SESSION['contact_form']);

    $separator = str_contains($whatsappLink, '?') ? '&' : '?';
    header('Location: ' . $whatsappLink . $separator . 'text=' . rawurlencode($template));
    exit;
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
