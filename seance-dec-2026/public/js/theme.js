const themeToggle = document.querySelector('#themeToggle');
const themeStocke = localStorage.getItem('theme');
if (themeStocke === 'dark' || themeStocke === 'light') {
    document.documentElement.setAttribute('data-bs-theme', themeStocke);
}

if (themeToggle) {
    const themeInitial = document.documentElement.getAttribute('data-bs-theme') || 'light';
    themeToggle.setAttribute('aria-pressed', String(themeInitial === 'dark'));
    themeToggle.textContent = themeInitial === 'dark' ? 'Activer le thème clair' : 'Activer le thème sombre';

    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const nouveauTheme = isDark ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', nouveauTheme);
        localStorage.setItem('theme', nouveauTheme);
        themeToggle.setAttribute('aria-pressed', String(!isDark));
        themeToggle.textContent = isDark ? 'Activer le thème sombre' : 'Activer le thème clair';
    });
}
