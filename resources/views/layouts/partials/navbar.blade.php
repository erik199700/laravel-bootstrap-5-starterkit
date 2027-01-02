<header class="app-header">
    <div class="header-brand-area">
        <button class="icon-button mobile-menu-button" id="sidebarToggle" type="button"
            aria-label="Buka navigasi" aria-controls="appSidebar" aria-expanded="false">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
        <a class="brand" href="{{ route('dashboard') }}" aria-label="Qi-start, beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-opencollective" viewBox="0 0 16 16">
                    <path fill-opacity=".4" d="M12.995 8.195c0 .937-.312 1.912-.78 2.693l1.99 1.99c.976-1.327 1.6-2.966 1.6-4.683 0-1.795-.624-3.434-1.561-4.76l-2.068 2.028c.468.781.78 1.679.78 2.732z" />
                    <path d="M8 13.151a4.995 4.995 0 1 1 0-9.99c1.015 0 1.951.273 2.732.82l1.95-2.03a7.805 7.805 0 1 0 .04 12.449l-1.951-2.03a5.07 5.07 0 0 1-2.732.781z" />
                </svg>
            </span>
            <span>Qi-start</span>
        </a>
    </div>

    <div class="header-actions">
        <label class="header-search" for="headerSearch">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input id="headerSearch" type="search" placeholder="Cari…" aria-label="Cari" autocomplete="off">
            <span class="search-shortcut" id="searchShortcut" aria-hidden="true">Ctrl K</span>
        </label>

        <div class="profile-menu" id="profileMenu">
            <button class="profile-avatar" id="profileToggle" type="button"
                aria-label="Buka menu profil" aria-haspopup="true"
                aria-controls="profileDropdown" aria-expanded="false">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </button>

            <div class="profile-dropdown" id="profileDropdown" hidden>
                <div class="profile-identity">
                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>

                <div class="theme-switcher" role="group" aria-label="Pilih tema">
                    <button type="button" class="theme-button" data-theme-choice="light" aria-label="Mode terang" title="Mode terang">
                        <i class="bi bi-sun-fill" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="theme-button" data-theme-choice="dark" aria-label="Mode gelap" title="Mode gelap">
                        <i class="bi bi-moon-fill" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="theme-button" data-theme-choice="system" aria-label="Ikuti sistem" title="Ikuti sistem">
                        <i class="bi bi-display" aria-hidden="true"></i>
                    </button>
                </div>

                <button class="profile-action" id="logoutOpen" type="button">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    Keluar
                </button>
                 <a class="nav-item{{ request()->routeIs('profile.index') ? ' is-active' : '' }}"
                    href="{{ route('profile.index') }}" @if (request()->routeIs('profile.index')) aria-current="page" @endif>
                    <i class="bi bi-person"></i><span>Profil</span>
                </a>
                <a class="nav-item{{ request()->routeIs('profile.security') ? ' is-active' : '' }}"
                    href="{{ route('profile.security') }}" @if (request()->routeIs('profile.security')) aria-current="page" @endif>
                    <i class="bi bi-gear"></i><span>Keamanan</span>
                </a>
            </div>
        </div>
    </div>
</header>