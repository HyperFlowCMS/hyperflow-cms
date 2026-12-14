<?php
date_default_timezone_set('Europe/Chisinau');
define('GenTime', microtime(true));
define('BASE_DIR', $_SERVER['DOCUMENT_ROOT']);
define('HyperFlow', true);

if (!file_exists(BASE_DIR . '/core/config.php')) {
    if (file_exists(BASE_DIR . '/install.php')) {
        header('Location: /install.php');
        exit;
    }
    http_response_code(503);
    exit('Файл конфигурации core/config.php не найден, а установщик install.php отсутствует.');
}

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');
session_start();
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

spl_autoload_register(function ($class) {
    $file = BASE_DIR . '/core/' . $class . '.php';
    if (file_exists($file)) {
        require $file;
    } else {
        error_log("Cannot find class file: $file for $class");
    }
});

$config = new config();
$adm = $config->adm_dir;
require BASE_DIR . '/routes.php';
$db = new database($config->db_host, $config->db_user, $config->db_pass, $config->db_name, $config->charset);
$pdo = $db->getPdo();
$func = new func();
$pg = new router();
$routed_file = $pg->classname;

// Динамическая генерация sitemap.xml
if ($routed_file === '../generate_sitemap.php') {
    require BASE_DIR . '/generate_sitemap.php';
    exit;
}

// Для favicon.ico
if ($_SERVER['REQUEST_URI'] === '/favicon.ico') {
    http_response_code(404);
    exit;
}

// Обработка обычных страниц
$opt = [
    'title' => $pg->title ?: 'HyperFlow CMS',
    'full_title' => '',
    'description' => 'Демонстрационный сайт на лёгкой модульной PHP-системе HyperFlow CMS.',
    'keywords' => 'HyperFlow CMS, PHP 8.5, модульная CMS',
    'robots' => 'index, follow',
    'og_type' => 'website',
    'canonical' => '',
    'breadcrumbs' => [],
    'json_ld' => [],
];

ob_start();

$uid = $_SESSION['uid'] ?? 0;
$login = $_SESSION['login'] ?? 'Guest';

if (!empty($pg->segment) && $pg->segment[0] === $adm) {
    if (isset($_SESSION['admin'])) {
        require "pages/admin/inc/head.php";
        require "pages/admin/inc/menu.php";
        require "pages/admin/$routed_file";
        require "pages/admin/inc/foot.php";
    } else {
        require "pages/admin/inc/head.php";
        require "pages/admin/login.php";
    }
} else {
    $file_path = $routed_file === '../inc/404.php' ? BASE_DIR . '/inc/404.php' : BASE_DIR . '/pages/' . $routed_file;
    if (file_exists($file_path)) {
        require 'inc/header.php';
        require $file_path;
        require 'inc/footer.php';
    } else {
        error_log("Page file not found: $file_path");
        http_response_code(404);
        require BASE_DIR . '/inc/404.php';
    }
}

$content = ob_get_contents();
ob_end_clean();

$gen_page = round(microtime(true) - GenTime, 5);

if (empty($pg->segment) || $pg->segment[0] !== $adm) {
    $rawTitle = trim((string)($opt['title'] ?? 'HyperFlow CMS'));
    $rawDescription = trim((string)($opt['description'] ?? ''));
    $rawKeywords = trim((string)($opt['keywords'] ?? ''));
    $rawOgType = trim((string)($opt['og_type'] ?? 'website')) ?: 'website';
    $rawRobots = http_response_code() === 404
        ? 'noindex, nofollow'
        : (trim((string)($opt['robots'] ?? 'index, follow')) ?: 'index, follow');

    if (!empty($opt['full_title'])) {
        $pageTitle = trim((string)$opt['full_title']);
    } elseif (mb_stripos($rawTitle, 'HyperFlow', 0, 'UTF-8') !== false) {
        $pageTitle = $rawTitle;
    } else {
        $pageTitle = $rawTitle . ' — HyperFlow CMS';
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'demo.hyper-flow.ru';
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $reqPath = $reqPath === '/' ? '/' : '/' . trim(urldecode($reqPath), '/');
    $canonicalUrl = !empty($opt['canonical']) ? trim((string)$opt['canonical']) : ($scheme . '://' . $host . $reqPath);

    $jsonLdGraph = [
        [
            '@type' => 'WebPage',
            'url' => $canonicalUrl,
            'name' => $pageTitle,
            'description' => $rawDescription,
            'inLanguage' => 'ru-RU',
        ],
    ];

    if ($reqPath !== '/' && http_response_code() !== 404) {
        $breadcrumbsInput = (!empty($opt['breadcrumbs']) && is_array($opt['breadcrumbs']))
            ? $opt['breadcrumbs']
            : [
                ['name' => 'Главная', 'url' => $scheme . '://' . $host . '/'],
                ['name' => $rawTitle, 'url' => $canonicalUrl],
            ];
        $breadcrumbItems = [];
        foreach (array_values($breadcrumbsInput) as $idx => $crumb) {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => (string)($crumb['name'] ?? ''),
                'item' => (string)($crumb['url'] ?? $canonicalUrl),
            ];
        }
        $jsonLdGraph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];
    }

    if (!empty($opt['json_ld']) && is_array($opt['json_ld'])) {
        foreach ($opt['json_ld'] as $node) {
            if (is_array($node) && !empty($node)) {
                $jsonLdGraph[] = $node;
            }
        }
    }

    $jsonLdPayload = json_encode(
        ['@context' => 'https://schema.org', '@graph' => $jsonLdGraph],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
    );
    $jsonLdHtml = $jsonLdPayload !== false
        ? '<script type="application/ld+json">' . $jsonLdPayload . '</script>'
        : '';

    $content = str_replace('{!TITLE!}', htmlspecialchars($rawTitle, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!PAGE_TITLE!}', htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!DESCRIPTION!}', htmlspecialchars($rawDescription, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!KEYWORDS!}', htmlspecialchars($rawKeywords, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!ROBOTS!}', htmlspecialchars($rawRobots, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!OG_TYPE!}', htmlspecialchars($rawOgType, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!CURRENT_URL!}', htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'), $content);
    $content = str_replace('{!JSON_LD!}', $jsonLdHtml, $content);
}
$content = str_replace('{!GEN_PAGE!}', sprintf("%.5f", $gen_page), $content);

echo $content;
