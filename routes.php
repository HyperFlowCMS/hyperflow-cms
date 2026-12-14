<?php
$GLOBALS['routes'] = array(
  '_404' => '../inc/404.php', // 404
  '/' => 'home.php', // Главная
  '/news' => 'news.php', // Список всех новостей
  '/news/([0-9]+)' => 'news.php', // Полная новость с ID
  '/sitemap.xml' => '../generate_sitemap.php', // Динамическая карта сайта

  # Админка
  '/' . $adm => 'login.php', // Вход
  '/' . $adm . '/' => 'main.php', // Главная админки
  '/' . $adm . '/config' => 'config.php', // Настройки
  '/' . $adm . '/prices/add' => 'prices.php', // Прайс
  '/' . $adm . '/prices/edit/([0-9]+)' => 'prices.php', // Прайс
  '/' . $adm . '/prices' => 'prices.php', // Прайс
  '/' . $adm . '/news' => 'news.php', // Новости
  '/' . $adm . '/news/add' => 'news.php', // Новости
  '/' . $adm . '/news/edit/([0-9]+)' => 'news.php', // Новости
  '/' . $adm . '/gallery' => 'gallery.php', // Галерея
  '/' . $adm . '/gallery/add' => 'gallery.php', // Галерея
  '/' . $adm . '/gallery/edit/([0-9]+)' => 'gallery.php', // Галерея
  '/' . $adm . '/orders' => 'orders.php', // Заказы
  '/' . $adm . '/exit' => 'main.php', // Выход
);
