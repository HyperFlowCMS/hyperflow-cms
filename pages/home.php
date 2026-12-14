<?php
defined('HyperFlow') or die('Выявлена попытка взлома!');
global $pg, $pdo, $func;

// Метаданные главной страницы
$opt = [
    'title' => 'Лёгкий и быстрый PHP-движок (PHP 8.5)',
    'keywords' => 'CMS на PHP, движок для сайта, самописная CMS, HyperFlow CMS, PHP 8.5',
    'description' => 'Демо-стенд HyperFlow CMS — современный лёгкий PHP-движок с поддержкой PHP 8.5, PDO, SEO-оптимизацией и Bootstrap 5.3.'
];

// Обработка формы заказа из прайс-листа
$orderMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_submit'])) {
    try {
        $package_id = intval($_POST['package_id'] ?? 0);
        $package_title = trim((string)($_POST['package_title'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));

        $validatedEmail = $func->fMail($email);

        if ($validatedEmail === false) {
            $orderMessage = '<div class="alert alert-danger rounded-4 text-center mb-4">Некорректный email. Проверьте адрес и попробуйте снова.</div>';
        } elseif ($name === '') {
            $orderMessage = '<div class="alert alert-danger rounded-4 text-center mb-4">Поле «Ваше имя» обязательно для заполнения.</div>';
        } else {
            $stmt = $pdo->prepare("INSERT INTO db_orders (package_id, package_title, name, email, order_date) VALUES (:package_id, :package_title, :name, :email, :order_date)");
            $stmt->execute([
                'package_id' => $package_id,
                'package_title' => htmlspecialchars($package_title, ENT_QUOTES, 'UTF-8'),
                'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
                'email' => $validatedEmail,
                'order_date' => time()
            ]);
            $orderMessage = '<div class="alert alert-success rounded-4 text-center mb-4">Заявка успешно отправлена и сохранена в админ-панели!</div>';
            header('Refresh:3');
        }
    } catch (PDOException $e) {
        error_log('Order Error: ' . $e->getMessage());
        $orderMessage = '<div class="alert alert-danger rounded-4 text-center mb-4">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Загрузка данных из БД напрямую через PDO
$prices = [];
$newsList = [];
$gallery = [];

try {
    $prices = $pdo->query("SELECT * FROM db_prices ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $newsList = $pdo->query("SELECT * FROM db_news ORDER BY date DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    $gallery = $pdo->query("SELECT * FROM db_gallery ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Home DB Error: ' . $e->getMessage());
}

// Карточки возможностей движка
$features = [
    [
        'icon' => 'fa-solid fa-shield-halved',
        'title' => 'Безопасность из коробки',
        'items' => [
            'Подготовленные запросы PDO для защиты от SQL-инъекций',
            'Фильтрация входящих данных и защита от XSS',
            'Закрытая админ-панель с авторизацией по сессиям'
        ]
    ],
    [
        'icon' => 'fa-solid fa-bolt',
        'title' => 'Высокая скорость работы',
        'items' => [
            'Полная совместимость с PHP 8.5 без тяжёлых фреймворков',
            'Минимальное потребление памяти на обычном хостинге',
            'Gzip-сжатие, кэширование статики и ленивая загрузка'
        ]
    ],
    [
        'icon' => 'fa-solid fa-cubes',
        'title' => 'Простая и понятная архитектура',
        'items' => [
            'Чёткое разделение: core/, inc/, pages/ и единый routes.php',
            'Современный адаптивный интерфейс на Bootstrap 5.3',
            'Легко дорабатывать и добавлять собственные модули'
        ]
    ],
    [
        'icon' => 'fa-solid fa-magnifying-glass-chart',
        'title' => 'Готовность к SEO и росту',
        'items' => [
            'ЧПУ-маршрутизация, canonical, Open Graph и JSON-LD',
            'Динамическая генерация sitemap.xml и чистый robots.txt',
            'Серверный рендеринг страниц — 100% видимость для поисковиков'
        ]
    ]
];
?>

<?php if ($orderMessage !== '') {
    echo $orderMessage;
} ?>

<!-- Блок "О движке" -->
<section class="mb-5" id="about">
    <div class="hf-card p-4 p-md-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="hf-badge mb-3">
                    <i class="fa-solid fa-circle-info"></i> О демо-сборке
                </span>
                <h2 class="h3 fw-bold mb-3">О движке HyperFlow CMS</h2>
                <p class="text-body-secondary mb-3">
                    Стартовая демонстрационная сборка самописного PHP-движка для быстрых и лёгких веб-проектов.
                </p>
                <p class="mb-0">
                    На этом демо-сайте показаны базовые возможности ядра: управление прайс-листом с приёмом заявок в базу данных, лента новостей, галерея с модальным просмотром и удобная админ-панель.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="p-4 rounded-4 border bg-body-tertiary">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="hf-icon-box hf-icon-box-purple">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <h3 class="h6 fw-bold mb-0">Доступ в демо-админку</h3>
                            <small class="text-body-secondary">Попробуйте управление контентом</small>
                        </div>
                    </div>
                    <p class="small text-body-secondary mb-3">
                        Войдите в панель администратора, чтобы протестировать редактирование новостей, тарифов, галереи и просмотр заявок:
                    </p>
                    <?php
                    $demoPassDisplay = password_get_info($config->adm_pass)['algo'] === null
                        ? $config->adm_pass
                        : 'задан при установке';
                    ?>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge text-bg-light border px-3 py-2 fw-normal">
                            Логин: <strong class="user-select-all"><?= htmlspecialchars($config->adm_name, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </span>
                        <span class="badge text-bg-light border px-3 py-2 fw-normal">
                            Пароль: <strong class="user-select-all"><?= htmlspecialchars($demoPassDisplay, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </span>
                    </div>
                    <a href="/<?= htmlspecialchars($adm, ENT_QUOTES, 'UTF-8'); ?>/" class="btn btn-hf w-100 rounded-pill fw-semibold">
                        Войти в админ-панель <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Блок "Ключевые возможности" -->
<section class="mb-5" id="features">
    <div class="text-center mb-4">
        <h2 class="h3 fw-bold mb-2">Ключевые возможности</h2>
        <p class="text-body-secondary mb-0">Всё необходимое для быстрого старта сайта на обычном хостинге</p>
    </div>
    <div class="row g-4">
        <?php foreach ($features as $idx => $feature) {
            $boxClass = ($idx % 2 === 1) ? 'hf-icon-box hf-icon-box-purple' : 'hf-icon-box';
        ?>
            <div class="col-md-6">
                <div class="hf-card hf-card-hover p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="<?php echo $boxClass; ?>">
                            <i class="<?php echo $feature['icon']; ?>"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-0"><?php echo htmlspecialchars($feature['title']); ?></h3>
                    </div>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2 text-body-secondary">
                        <?php foreach ($feature['items'] as $item) { ?>
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-check text-success mt-1 small"></i>
                                <span><?php echo htmlspecialchars($item); ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<!-- Блок "Прайс-лист" -->
<section class="mb-5" id="price">
    <div class="text-center mb-4">
        <h2 class="h3 fw-bold mb-2">Пример прайс-листа и формы заказа</h2>
        <p class="text-body-secondary mb-0">Демонстрация приёма заявок с сохранением в базу данных и просмотром в админке</p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php if (empty($prices)) { ?>
            <div class="col-12">
                <div class="alert alert-info rounded-4 text-center">Тарифы пока не добавлены.</div>
            </div>
        <?php } else {
            foreach ($prices as $consultation) { ?>
                <div class="col-md-6 col-lg-4">
                    <div class="hf-card hf-card-hover p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="hf-icon-box">
                                <i class="<?php echo htmlspecialchars($consultation['icon']); ?>"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light border">Демо-тариф</span>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?php echo htmlspecialchars($consultation['title']); ?></h3>
                        <div class="display-6 fw-bold mb-3">
                            <?php echo number_format((int)$consultation['price'], 0, '', ' '); ?> <span class="fs-5 text-body-secondary">₽</span>
                        </div>
                        <ul class="list-unstyled mb-4 flex-grow-1 d-flex flex-column gap-2 text-body-secondary">
                            <?php
                            $descriptions = explode("\n", str_replace("\r", '', (string)$consultation['description']));
                            foreach ($descriptions as $description) {
                                $description = trim($description);
                                if ($description === '') {
                                    continue;
                                }
                                echo '<li class="d-flex align-items-start gap-2"><i class="fa-solid fa-check text-success mt-1 small"></i><span>' . htmlspecialchars($description) . '</span></li>';
                            }
                            ?>
                        </ul>
                        <button type="button" class="btn btn-hf w-100 rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo (int)$consultation['id']; ?>">
                            Оформить заявку
                        </button>
                    </div>
                </div>

                <div class="modal fade" id="orderModal<?php echo (int)$consultation['id']; ?>" tabindex="-1" aria-labelledby="orderModalLabel<?php echo (int)$consultation['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header border-bottom-0 pb-0">
                                <h5 class="modal-title fw-bold" id="orderModalLabel<?php echo (int)$consultation['id']; ?>">Заявка: <?php echo htmlspecialchars($consultation['title']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                            </div>
                            <div class="modal-body pt-3">
                                <form method="POST" action="">
                                    <input type="hidden" name="package_id" value="<?php echo (int)$consultation['id']; ?>">
                                    <input type="hidden" name="package_title" value="<?php echo htmlspecialchars($consultation['title']); ?>">
                                    <div class="mb-3">
                                        <label for="name<?php echo (int)$consultation['id']; ?>" class="form-label">Ваше имя</label>
                                        <input type="text" class="form-control rounded-3" id="name<?php echo (int)$consultation['id']; ?>" name="name" placeholder="Например, Алексей" required>
                                    </div>
                                    <div class="mb-4">
                                        <label for="email<?php echo (int)$consultation['id']; ?>" class="form-label">Ваш email</label>
                                        <input type="email" class="form-control rounded-3" id="email<?php echo (int)$consultation['id']; ?>" name="email" placeholder="name@example.com" required>
                                    </div>
                                    <button type="submit" name="order_submit" class="btn btn-hf w-100 rounded-pill fw-semibold">Отправить заявку</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        <?php }
        } ?>
    </div>
</section>

<!-- Блок "Последние новости" -->
<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="h3 fw-bold mb-1">Последние новости</h2>
            <p class="text-body-secondary mb-0">Пример ленты публикаций с переходом в полную статью</p>
        </div>
        <a href="/news" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
            Все новости <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-4">
        <?php
        if (empty($newsList)) {
            echo '<div class="col-12"><div class="alert alert-info rounded-4 text-center">Новостей пока нет.</div></div>';
        } else {
            foreach ($newsList as $article) { ?>
                <div class="col-md-4">
                    <article class="hf-card hf-card-hover overflow-hidden h-100 d-flex flex-column">
                        <a href="/news/<?php echo (int)$article['id']; ?>" class="d-block">
                            <img src="<?php echo htmlspecialchars($article['image']); ?>" class="w-100" alt="<?php echo htmlspecialchars($article['title']); ?>" style="height: 200px; object-fit: cover;" loading="lazy">
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="small text-body-secondary mb-2">
                                <i class="fa-regular fa-calendar me-1"></i><?php echo date("d.m.Y", (int)$article['date']); ?>
                            </div>
                            <h3 class="h6 fw-bold mb-3 flex-grow-1">
                                <a href="/news/<?php echo (int)$article['id']; ?>" class="text-decoration-none text-reset">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </a>
                            </h3>
                            <a href="/news/<?php echo (int)$article['id']; ?>" class="small fw-semibold text-decoration-none hf-brand-purple">
                                Читать далее <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
        <?php }
        } ?>
    </div>
</section>

<!-- Блок "Галерея" -->
<section class="mb-5" id="gallery">
    <div class="text-center mb-4">
        <h2 class="h3 fw-bold mb-2">Галерея модулей</h2>
        <p class="text-body-secondary mb-0">Пример вывода изображений с просмотром в модальном слайдере</p>
    </div>
    <div class="row g-4">
        <?php
        if (empty($gallery)) {
            echo '<div class="col-12"><div class="alert alert-info rounded-4 text-center">Фотографий пока нет.</div></div>';
        } else {
            foreach ($gallery as $index => $photo) { ?>
                <div class="col-6 col-md-3">
                    <div class="hf-card hf-card-hover overflow-hidden h-100">
                        <button type="button" class="btn p-0 border-0 w-100 text-start" data-bs-toggle="modal" data-bs-target="#galleryModal" data-bs-slide-to="<?php echo (int)$index; ?>">
                            <img src="<?php echo htmlspecialchars($photo['image']); ?>" class="w-100" alt="<?php echo htmlspecialchars($photo['title']); ?>" style="height: 170px; object-fit: cover;" loading="lazy">
                            <div class="p-3 small fw-semibold text-truncate"><?php echo htmlspecialchars($photo['title']); ?></div>
                        </button>
                    </div>
                </div>
        <?php }
        } ?>
    </div>
</section>

<!-- Модальное окно галереи -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 overflow-hidden">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="galleryModalLabel">Галерея</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body p-0">
                <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                        foreach ($gallery as $index => $photo) {
                            $activeClass = ($index === 0) ? 'active' : '';
                        ?>
                            <div class="carousel-item <?php echo $activeClass; ?>">
                                <img src="<?php echo htmlspecialchars($photo['image']); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($photo['title']); ?>" style="max-height: 520px; object-fit: contain; background: #111;">
                                <div class="carousel-caption d-none d-md-block text-bg-dark bg-opacity-75 px-3 py-2 rounded-3">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($photo['title']); ?></h6>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Предыдущая</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Следующая</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Финальный CTA -->
<section class="hf-card p-4 p-md-5 text-center">
    <h2 class="h4 fw-bold mb-2">Нужна полная версия или разработка сайта под ключ?</h2>
    <p class="text-body-secondary mx-auto mb-4" style="max-width: 600px;">
        На официальном сайте HyperFlow CMS доступны готовые модули для интернет-магазинов, личных кабинетов, приёма платежей и индивидуальная разработка.
    </p>
    <div class="d-flex justify-content-center flex-wrap gap-3">
        <a href="https://hyper-flow.ru" target="_blank" rel="noopener noreferrer" class="btn btn-hf rounded-pill px-4 fw-semibold">
            Перейти на hyper-flow.ru
        </a>
        <a href="https://t.me/HyperFlowCMS" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
            <i class="fa-brands fa-telegram me-1"></i> Написать в Telegram
        </a>
    </div>
</section>
