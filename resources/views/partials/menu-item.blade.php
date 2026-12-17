<a href="{{ route($route) }}" class="menu-link {{ request()->routeIs($aktif) ? 'active' : '' }}">
    <i class="bi bi-{{ $ikon }}"></i> <span>{{ $label }}</span>
</a>
