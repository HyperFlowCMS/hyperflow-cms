    </div>
  </main>

  <footer class="hf-footer px-4 py-3 small text-body-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      &copy; <?= date("Y"); ?> | Разработано <a href="https://hyper-flow.ru" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-bold"><span class="hf-brand-pink">Hyper</span><span class="hf-brand-purple">Flow</span></a>
    </div>
    <div>PHP <?= PHP_VERSION; ?></div>
  </footer>
</div>

</div> <!-- Row -->
</div> <!-- Container-fluid -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Синхронизация светлой и тёмной темы с основным сайтом
  (function() {
    const htmlElement = document.documentElement;
    const savedTheme = localStorage.getItem('theme') || 'light';
    htmlElement.setAttribute('data-bs-theme', savedTheme);

    const themeToggle = document.getElementById('themeToggle');
    if (!themeToggle) return;
    const themeIcon = themeToggle.querySelector('i');

    function updateThemeIcon(theme) {
      if (!themeIcon) return;
      if (theme === 'light') {
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
      } else {
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
      }
    }

    updateThemeIcon(savedTheme);
    themeToggle.addEventListener('click', () => {
      const currentTheme = htmlElement.getAttribute('data-bs-theme');
      const newTheme = currentTheme === 'light' ? 'dark' : 'light';
      htmlElement.setAttribute('data-bs-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      updateThemeIcon(newTheme);
    });
  })();
</script>
</body>

</html>
