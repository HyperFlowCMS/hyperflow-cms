<?php
if (!defined('HyperFlow')) {
    echo ('Выявлена попытка взлома!');
    exit();
}

// Безопасная очистка HTML из визуального редактора Summernote
function sanitizeAdminNewsHtml(string $html): string
{
    $allowed = '<p><br><b><strong><i><em><u><s><h2><h3><h4><ul><ol><li><a><blockquote><code><pre><img><hr><span><div>';
    $clean = strip_tags($html, $allowed);
    $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $clean);
    $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/iu', '$1="#"', $clean);
    return trim($clean);
}

// Подключение Summernote Lite 0.9.0 (ru-RU) с синхронизацией режима codeview при отправке формы
function renderNewsWysiwygScripts(): void
{
?>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        [data-bs-theme="dark"] .note-editor.note-frame {
            border-color: rgba(255, 255, 255, 0.14);
        }
        [data-bs-theme="dark"] .note-toolbar {
            background-color: #232833;
            border-bottom-color: rgba(255, 255, 255, 0.12);
        }
        [data-bs-theme="dark"] .note-editing-area .note-editable {
            background-color: #1b1f27;
            color: #f8f9fa;
        }
        [data-bs-theme="dark"] .note-btn {
            background-color: #2b313e;
            border-color: rgba(255, 255, 255, 0.14);
            color: #e9ecef;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/lang/summernote-ru-RU.min.js"></script>
    <script>
        jQuery(function($) {
            var $editor = $('#full_text');
            if (!$editor.length) return;

            $editor.summernote({
                lang: 'ru-RU',
                height: 320,
                placeholder: 'Введите текст новости...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'hr']],
                    ['view', ['codeview', 'fullscreen']]
                ]
            });

            // Если форма отправляется в режиме исходного кода (</>), синхронизируем textarea
            $editor.closest('form').on('submit', function() {
                if ($editor.summernote('codeview.isActivated')) {
                    $editor.summernote('codeview.deactivate');
                }
                $editor.val($editor.summernote('code'));
            });
        });
    </script>
<?php
}

// Определяем тип действия
$type = 'list';
if (!empty($pg->segment[2])) {
    switch ($pg->segment[2]) {
        case 'add':
            $type = 'add';
            break;
        case 'edit':
            $type = 'edit';
            break;
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0">Новости</h2>
        <div class="small text-body-secondary">Управление публикациями сайта</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm rounded-pill px-3" href="/<?= $adm; ?>/news">
            <i class="fa-solid fa-list me-1"></i> Список
        </a>
        <a class="btn btn-hf btn-sm rounded-pill px-3" href="/<?= $adm; ?>/news/add">
            <i class="fa-solid fa-plus me-1"></i> Добавить новость
        </a>
    </div>
</div>

<?php
try {
    // Удаление новости
    if (isset($_POST["delete"])) {
        $id = intval($_POST["delete"]);
        $stmt = $pdo->prepare("DELETE FROM db_news WHERE id = :id");
        $stmt->execute(['id' => $id]);

        // Пересчитываем ID
        $pdo->exec("SET @row_number = 0;");
        $pdo->exec("UPDATE db_news SET id = @row_number := @row_number + 1;");
        $maxIdStmt = $pdo->query("SELECT MAX(id) FROM db_news");
        $maxId = (int)$maxIdStmt->fetchColumn();
        $pdo->exec("ALTER TABLE db_news AUTO_INCREMENT = " . ($maxId + 1));

        header('Refresh:2');
        echo "<div class='alert alert-success rounded-4 text-center'>Новость успешно удалена!</div>";
    }

    // Добавление новости
    if ($type === 'add') {
        if (isset($_POST['add'])) {
            $title = trim((string)($_POST['title'] ?? ''));
            $full_text = sanitizeAdminNewsHtml((string)($_POST['full_text'] ?? ''));
            $image = trim((string)($_POST['image'] ?? ''));
            $date = time();

            $stmt = $pdo->prepare("INSERT INTO db_news (title, full_text, image, date) VALUES (:title, :full_text, :image, :date)");
            $stmt->execute([
                'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                'full_text' => $full_text,
                'image' => htmlspecialchars($image, ENT_QUOTES, 'UTF-8'),
                'date' => $date
            ]);

            header('Refresh:2');
            echo "<div class='alert alert-success rounded-4 text-center'>Новость «" . htmlspecialchars($title) . "» успешно добавлена!</div>";
        }
?>
        <div class="row mb-4">
            <div class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-header py-3">Добавление новости</div>
                    <form action="" method="post" class="card-body p-4">
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Заголовок</label>
                            <input type="text" name="title" id="title" placeholder="Название новости" class="form-control rounded-3" required />
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">Путь к изображению</label>
                            <input type="text" name="image" id="image" placeholder="Например: /img/news/versia1.jpg" class="form-control rounded-3" required />
                        </div>
                        <div class="mb-4">
                            <label for="full_text" class="form-label fw-semibold">Полный текст</label>
                            <textarea name="full_text" id="full_text" rows="10" class="form-control" required></textarea>
                        </div>
                        <button class="btn btn-hf rounded-pill px-4 fw-semibold" name="add" type="submit">
                            <i class="fa-solid fa-check me-1"></i> Добавить новость
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php
        renderNewsWysiwygScripts();
        return;
    } elseif ($type === 'edit') {
        $id = intval($pg->params[0] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM db_news WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() != 1) {
            echo '<div class="alert alert-danger rounded-4">Новость с таким ID не найдена.</div>';
            return;
        }

        $news = $stmt->fetch(PDO::FETCH_ASSOC);

        if (isset($_POST['edit'])) {
            $title = trim((string)($_POST['title'] ?? ''));
            $full_text = sanitizeAdminNewsHtml((string)($_POST['full_text'] ?? ''));
            $image = trim((string)($_POST['image'] ?? ''));

            $stmt = $pdo->prepare("UPDATE db_news SET title = :title, full_text = :full_text, image = :image WHERE id = :id");
            $stmt->execute([
                'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                'full_text' => $full_text,
                'image' => htmlspecialchars($image, ENT_QUOTES, 'UTF-8'),
                'id' => $id
            ]);

            $news['title'] = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $news['full_text'] = $full_text;
            $news['image'] = htmlspecialchars($image, ENT_QUOTES, 'UTF-8');

            echo '<div class="alert alert-success rounded-4">Новость успешно сохранена!</div>';
        }
        ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <form action="" method="post">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header py-3">Редактирование новости № <?= (int)$news['id']; ?></div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">Заголовок</label>
                                <input type="text" name="title" id="title" class="form-control rounded-3" placeholder="Название новости" value="<?= htmlspecialchars($news['title']); ?>" required />
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label fw-semibold">Путь к изображению</label>
                                <input type="text" name="image" id="image" class="form-control rounded-3" placeholder="Например: /img/news/versia1.jpg" value="<?= htmlspecialchars($news['image']); ?>" required />
                            </div>
                            <div class="mb-3">
                                <label for="full_text" class="form-label fw-semibold">Полный текст</label>
                                <textarea name="full_text" id="full_text" rows="10" class="form-control" required><?= htmlspecialchars($news['full_text']); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-hf rounded-pill px-4 fw-semibold" name="edit" value="1">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Сохранить
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header py-3">Превью изображения</div>
                    <div class="card-body text-center p-3">
                        <img src="<?= htmlspecialchars($news['image']); ?>" class="img-fluid rounded-3" alt="<?= htmlspecialchars($news['title']); ?>" style="max-height: 260px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
        <?php
        renderNewsWysiwygScripts();
        return;
    }

    // Список новостей
    $stmt = $pdo->query("SELECT * FROM db_news ORDER BY date DESC LIMIT 50");
    $news = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($news)) {
        echo '<div class="alert alert-info rounded-4 text-center">Новостей пока нет.</div>';
    } else {
        ?>
        <div class="card shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th class="text-start">Заголовок</th>
                            <th>Изображение</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($news as $item) { ?>
                            <tr>
                                <td><?= (int)$item['id']; ?></td>
                                <td class="text-start fw-semibold"><?= htmlspecialchars($item['title']); ?></td>
                                <td><img src="<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['title']); ?>" class="rounded-2" style="height: 44px; width: 72px; object-fit: cover;"></td>
                                <td class="text-body-secondary small"><?= date("d.m.Y", (int)$item['date']); ?></td>
                                <td>
                                    <div class="d-inline-flex gap-2">
                                        <a title="Редактировать" class="btn btn-outline-primary btn-sm rounded-3" href="/<?= $adm; ?>/news/edit/<?= (int)$item['id']; ?>">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="" method="post" onsubmit="return confirm('Удалить эту новость?');">
                                            <input type="hidden" name="delete" value="<?= (int)$item['id']; ?>" />
                                            <button title="Удалить" class="btn btn-outline-danger btn-sm rounded-3" type="submit">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
<?php
    }
} catch (PDOException $e) {
    echo '<div class="alert alert-danger rounded-4 text-center">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
