    </main>

    <footer class="hf-footer py-4 mt-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-body-secondary small">
                <div>
                    &copy; <?= date("Y"); ?> Демо-стенд <a href="https://hyper-flow.ru" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-bold"><span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span> CMS</a>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="/<?= htmlspecialchars($adm, ENT_QUOTES, 'UTF-8'); ?>/" class="text-decoration-none text-body-secondary">Админ-панель</a>
                    <a href="/news" class="text-decoration-none text-body-secondary">Новости</a>
                    <a href="https://hyper-flow.ru" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-body-secondary">hyper-flow.ru</a>
                    <a href="https://t.me/HyperFlowCMS" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-body-secondary">
                        <i class="fa-brands fa-telegram me-1"></i>Telegram
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        // Переключение светлой и тёмной темы с сохранением в localStorage
        const themeToggle = document.getElementById('themeToggle');
        const htmlElement = document.documentElement;
        const themeIcon = themeToggle.querySelector('i');

        const savedTheme = localStorage.getItem('theme') || 'light';
        htmlElement.setAttribute('data-bs-theme', savedTheme);
        updateThemeIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            htmlElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            if (theme === 'light') {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        }
    </script>
</body>

</html>
