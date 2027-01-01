(() => {
  const root = document.documentElement;
  const THEME_KEY = "admin-panel-theme";
  const THEMES = ["light", "dark", "system"];
  const systemTheme = matchMedia("(prefers-color-scheme: dark)");

  const readTheme = () => {
    try {
      const saved = localStorage.getItem(THEME_KEY);
      return THEMES.includes(saved) ? saved : "light";
    } catch {
      return "light";
    }
  };

  const saveTheme = (preference) => {
    try { localStorage.setItem(THEME_KEY, preference); } catch {}
  };

  const themeButtons = document.querySelectorAll("[data-theme-choice]");
  let themePreference = readTheme();

  function applyTheme(preference, { persist = false } = {}) {
    themePreference = preference;
    const resolved = preference === "system"
      ? (systemTheme.matches ? "dark" : "light")
      : preference;

    root.setAttribute("data-theme", resolved);
    root.setAttribute("data-bs-theme", resolved);
    root.dataset.themePreference = preference;

    themeButtons.forEach((button) => {
      const selected = button.dataset.themeChoice === preference;
      button.classList.toggle("is-selected", selected);
      button.setAttribute("aria-pressed", String(selected));
    });

    if (persist) saveTheme(preference);
  }

  themeButtons.forEach((button) => {
    button.addEventListener("click", () =>
      applyTheme(button.dataset.themeChoice, { persist: true }));
  });

  systemTheme.addEventListener("change", () => {
    if (themePreference === "system") applyTheme("system");
  });

  applyTheme(themePreference);

  document.querySelectorAll("[data-toggle-password]").forEach((button) => {
    const targetId = button.getAttribute("data-toggle-password");
    const input = document.getElementById(targetId);
    const icon = button.querySelector("i");
    if (!input || !icon) return;

    button.addEventListener("click", () => {
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      button.setAttribute("aria-pressed", String(show));
      const label = show ? "Sembunyikan kata sandi" : "Lihat kata sandi";
      button.setAttribute("aria-label", label);
      button.setAttribute("title", label);
      icon.className = show ? "bi bi-eye-slash" : "bi bi-eye";
    });
  });

  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (event) => {
      if (loginForm.getAttribute("action") === "#") {
        event.preventDefault();
      }
    });
  }
})();