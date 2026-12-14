<aside class="app-sidebar" id="appSidebar">
    <a href="{{ url('/') }}" class="brand-wrapper">
        <div class="brand-icon">
            <i class="bi bi-cup-hot" style="font-size: 20px;"></i>
        </div>
        <span class="brand-name">oûtu cafe</span>
    </a>

    <ul class="nav-menu">
        <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('ingredients*') ? 'active' : '' }}">
            <a href="{{ url('/ingredients') }}">
                <i class="bi bi-box-seam"></i>
                <span>Stok Bahan</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('stock-ins*') ? 'active' : '' }}">
            <a href="{{ url('/stock-ins') }}">
                <i class="bi bi-box-arrow-in-down"></i>
                <span>Barang Masuk</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('stock-outs*') ? 'active' : '' }}">
            <a href="{{ url('/stock-outs') }}">
                <i class="bi bi-box-arrow-up"></i>
                <span>Barang Keluar</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('stock-adjustments*') ? 'active' : '' }}">
            <a href="{{ url('/stock-adjustments') }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Stok Opname</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('suppliers*') ? 'active' : '' }}">
            <a href="{{ url('/suppliers') }}">
                <i class="bi bi-truck"></i>
                <span>Supplier</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('reports*') ? 'active' : '' }}">
            <a href="{{ url('/reports') }}">
                <i class="bi bi-bar-chart"></i>
                <span>Laporan</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('settings*') ? 'active' : '' }}">
            <a href="{{ url('/settings') }}">
                <i class="bi bi-gear"></i>
                <span>Pengaturan</span>
            </a>
        </li>
        <li class="nav-item {{ request()->is('credits*') ? 'active' : '' }}">
            <a href="{{ url('/credits') }}">
                <i class="bi bi-person"></i>
                <span>About Developer</span>
            </a>
        </li>
    </ul>

    {{-- Logout wajib memakai POST + CSRF agar aman --}}
    <form method="POST" action="{{ url('/logout') }}" style="margin: 0;">
        @csrf
        <button type="submit" class="nav-logout" style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left;">
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
        </button>
    </form>
</aside>
