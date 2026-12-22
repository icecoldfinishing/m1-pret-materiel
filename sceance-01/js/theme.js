const themeToggle = document.querySelector('#themeToggle');

themeToggle.addEventListener('click', () => {
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    document.documentElement.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
    themeToggle.setAttribute('aria-pressed', String(!isDark));
    themeToggle.textContent = isDark ? 'Activer le thème sombre' : 'Activer le thème clair';
});
