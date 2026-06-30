<?php

declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    static $appConfig = null;
    static $extraConfigs = [];

    if ($appConfig === null) {
        $appConfig = require ROOT_PATH . '/config/app.php';
    }

    $keys = explode('.', $key);

    $value = $appConfig;
    $found = true;
    foreach ($keys as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            $found = false;
            break;
        }
        $value = $value[$segment];
    }

    if ($found) {
        return $value;
    }

    $topKey = $keys[0];

    if (!array_key_exists($topKey, $extraConfigs)) {
        $path = ROOT_PATH . '/config/' . $topKey . '.php';
        $extraConfigs[$topKey] = file_exists($path) ? require $path : false;
    }

    if ($extraConfigs[$topKey] === false) {
        return $default;
    }

    $value = $extraConfigs[$topKey];
    for ($i = 1, $len = count($keys); $i < $len; $i++) {
        if (!is_array($value) || !array_key_exists($keys[$i], $value)) {
            return $default;
        }
        $value = $value[$keys[$i]];
    }

    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function normalize_request_slug(?string $slug, string $basePath): string
{
    $slug = trim((string) $slug, '/');

    if ($slug === 'index.php') {
        return '';
    }

    if ($basePath !== '' && ($slug === $basePath || str_starts_with($slug, $basePath . '/'))) {
        $slug = ltrim(substr($slug, strlen($basePath)), '/');
    }

    return $slug;
}

function current_lang(): string
{
    $lang = $_COOKIE['ash-lang'] ?? config('default_lang', 'id');
    return in_array($lang, ['id', 'en'], true) ? $lang : 'id';
}

function set_lang_cookie(string $lang): void
{
    if (in_array($lang, ['id', 'en'], true)) {
        setcookie('ash-lang', $lang, time() + (86400 * 365), '/');
        $_COOKIE['ash-lang'] = $lang;
    }
}

function url(string $path = ''): string
{
    $base = rtrim((string) config('base_url', ''), '/');
    $path = ltrim($path, '/');

    if ($path === '' || $path === 'home') {
        return $base . '/';
    }

    return $base . '/' . $path;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function translations(): array
{
    static $data = null;
    if ($data === null) {
        $data = require ROOT_PATH . '/data/translations.php';
    }
    return $data;
}

function t(string $key, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();
    $all = translations();
    return $all[$lang][$key] ?? $all['id'][$key] ?? $key;
}

function load_data(string $file): array
{
    $path = ROOT_PATH . '/data/' . $file . '.php';
    if (!file_exists($path)) {
        return [];
    }
    return require $path;
}

function page_meta(string $page): array
{
    $lang = current_lang();
    $meta = [
        'home' => [
            'title' => t('meta.home.title', $lang),
            'description' => t('meta.home.desc', $lang),
        ],
        'about' => [
            'title' => t('meta.about.title', $lang),
            'description' => t('meta.about.desc', $lang),
        ],
        'services' => [
            'title' => t('meta.services.title', $lang),
            'description' => t('meta.services.desc', $lang),
        ],
        'competency' => [
            'title' => t('meta.competency.title', $lang),
            'description' => t('meta.competency.desc', $lang),
        ],
        'team' => [
            'title' => t('meta.team.title', $lang),
            'description' => t('meta.team.desc', $lang),
        ],
        'clients' => [
            'title' => t('meta.clients.title', $lang),
            'description' => t('meta.clients.desc', $lang),
        ],
        'contact' => [
            'title' => t('meta.contact.title', $lang),
            'description' => t('meta.contact.desc', $lang),
        ],
        'fees' => [
            'title' => t('meta.fees.title', $lang),
            'description' => t('meta.fees.desc', $lang),
        ],
    ];

    return $meta[$page] ?? $meta['home'];
}

function nav_items(): array
{
    return [
        ['slug' => 'home', 'label' => 'nav.home', 'path' => ''],
        ['slug' => 'about', 'label' => 'nav.about', 'path' => 'tentang'],
        ['slug' => 'services', 'label' => 'nav.services', 'path' => 'layanan'],
        ['slug' => 'competency', 'label' => 'nav.competency', 'path' => 'kompetensi'],
        ['slug' => 'team', 'label' => 'nav.team', 'path' => 'tim'],
        ['slug' => 'clients', 'label' => 'nav.clients', 'path' => 'klien'],
        ['slug' => 'contact', 'label' => 'nav.contact', 'path' => 'kontak'],
    ];
}

function is_active_page(string $slug, ?string $currentPage): bool
{
    return $slug === ($currentPage ?? '');
}

function resolve_page_key(?string $slug, array $routes): string
{
    $slug = trim((string) $slug, '/');

    if ($slug === '' || $slug === 'index.php') {
        return 'home';
    }

    if (isset($routes[$slug])) {
        return $routes[$slug];
    }

    $validPages = array_values(array_unique($routes));
    if (in_array($slug, $validPages, true)) {
        return $slug;
    }

    return '404';
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT_PATH . '/views/' . $view . '.php';
}

function view_content(string $page, array $data = []): void
{
    $path = ROOT_PATH . '/views/pages/' . $page . '.php';
    if (!file_exists($path)) {
        http_response_code(404);
        require ROOT_PATH . '/views/pages/404.php';
        return;
    }
    extract($data, EXTR_SKIP);
    require $path;
}
