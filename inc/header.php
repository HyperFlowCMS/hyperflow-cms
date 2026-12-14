<!DOCTYPE html>
<html lang="ru" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{!PAGE_TITLE!}</title>
    <meta name="description" content="{!DESCRIPTION!}">
    <meta name="keywords" content="{!KEYWORDS!}">
    <meta name="robots" content="{!ROBOTS!}">
    <link rel="canonical" href="{!CURRENT_URL!}">
    {!JSON_LD!}
    <meta property="og:title" content="{!PAGE_TITLE!}" />
    <meta property="og:description" content="{!DESCRIPTION!}" />
    <meta property="og:type" content="{!OG_TYPE!}" />
    <meta property="og:url" content="{!CURRENT_URL!}" />
    <meta property="og:site_name" content="HyperFlow CMS" />
    <meta property="og:locale" content="ru_RU" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{!PAGE_TITLE!}" />
    <meta name="twitter:description" content="{!DESCRIPTION!}" />

    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Минималистичные фирменные стили HyperFlow поверх Bootstrap 5.3 */
        :root {
            --hf-pink: #f2277e;
            --hf-purple: #7c4dff;
            --hf-gradient: linear-gradient(135deg, #f2277e 0%, #7c4dff 100%);
            --hf-surface: #ffffff;
            --hf-bg: #f6f7fb;
            --hf-border: rgba(15, 23, 42, 0.08);
        }

        [data-bs-theme="dark"] {
            --hf-surface: #1b1f27;
            --hf-bg: #11141a;
            --hf-border: rgba(255, 255, 255, 0.08);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--hf-bg);
            transition: background-color 0.25s ease, color 0.25s ease;
            padding-top: 72px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        /* Навигация */
        .hf-navbar {
            background-color: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--hf-border);
        }

        [data-bs-theme="dark"] .hf-navbar {
            background-color: rgba(17, 20, 26, 0.88);
        }

        .hf-brand-pink {
            color: var(--hf-pink);
        }

        .hf-brand-purple {
            color: var(--hf-purple);
        }

        /* Фирменные кнопки и бейджи */
        .btn-hf {
            background: var(--hf-gradient);
            border: none;
            color: #fff;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .btn-hf:hover,
        .btn-hf:focus {
            color: #fff;
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .hf-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            background: rgba(124, 77, 255, 0.12);
            color: var(--hf-purple);
        }

        [data-bs-theme="dark"] .hf-badge {
            background: rgba(124, 77, 255, 0.22);
            color: #b79cff;
        }

        /* Hero-блок главной страницы */
        .hf-hero {
            background: var(--hf-surface);
            border: 1px solid var(--hf-border);
            border-radius: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .hf-hero::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 4px;
            background: var(--hf-gradient);
        }

        /* Карточки */
        .hf-card {
            background: var(--hf-surface);
            border: 1px solid var(--hf-border);
            border-radius: 1.15rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hf-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        }

        [data-bs-theme="dark"] .hf-card-hover:hover {
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }

        .hf-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            background: rgba(242, 39, 126, 0.1);
            color: var(--hf-pink);
        }

        .hf-icon-box-purple {
            background: rgba(124, 77, 255, 0.12);
            color: var(--hf-purple);
        }

        /* Футер */
        .hf-footer {
            background: var(--hf-surface);
            border-top: 1px solid var(--hf-border);
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg fixed-top hf-navbar">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                    <i class="fa-solid fa-bolt hf-brand-pink"></i>
                    <span><span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span></span>
                    <span class="badge rounded-pill text-bg-secondary fw-normal" style="font-size: 0.7rem;">Demo</span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Меню">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Главная</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/#about">О движке</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/#features">Возможности</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/#price">Прайс-лист</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/news">Новости</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/#gallery">Галерея</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                        <a class="btn btn-hf btn-sm px-3 rounded-pill fw-semibold" href="/<?= htmlspecialchars($adm, ENT_QUOTES, 'UTF-8'); ?>/">
                            <i class="fa-solid fa-sliders me-1"></i> Админка
                        </a>
                        <button id="themeToggle" type="button" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 34px; height: 34px;" aria-label="Переключить тему" title="Переключить тему">
                            <i class="fas fa-moon"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container py-4">
        <?php
        // Если не главная страница — показываем компактный заголовок и хлебные крошки
        $currentHeaderPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if ($currentHeaderPath !== '' && $currentHeaderPath !== '/') { ?>
            <div class="hf-card p-4 p-md-5 mb-4">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Главная</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{!TITLE!}</li>
                    </ol>
                </nav>
                <h1 class="h2 fw-bold mb-0">{!TITLE!}</h1>
            </div>
        <?php
        } else {
        ?>
            <section class="hf-hero p-4 p-md-5 mb-5 text-center shadow-sm">
                <div class="mb-3">
                    <span class="hf-badge">
                        <i class="fa-solid fa-code"></i> PHP 8.5 Ready &middot; PDO &middot; Bootstrap 5.3
                    </span>
                </div>
                <h1 class="display-5 fw-bold mb-3">
                    <span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span> CMS — лёгкий и быстрый PHP-движок
                </h1>
                <p class="lead text-body-secondary mx-auto mb-4" style="max-width: 680px;">
                    Демонстрационная стартовая сборка: чистая архитектура без лишних зависимостей, встроенная админ-панель, PDO, SEO-оптимизация и работа на обычном хостинге.
                </p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="/<?= htmlspecialchars($adm, ENT_QUOTES, 'UTF-8'); ?>/" class="btn btn-hf btn-lg px-4 rounded-pill fw-semibold">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Открыть админ-панель
                    </a>
                    <a href="https://hyper-flow.ru" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-lg px-4 rounded-pill fw-semibold">
                        Официальный сайт <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                    </a>
                </div>
            </section>
        <?php } ?>
