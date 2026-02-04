<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo" style="height: 70px;">
    <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
        <span class="app-brand-text fw-bold menu-text fw-bolder" style="font-size: 1.15rem; letter-spacing: 0.5px; color: #fff;">Loca Coffe Space</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-grid-alt"></i>
        <div data-i18n="Analytics">Dashboard</div>
        </a>
    </li>

    <li class="menu-item {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
        <a href="{{ route('admin.transactions.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-transfer"></i>
            <div data-i18n="Analytics">Riwayat Transaksi</div>
        </a>
    </li>

    <li class="menu-item {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
        <a href="{{ route('admin.barang.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-shopping-bag"></i>
            <div data-i18n="Analytics">Produk</div>
        </a>
    </li>

    <li class="menu-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
        <a href="{{ route('admin.kategori.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-list-ul"></i>
            <div data-i18n="Analytics">Kategori</div>
        </a>
    </li>

    <li class="menu-header small text-uppercase"><span class="menu-header-text">Admin</span></li>

    <li class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <a href="{{ route('admin.users.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Analytics">Pengguna</div>
        </a>
    </li>

    </ul>
</aside>
