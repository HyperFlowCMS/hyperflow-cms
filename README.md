# HyperFlow CMS (Demo / Starter Edition)

![PHP 8.5](https://img.shields.io/badge/PHP-8.5%20Ready-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B%20%2F%20PDO-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)

**HyperFlow CMS** — лёгкая модульная система управления контентом на **PHP 8.5** и **MySQL (PDO)** для создания сайтов, лендингов, каталогов и веб-сервисов на обычном виртуальном хостинге без Composer, Node.js и тяжёлых фреймворков.

В этом репозитории опубликована **бесплатная базовая сборка (демо-версия)** движка с админ-панелью, светлой/тёмной темой и готовым техническим SEO.

- **Живое демо (эта сборка):** [https://demo.hyper-flow.ru](https://demo.hyper-flow.ru)
- **Официальный сайт движка:** [https://hyper-flow.ru](https://hyper-flow.ru)
- **Каталог дополнительных модулей:** [https://hyper-flow.ru/shops](https://hyper-flow.ru/shops)
- **Разработка под ключ:** [https://hyper-flow.ru/development](https://hyper-flow.ru/development)
- **Telegram-канал и поддержка:** [@HyperFlowCMS](https://t.me/HyperFlowCMS)

---

## Возможности базовой сборки

- **Полная совместимость с PHP 8.5** — чистый синтаксис (`0` ошибок `php -l`), PDO, отсутствие устаревших конструкций.
- **Работает на обычном виртуальном хостинге** — достаточно Apache с `mod_rewrite`, PHP 8.1–8.5 и MySQL 5.7+.
- **Прямой серверный рендеринг (SSR) через PDO** — новости, прайс-лист, галерея и заявки работают напрямую с MySQL, обеспечивая высокую скорость и 100% видимость контента для поисковиков.
- **Готовое техническое SEO** — ЧПУ-маршруты, динамический `sitemap.xml`, `robots.txt`, `canonical`, Open Graph, Twitter Cards, автоматический JSON-LD (`WebPage` + `BreadcrumbList`), защита от Soft-404 (`noindex, nofollow`), Gzip и кэширование статики в `.htaccess`.
- **Светлая и тёмная тема** — переключение на Bootstrap 5.3 с сохранением в `localStorage`.

---

## Быстрая установка

1. Скопируйте файлы репозитория в корень сайта (`public_html` / `www`).
2. Откройте ваш сайт в браузере — автоматически запустится мастер установки (`install.php`).
3. Укажите данные подключения к базе данных MySQL (можно полностью пустую БД), желаемый URL админки, логин и пароль администратора.
4. Нажмите **«Установить HyperFlow CMS»** — установщик сам развернёт таблицы из `_database/demo.sql`, создаст `core/config.php`, настроит `robots.txt` под ваш домен и удалит `install.php`.

---

## Экосистема модулей и контакты

Расширить движок готовыми модулями (ЮMoney, CryptoCloud, Payeer, СБП-выплаты самозанятым с чеками ФНС, OAuth Яндекс/Google/Telegram, внутренний чат, партнёрская программа, аналитика) можно в [официальном каталоге HyperFlow CMS](https://hyper-flow.ru/shops).

- Автор: **Алексей Шевченко**
- Сайт: [https://hyper-flow.ru](https://hyper-flow.ru) | Заказ под ключ: [https://hyper-flow.ru/development](https://hyper-flow.ru/development)
- Telegram (Web & CMS): [@HyperFlowCMS](https://t.me/HyperFlowCMS)
- Студия мобильной разработки **Buldozer Apps**: [https://buldozerapps.com](https://buldozerapps.com) | [@buldozerapps](https://t.me/buldozerapps)
