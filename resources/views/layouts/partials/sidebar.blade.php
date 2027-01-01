<button class="sidebar-backdrop" id="sidebarBackdrop" type="button"
    aria-label="Tutup navigasi" tabindex="-1"></button>

<aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
    <nav class="sidebar-nav">
        <a class="nav-item{{ request()->routeIs('dashboard') ? ' is-active' : '' }}"
            href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <i class="bi bi-bar-chart-fill"></i></i><span>Dashboard</span>
        </a>

        <a class="nav-item{{ request()->routeIs('profile.index') ? ' is-active' : '' }}"
            href="{{ route('profile.index') }}" @if (request()->routeIs('profile.index')) aria-current="page" @endif>
            <i class="bi bi-person"></i><span>Profil</span>
        </a>

        <a class="nav-item{{ request()->routeIs('profile.security') ? ' is-active' : '' }}"
            href="{{ route('profile.security') }}" @if (request()->routeIs('profile.security')) aria-current="page" @endif>
            <i class="bi bi-gear"></i><span>Keamanan</span>
        </a>
    </nav>
</aside>