document.addEventListener('DOMContentLoaded', () => {
    const themeSelect = document.querySelector('[data-theme-select]');

    if (!themeSelect) {
        return;
    }

    themeSelect.addEventListener('change', () => {
        const isDark = themeSelect.value === 'dark';

        document.documentElement.classList.toggle('dark', isDark);

        try {
            localStorage.setItem('aksara_reader_theme', isDark ? 'dark' : 'light');
        } catch (error) {
            // Theme preference still persists through the account form.
        }
    });
});
