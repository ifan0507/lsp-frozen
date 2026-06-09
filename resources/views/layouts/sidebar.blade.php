<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('kategori-barang') ? '' : 'collapsed' }}"
                href="{{ route('kategori-barang') }}">
                <i class="bi bi-list"></i>
                <span>Kategori Barang</span>
            </a>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('barang') ? '' : 'collapsed' }}" href="{{ route('barang') }}">
                <i class="bi bi-box"></i>
                <span>Barang</span>
            </a>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('stok-opname') ? '' : 'collapsed' }}"
                href="{{ route('stok-opname') }}">
                <i class="bi bi-clipboard-data"></i>
                <span>Stok Opname Barang</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('bantuan') ? '' : 'collapsed' }}" href="{{ route('bantuan') }}">
                <i class="bi bi-clipboard-data"></i>
                <span>Bantuan</span>
            </a>
        </li>

    </ul>
</aside>
