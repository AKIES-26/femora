<?php
/**
 * FEMORA - Shared Helper Functions (includes/helpers.php)
 *
 * Loaded on every page to start sessions safely, escape HTML output,
 * build clean URLs, and handle flash messages.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/lang.php';

if (isset($_GET['lang'])) {
    set_lang((string) $_GET['lang']);
}

/**
 * Build current page URL with an updated ?lang= parameter, keeping existing query params.
 */
function lang_url(string $lang): string
{
    $params = $_GET;
    $params['lang'] = $lang;
    $requestPath = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
    if ($requestPath === false || $requestPath === '') {
        $requestPath = $_SERVER['PHP_SELF'] ?? '/';
    }
    return $requestPath . '?' . http_build_query($params);
}

/**
 * Escape text before printing in HTML to prevent XSS (Cross-Site Scripting).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Build a URL path that works at root (Codespaces php -S) or in a subfolder (XAMPP /femora).
 */
function base_url(string $path = ''): string
{
    $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
    $appRoot = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/');

    $base = '';
    if ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) {
        $base = substr($appRoot, strlen($docRoot));
    }

    $cleanPath = ltrim($path, '/');
    return ($base !== '' ? $base : '') . '/' . $cleanPath;
}

/**
 * Format currency in Indian Rupees cleanly.
 */
function format_price($amount): string
{
    return '₹' . number_format((float) $amount, 2);
}

/**
 * Store a one-time alert message in the session (shown on the next page load).
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Read and clear the one-time alert message from the session.
 */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}
