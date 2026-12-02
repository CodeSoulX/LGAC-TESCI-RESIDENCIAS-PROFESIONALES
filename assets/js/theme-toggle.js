(() => {
  const storageKey = 'ccai-lgac-theme';
  const root = document.documentElement;
  const getSavedTheme = () => {
    try {
      return localStorage.getItem(storageKey) === 'dark' ? 'dark' : 'light';
    } catch (error) {
      console.warn('No se pudo leer la preferencia de tema.', error);
      return 'light';
    }
  };

  let currentTheme = getSavedTheme();

  function applyTheme(theme) {
    currentTheme = theme;
    root.dataset.theme = theme;
    root.style.colorScheme = theme;
  }

  function updateButton(button) {
    const isDark = currentTheme === 'dark';
    const label = isDark ? 'Modo claro' : 'Modo oscuro';
    button.setAttribute('aria-label', isDark ? 'Activar modo claro' : 'Activar modo oscuro');
    button.setAttribute('aria-pressed', String(isDark));
    button.title = label;
    button.querySelector('.theme-toggle-label').textContent = label;
    button.querySelector('.theme-toggle-icon').innerHTML = isDark
      ? '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>'
      : '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.3A8.5 8.5 0 0 1 8.7 3.8 8.7 8.7 0 1 0 20.2 15.3Z"></path></svg>';
  }

  function createButton() {
    const button = document.createElement('button');
    button.className = 'theme-toggle';
    button.type = 'button';
    button.innerHTML = '<span class="theme-toggle-icon"></span><span class="theme-toggle-label"></span>';
    updateButton(button);
    button.addEventListener('click', () => {
      const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
      applyTheme(nextTheme);
      updateButton(button);
      try {
        localStorage.setItem(storageKey, nextTheme);
      } catch (error) {
        console.warn('No se pudo guardar la preferencia de tema.', error);
      }
    });

    const target = document.querySelector('.institutional-top, .panel-header');
    if (target) {
      target.append(button);
    } else {
      document.body.append(button);
    }
  }

  applyTheme(currentTheme);
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', createButton, { once: true });
  } else {
    createButton();
  }

  window.addEventListener('storage', event => {
    if (event.key === storageKey) {
      applyTheme(event.newValue === 'dark' ? 'dark' : 'light');
      const button = document.querySelector('.theme-toggle');
      if (button) {
        updateButton(button);
      }
    }
  });
})();
