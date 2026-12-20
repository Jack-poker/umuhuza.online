(function () {
  const root = document.documentElement;
  const toggles = document.querySelectorAll('[data-theme-toggle]');
  const storageKey = 'umuhuza-theme';

  function applyTheme(theme, persist) {
    const activeTheme = theme === 'dark' ? 'dark' : 'light';
    const nextTheme = activeTheme === 'dark' ? 'light' : 'dark';

    root.setAttribute('data-theme', activeTheme);
    root.setAttribute('data-bs-theme', activeTheme);

    toggles.forEach(function (toggle) {
      toggle.setAttribute('aria-label', `Switch to ${nextTheme} mode`);
      toggle.setAttribute('title', `Switch to ${nextTheme} mode`);
      toggle.setAttribute('aria-pressed', String(activeTheme === 'dark'));
    });

    if (persist) {
      try {
        window.localStorage.setItem(storageKey, activeTheme);
      } catch (error) {
        console.warn('Unable to save the theme preference.', error);
      }
    }
  }

  applyTheme(root.getAttribute('data-theme'), false);

  toggles.forEach(function (toggle) {
    toggle.addEventListener('click', function () {
      applyTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark', true);
    });
  });

  window.addEventListener('storage', function (event) {
    if (event.key === storageKey && (event.newValue === 'dark' || event.newValue === 'light')) {
      applyTheme(event.newValue, false);
    }
  });
})();
