<button class="sidebar-backdrop" id="sidebarBackdrop" type="button"
    aria-label="Tutup navigasi" tabindex="-1"></button>

<aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
    <nav class="sidebar-nav">
        <a class="nav-item{{ request()->routeIs('dashboard') ? ' is-active' : '' }}"
            href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <i class="bi bi-bar-chart-fill"></i></i><span>Dashboard</span>
        </a>
    </nav>
</aside>