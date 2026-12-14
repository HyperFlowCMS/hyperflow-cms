<?php
declare(strict_types=1);

session_start();

$configPath = __DIR__ . '/core/config.php';
$sqlPath = __DIR__ . '/_database/demo.sql';
$robotsPath = __DIR__ . '/robots.txt';

$alreadyInstalled = file_exists($configPath);
$errors = [];
$installedSuccess = false;
$installedAdmDir = 'admin';
$selfDeleted = false;

$form = [
    'db_host' => $_POST['db_host'] ?? 'localhost',
    'db_name' => $_POST['db_name'] ?? '',
    'db_user' => $_POST['db_user'] ?? '',
    'db_pass' => $_POST['db_pass'] ?? '',
    'adm_dir' => $_POST['adm_dir'] ?? 'admin',
    'adm_name' => $_POST['adm_name'] ?? 'admin',
    'adm_pass' => $_POST['adm_pass'] ?? '',
    'install_demo' => isset($_POST['install_demo']) || $_SERVER['REQUEST_METHOD'] !== 'POST',
    'overwrite_db' => isset($_POST['overwrite_db']),
];

/**
 * Разбивает SQL-дамп на отдельные запросы, пропуская комментарии.
 */
function parseSqlQueries(string $sql, bool $includeInserts): array
{
    $lines = preg_split('/\r\n|\r|\n/', $sql) ?: [];
    $clean = [];
    $inBlockComment = false;

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($inBlockComment) {
            if (str_contains($trimmed, '*/')) {
                $inBlockComment = false;
            }
            continue;
        }
        if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#')) {
            continue;
        }
        if (str_starts_with($trimmed, '/*') && !str_starts_with($trimmed, '/*!')) {
            if (!str_contains($trimmed, '*/')) {
                $inBlockComment = true;
            }
            continue;
        }
        $clean[] = $line;
    }

    $buffer = '';
    $queries = [];
    $inString = false;
    $stringChar = '';
    $text = implode("\n", $clean);
    $len = strlen($text);

    for ($i = 0; $i < $len; $i++) {
        $ch = $text[$i];
        $prev = $i > 0 ? $text[$i - 1] : '';

        if ($inString) {
            if ($ch === $stringChar && $prev !== '\\') {
                $inString = false;
            }
            $buffer .= $ch;
            continue;
        }

        if ($ch === '\'' || $ch === '"') {
            $inString = true;
            $stringChar = $ch;
            $buffer .= $ch;
            continue;
        }

        if ($ch === ';') {
            $q = trim($buffer);
            $buffer = '';
            if ($q !== '') {
                if (!$includeInserts && stripos($q, 'INSERT INTO') === 0) {
                    continue;
                }
                $queries[] = $q;
            }
            continue;
        }

        $buffer .= $ch;
    }

    $tail = trim($buffer);
    if ($tail !== '' && ($includeInserts || stripos($tail, 'INSERT INTO') !== 0)) {
        $queries[] = $tail;
    }

    return $queries;
}

if (!$alreadyInstalled && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = trim((string)$form['db_host']);
    $dbName = trim((string)$form['db_name']);
    $dbUser = trim((string)$form['db_user']);
    $dbPass = (string)$form['db_pass'];
    $admDir = trim((string)$form['adm_dir'], " \t\n\r\0\x0B/");
    $admName = trim((string)$form['adm_name']);
    $admPass = (string)$form['adm_pass'];
    $includeDemo = (bool)$form['install_demo'];
    $overwriteDb = (bool)$form['overwrite_db'];

    $reserved = ['news', 'core', 'inc', 'img', 'pages', '_database', 'sitemap.xml', 'robots.txt', 'install.php', 'favicon.ico'];

    if ($dbHost === '' || $dbName === '' || $dbUser === '') {
        $errors[] = 'Заполните хост, имя базы данных и пользователя БД.';
    }
    if (!preg_match('/^[a-zA-Z0-9_-]{3,32}$/', $admDir)) {
        $errors[] = 'URL админки должен содержать от 3 до 32 символов: латиница, цифры, дефис или подчёркивание.';
    } elseif (in_array(strtolower($admDir), $reserved, true)) {
        $errors[] = 'Этот URL зарезервирован системой. Выберите другое имя для админки.';
    }
    if (strlen($admName) < 2 || strlen($admName) > 50) {
        $errors[] = 'Логин администратора должен быть от 2 до 50 символов.';
    }
    if (strlen($admPass) < 4 || strlen($admPass) > 50) {
        $errors[] = 'Пароль администратора должен быть от 4 до 50 символов.';
    }
    if (!is_writable(__DIR__ . '/core')) {
        $errors[] = 'Папка core/ недоступна для записи. Выдайте права на запись (755/777) и повторите попытку.';
    }
    if (!file_exists($sqlPath)) {
        $errors[] = 'Не найден файл дампа базы данных: _database/demo.sql.';
    }

    if (empty($errors)) {
        try {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbName);
            $pdo = new PDO($dsn, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            $sqlContent = file_get_contents($sqlPath);
            if ($sqlContent === false) {
                throw new RuntimeException('Не удалось прочитать SQL-дамп.');
            }

            if ($overwriteDb) {
                $pdo->exec('DROP TABLE IF EXISTS `db_conf`, `db_gallery`, `db_news`, `db_orders`, `db_prices`');
            }

            $queries = parseSqlQueries($sqlContent, $includeDemo);
            foreach ($queries as $query) {
                $pdo->exec($query);
            }

            $passHash = password_hash($admPass, PASSWORD_DEFAULT);
            $configCode = "<?php\n"
                . "class config\n"
                . "{\n"
                . "  # База данных\n"
                . "  public string \$db_host = " . var_export($dbHost, true) . ";\n"
                . "  public string \$db_user = " . var_export($dbUser, true) . ";\n"
                . "  public string \$db_pass = " . var_export($dbPass, true) . ";\n"
                . "  public string \$db_name = " . var_export($dbName, true) . ";\n"
                . "  public string \$charset = 'utf8mb4';\n\n"
                . "  # Админка\n"
                . "  public string \$adm_dir = " . var_export($admDir, true) . ";\n"
                . "  public string \$adm_name = " . var_export($admName, true) . ";\n"
                . "  public string \$adm_pass = " . var_export($passHash, true) . ";\n"
                . "}\n";

            if (file_put_contents($configPath, $configCode) === false) {
                throw new RuntimeException('Не удалось записать файл core/config.php.');
            }

            // Обновляем robots.txt под текущий домен и выбранный URL админки
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            $scheme = $isHttps ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $robotsContent = "User-agent: *\n"
                . "Disallow: /{$admDir}/\n"
                . "Disallow: /{$admDir}\n"
                . "Disallow: /core/\n"
                . "Disallow: /inc/\n\n"
                . "Sitemap: {$scheme}://{$host}/sitemap.xml\n";
            @file_put_contents($robotsPath, $robotsContent);

            $installedSuccess = true;
            $installedAdmDir = $admDir;
            $selfDeleted = @unlink(__FILE__);
        } catch (Throwable $e) {
            $errors[] = 'Ошибка установки: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="ru" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Установка HyperFlow CMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fb; }
    .hf-brand-pink { color: #e91e63; }
    .hf-brand-purple { color: #6f42c1; }
    .btn-hf {
      background: linear-gradient(135deg, #e91e63, #6f42c1);
      color: #fff;
      border: 0;
    }
    .btn-hf:hover { opacity: .92; color: #fff; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
          <div class="text-center mb-4">
            <div class="fs-3 fw-bold mb-1">
              <i class="fa-solid fa-bolt hf-brand-pink me-1"></i>
              <span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span>
            </div>
            <div class="text-body-secondary">Мастер установки демо-сайта</div>
          </div>

          <?php if ($installedSuccess) : ?>
            <div class="alert alert-success rounded-3">
              <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-check me-1"></i> Установка успешно завершена!</div>
              <div class="small">Конфигурация сохранена, база данных развёрнута, <code>robots.txt</code> и <code>sitemap.xml</code> настроены.</div>
            </div>
            <?php if (!$selfDeleted) : ?>
              <div class="alert alert-warning rounded-3 small">
                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                Не удалось автоматически удалить <code>install.php</code>. Удалите его вручную с сервера.
              </div>
            <?php endif; ?>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-3">
              <a href="/" class="btn btn-outline-secondary rounded-pill px-4">Перейти на сайт</a>
              <a href="/<?= htmlspecialchars($installedAdmDir, ENT_QUOTES, 'UTF-8') ?>/" class="btn btn-hf rounded-pill px-4">Войти в админку</a>
            </div>
          <?php elseif ($alreadyInstalled) : ?>
            <div class="alert alert-info rounded-3 text-center">
              <div class="fw-semibold mb-1">Движок уже установлен</div>
              <div class="small">Файл <code>core/config.php</code> уже существует. Для повторной установки удалите его вручную.</div>
            </div>
            <div class="text-center mt-2">
              <a href="/" class="btn btn-hf rounded-pill px-4">Перейти на сайт</a>
            </div>
          <?php else : ?>
            <?php if (!empty($errors)) : ?>
              <div class="alert alert-danger rounded-3 small">
                <ul class="mb-0 ps-3">
                  <?php foreach ($errors as $err) : ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form method="post" action="">
              <h6 class="fw-semibold mb-3 text-body-secondary">1. Подключение к базе данных (MySQL)</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="db_host">Хост БД</label>
                  <input type="text" class="form-control rounded-3" id="db_host" name="db_host" value="<?= htmlspecialchars((string)$form['db_host'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="db_name">Имя базы данных</label>
                  <input type="text" class="form-control rounded-3" id="db_name" name="db_name" value="<?= htmlspecialchars((string)$form['db_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="db_user">Пользователь БД</label>
                  <input type="text" class="form-control rounded-3" id="db_user" name="db_user" value="<?= htmlspecialchars((string)$form['db_user'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="db_pass">Пароль БД</label>
                  <input type="password" class="form-control rounded-3" id="db_pass" name="db_pass" value="<?= htmlspecialchars((string)$form['db_pass'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
              </div>

              <h6 class="fw-semibold mb-3 text-body-secondary">2. Настройка панели управления</h6>
              <div class="row g-3 mb-3">
                <div class="col-12">
                  <label class="form-label small fw-semibold" for="adm_dir">URL-адрес админки</label>
                  <div class="input-group">
                    <span class="input-group-text rounded-start-3">/</span>
                    <input type="text" class="form-control rounded-end-3" id="adm_dir" name="adm_dir" value="<?= htmlspecialchars((string)$form['adm_dir'], ENT_QUOTES, 'UTF-8') ?>" pattern="[a-zA-Z0-9_-]{3,32}" required>
                  </div>
                  <div class="form-text">Латиница, цифры, <code>-</code> и <code>_</code> (от 3 до 32 символов). Например: <code>admin</code> или <code>my-panel</code>.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="adm_name">Логин администратора</label>
                  <input type="text" class="form-control rounded-3" id="adm_name" name="adm_name" value="<?= htmlspecialchars((string)$form['adm_name'], ENT_QUOTES, 'UTF-8') ?>" minlength="2" maxlength="50" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="adm_pass">Пароль администратора</label>
                  <input type="password" class="form-control rounded-3" id="adm_pass" name="adm_pass" minlength="4" maxlength="50" required>
                </div>
              </div>

              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="install_demo" name="install_demo" value="1" <?= $form['install_demo'] ? 'checked' : '' ?>>
                <label class="form-check-label small" for="install_demo">
                  Загрузить демонстрационный контент (новости, прайс-лист, галерея)
                </label>
              </div>
              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="overwrite_db" name="overwrite_db" value="1" <?= $form['overwrite_db'] ? 'checked' : '' ?>>
                <label class="form-check-label small text-danger" for="overwrite_db">
                  Перезаписать существующие таблицы (если в БД уже есть таблицы движка)
                </label>
              </div>

              <button type="submit" class="btn btn-hf w-100 rounded-pill py-2 fw-semibold">
                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Установить HyperFlow CMS
              </button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
