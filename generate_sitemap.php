<?php
if (!defined('HyperFlow')) {
    define('HyperFlow', true);
    require_once __DIR__ . '/core/config.php';
    require_once __DIR__ . '/core/database.php';
}

header('Content-Type: application/xml; charset=utf-8');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'demo.hyper-flow.ru';
$baseUrl = $scheme . '://' . $host;

$urls = [
    [
        'loc' => $baseUrl . '/',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'weekly',
        'priority' => '1.0'
    ],
    [
        'loc' => $baseUrl . '/news',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'daily',
        'priority' => '0.8'
    ]
];

try {
    if (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->query("SELECT id, date FROM db_news ORDER BY date DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lastmod = !empty($row['date']) ? date('Y-m-d', (int)$row['date']) : date('Y-m-d');
            $urls[] = [
                'loc' => $baseUrl . '/news/' . (int)$row['id'],
                'lastmod' => $lastmod,
                'changefreq' => 'monthly',
                'priority' => '0.7'
            ];
        }
    }
} catch (Throwable $e) {
    // Продолжаем с базовыми URL при ошибке БД
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
    echo '    <changefreq>' . htmlspecialchars($u['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
    echo '    <priority>' . htmlspecialchars($u['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
exit;
