/* Dashboard theme, navigation, and chart interactions */

(() => {
  const root = document.documentElement;
  const body = document.body;
  const $ = (id) => document.getElementById(id);

  const THEME_KEY = "admin-panel-theme";
  const THEMES = ["light", "dark", "system"];
  const systemTheme = matchMedia("(prefers-color-scheme: dark)");
  const mobileQuery = matchMedia("(max-width: 991.98px)");

  /* ---------- Tema ---------- */
  // Storage bisa diblokir (mode privat, kebijakan browser); jangan sampai merusak halaman.
  const readTheme = () => {
    try {
      const saved = localStorage.getItem(THEME_KEY);
      return THEMES.includes(saved) ? saved : "light";
    } catch {
      return "light";
    }
  };

  const saveTheme = (preference) => {
    try { localStorage.setItem(THEME_KEY, preference); } catch { /* abaikan */ }
  };

  const themeButtons = document.querySelectorAll("[data-theme-choice]");
  let themePreference = readTheme();

  function applyTheme(preference, { persist = false } = {}) {
    themePreference = preference;
    const resolved = preference === "system"
      ? (systemTheme.matches ? "dark" : "light")
      : preference;

    root.setAttribute("data-theme", resolved);
    root.setAttribute("data-bs-theme", resolved); // agar komponen Bootstrap ikut berganti
    root.dataset.themePreference = preference;
    document.dispatchEvent(new CustomEvent("app:theme-change", {
      detail: { accent: getComputedStyle(root).getPropertyValue("--accent").trim() }
    }));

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

  $("currentDate").textContent = new Intl.DateTimeFormat("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric"
  }).format(new Date());

  /* ---------- Hint pintasan pencarian ---------- */
  const isApple = /Mac|iPhone|iPad/i.test(
    navigator.userAgentData?.platform || navigator.platform || ""
  );
  $("searchShortcut").textContent = isApple ? "âŒ˜K" : "Ctrl K";

  /* ---------- Dropdown profil ---------- */
  const profileMenu = $("profileMenu");
  const profileToggle = $("profileToggle");
  const profileDropdown = $("profileDropdown");

  function setProfileOpen(open, { returnFocus = false } = {}) {
    profileDropdown.hidden = !open;
    profileToggle.setAttribute("aria-expanded", String(open));
    if (!open && returnFocus) profileToggle.focus();
  }

  profileToggle.addEventListener("click", () => {
    setProfileOpen(profileDropdown.hidden);
  });

  /* ---------- Modal konfirmasi keluar ---------- */
  const logoutDialog = $("logoutDialog");
  const logoutForm = $("logoutForm");

  $("logoutOpen").addEventListener("click", () => {
    setProfileOpen(false);
    logoutDialog.showModal();
  });

  logoutDialog.querySelector("[data-dialog-close]")
    .addEventListener("click", () => logoutDialog.close());

  // Klik di area gelap (di luar kartu) menutup modal.
  logoutDialog.addEventListener("click", (event) => {
    if (event.target === logoutDialog) logoutDialog.close();
  });

  // Dialog dan dropdown sudah tertutup; kembalikan fokus ke pemicunya.
  logoutDialog.addEventListener("close", () => profileToggle.focus());

  // Prototipe: form placeholder tidak memuat ulang halaman.
  logoutForm.addEventListener("submit", (event) => {
    if (logoutForm.getAttribute("action") === "#") {
      event.preventDefault();
      logoutDialog.close();
    }
  });

  document.addEventListener("click", (event) => {
    if (!profileMenu.contains(event.target)) setProfileOpen(false);
  });

  // Tutup saat fokus keyboard keluar dari menu.
  profileMenu.addEventListener("focusout", (event) => {
    if (event.relatedTarget && !profileMenu.contains(event.relatedTarget)) {
      setProfileOpen(false);
    }
  });

  /* ---------- Sidebar mobile ---------- */
  const sidebarToggle = $("sidebarToggle");
  const sidebarBackdrop = $("sidebarBackdrop");
  const sidebar = $("appSidebar");
  const navItems = sidebar.querySelectorAll(".nav-item");

  function openSidebar() {
    body.classList.add("sidebar-open");
    sidebarToggle.setAttribute("aria-expanded", "true");
    navItems[0]?.focus();
  }

  function closeSidebar({ returnFocus = false } = {}) {
    body.classList.remove("sidebar-open");
    sidebarToggle.setAttribute("aria-expanded", "false");
    if (returnFocus) sidebarToggle.focus();
  }

  sidebarToggle.addEventListener("click", () => {
    body.classList.contains("sidebar-open") ? closeSidebar() : openSidebar();
  });

  sidebarBackdrop.addEventListener("click", () => closeSidebar());

  navItems.forEach((item) => {
    item.addEventListener("click", (event) => {
      // Hanya tahan link placeholder. Link asli (Laravel) dibiarkan berpindah halaman,
      // dan status aktifnya ditentukan oleh server.
      const href = item.getAttribute("href");
      if (!href || href === "#") {
        event.preventDefault();
        navItems.forEach((link) => {
          link.classList.remove("is-active");
          link.removeAttribute("aria-current");
        });
        item.classList.add("is-active");
        item.setAttribute("aria-current", "page");
      }
      if (mobileQuery.matches) closeSidebar();
    });
  });

  mobileQuery.addEventListener("change", (event) => {
    if (!event.matches) closeSidebar();
  });

  /* ---------- Pintasan keyboard ---------- */
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      if (!profileDropdown.hidden) setProfileOpen(false, { returnFocus: true });
      if (body.classList.contains("sidebar-open")) closeSidebar({ returnFocus: true });
    }

    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
      event.preventDefault();
      $("headerSearch").focus();
    }
  });
})();