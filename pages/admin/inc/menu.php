<?php
$admSection = $pg->segment[1] ?? '';
?>
<aside class="col-md-3 col-lg-2 hf-sidebar p-3 d-flex flex-column">
  <a href="/<?= $adm; ?>/" class="d-flex align-items-center gap-2 text-decoration-none fw-bold fs-5 px-2 pb-3 mb-3 border-bottom">
    <i class="fa-solid fa-bolt hf-brand-pink"></i>
    <span><span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span></span>
    <span class="badge rounded-pill text-bg-secondary fw-normal" style="font-size: 0.65rem;">Admin</span>
  </a>

  <ul class="nav flex-column gap-1 flex-grow-1">
    <li class="nav-item">
      <a class="nav-link <?= ($admSection === '' ? 'active' : ''); ?>" href="/<?= $adm; ?>/">
        <i class="fas fa-chart-bar"></i> Статистика
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= ($admSection === 'news' ? 'active' : ''); ?>" href="/<?= $adm; ?>/news">
        <i class="fas fa-newspaper"></i> Новости
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= ($admSection === 'prices' ? 'active' : ''); ?>" href="/<?= $adm; ?>/prices">
        <i class="fas fa-wallet"></i> Прайс-лист
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= ($admSection === 'orders' ? 'active' : ''); ?>" href="/<?= $adm; ?>/orders">
        <i class="fas fa-inbox"></i> Заказы
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= ($admSection === 'gallery' ? 'active' : ''); ?>" href="/<?= $adm; ?>/gallery">
        <i class="fas fa-image"></i> Галерея
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= ($admSection === 'config' ? 'active' : ''); ?>" href="/<?= $adm; ?>/config">
        <i class="fas fa-cog"></i> Настройки
      </a>
    </li>
  </ul>

  <div class="pt-3 mt-3 border-top d-flex flex-column gap-2">
    <a class="btn btn-outline-secondary btn-sm rounded-pill" href="/" target="_blank">
      <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Перейти на сайт
    </a>
    <a class="btn btn-outline-danger btn-sm rounded-pill" href="/<?= $adm; ?>/exit">
      <i class="fa-solid fa-right-from-bracket me-1"></i> Выйти
    </a>
  </div>
</aside>

<div class="col-md-9 col-lg-10 d-flex flex-column min-vh-100">
  <header class="hf-topbar px-4 py-3 d-flex justify-content-between align-items-center">
    <div class="small text-body-secondary">
      <i class="fa-solid fa-shield-halved me-1 hf-brand-purple"></i> Панель управления демо-сайтом
    </div>
    <div class="d-flex align-items-center gap-2">
      <a href="" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 34px; height: 34px;" title="Обновить страницу" aria-label="Обновить страницу">
        <i class="fa-solid fa-rotate-right"></i>
      </a>
      <button id="themeToggle" type="button" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 34px; height: 34px;" title="Переключить тему" aria-label="Переключить тему">
        <i class="fas fa-moon"></i>
      </button>
    </div>
  </header>

  <main class="flex-grow-1 p-4">
    <div class="container-fluid px-0">
