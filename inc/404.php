<?php
if (!defined('HyperFlow')) {
    echo ('Выявлена попытка взлома!');
    exit();
}

// Метаданные страницы 404
$opt = array(
    'title' => 'Страница не найдена (404)',
    'keywords' => 'ошибка 404',
    'description' => 'Запрашиваемая страница не найдена — ошибка 404.',
    'robots' => 'noindex, nofollow'
);
?>
<section class="my-4">
    <div class="hf-card p-5 text-center">
        <div class="hf-icon-box mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
            <i class="fa-solid fa-compass"></i>
        </div>
        <div class="display-3 fw-bold mb-2">
            <span class="hf-brand-pink">4</span>0<span class="hf-brand-purple">4</span>
        </div>
        <h2 class="h4 fw-bold mb-2">Страница не найдена</h2>
        <p class="text-body-secondary mx-auto mb-4" style="max-width: 460px;">
            Возможно, страница была удалена, перенесена по другому адресу или вы ввели URL с опечаткой.
        </p>
        <a href="/" class="btn btn-hf rounded-pill px-4 fw-semibold">
            <i class="fa-solid fa-house me-2"></i>Вернуться на главную
        </a>
    </div>
</section>
