<?php
if (!defined('HyperFlow')) {
    echo ('Выявлена попытка взлома!');
    exit();
}

// Безопасный рендеринг HTML из визуального редактора + поддержка старых plain-text новостей
function renderDemoNewsHtml(string $text): string
{
    $allowed = '<p><br><b><strong><i><em><u><s><h2><h3><h4><ul><ol><li><a><blockquote><code><pre><img><hr><span><div>';
    if (preg_match('/<\s*(p|br|ul|ol|li|h[2-4]|strong|b|em|i|a|blockquote|div)\b/i', $text)) {
        $clean = strip_tags($text, $allowed);
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $clean);
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/iu', '$1="#"', $clean);
        return $clean;
    }
    return nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));
}

$news_id = isset($pg->params[0]) ? intval($pg->params[0]) : 0;

if ($news_id > 0) {
    // Полная новость (прямой вывод через PDO для быстрого SSR и SEO)
    try {
        $stmt = $pdo->prepare("SELECT * FROM db_news WHERE id = :id");
        $stmt->execute(['id' => $news_id]);
        $news = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$news) {
            http_response_code(404);
            require BASE_DIR . '/inc/404.php';
            return;
        }

        $opt['title'] = htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8');
        $excerpt = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$news['full_text'])));
        if (mb_strlen($excerpt, 'UTF-8') > 160) {
            $excerpt = mb_substr($excerpt, 0, 157, 'UTF-8') . '...';
        }
        $opt['description'] = $excerpt;
        $opt['og_type'] = 'article';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger rounded-4 text-center">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
        return;
    }
?>
    <section class="mb-4">
        <article class="hf-card overflow-hidden">
            <?php if (!empty($news['image'])) { ?>
                <img src="<?= htmlspecialchars($news['image']); ?>" class="w-100" alt="<?= htmlspecialchars($news['title']); ?>" style="max-height: 420px; object-fit: cover;">
            <?php } ?>
            <div class="p-4 p-md-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h3 fw-bold mb-0"><?= htmlspecialchars($news['title']); ?></h2>
                    <span class="badge text-bg-light border">
                        <i class="fa-regular fa-calendar me-1"></i><?= date("d.m.Y", (int)$news['date']); ?>
                    </span>
                </div>
                <div class="text-body-secondary lh-lg mb-4"><?= renderDemoNewsHtml((string)$news['full_text']); ?></div>
                <a href="/news" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Все новости
                </a>
            </div>
        </article>
    </section>
<?php
} else {
    // Список всех новостей
    $opt['title'] = 'Все новости';
    $opt['description'] = 'Новости и обновления демонстрационной сборки HyperFlow CMS.';
?>
    <section class="mb-4">
        <div class="row g-4">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM db_news ORDER BY date DESC");
                $news = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($news)) {
                    echo '<div class="col-12"><div class="alert alert-info rounded-4 text-center">Новостей пока нет.</div></div>';
                } else {
                    foreach ($news as $article) {
            ?>
                        <div class="col-md-4">
                            <article class="hf-card hf-card-hover overflow-hidden h-100 d-flex flex-column">
                                <a href="/news/<?= (int)$article['id']; ?>" class="d-block">
                                    <img src="<?= htmlspecialchars($article['image']); ?>" class="w-100" alt="<?= htmlspecialchars($article['title']); ?>" style="height: 200px; object-fit: cover;" loading="lazy">
                                </a>
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="small text-body-secondary mb-2">
                                        <i class="fa-regular fa-calendar me-1"></i><?= date("d.m.Y", (int)$article['date']); ?>
                                    </div>
                                    <h2 class="h6 fw-bold mb-3 flex-grow-1">
                                        <a href="/news/<?= (int)$article['id']; ?>" class="text-decoration-none text-reset">
                                            <?= htmlspecialchars($article['title']); ?>
                                        </a>
                                    </h2>
                                    <a href="/news/<?= (int)$article['id']; ?>" class="small fw-semibold text-decoration-none hf-brand-purple">
                                        Читать далее <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
            <?php
                    }
                }
            } catch (PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger rounded-4 text-center">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div></div>';
            }
            ?>
        </div>
    </section>
<?php
}
