<?php

declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

require ROOT_PATH . '/includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'], true)) {
    set_lang_cookie($_GET['lang']);
    $redirect = $_SERVER['REQUEST_URI'] ?? url('');
    $redirect = preg_replace('/([?&])lang=[^&]*&?/', '$1', $redirect);
    $redirect = rtrim($redirect, '?&');
    header('Location: ' . $redirect);
    exit;
}
