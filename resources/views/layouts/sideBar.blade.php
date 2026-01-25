@php
    $id = session('id');
    $name = session('name');
    $role = session('role');
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-dark text-white">

    <div class="app-brand demo text-center">
        <a href="{{ url('dashboard') }}" class="app-brand-link">
            <img class="img-fluid" src="{{ URL::asset('/assets/img/logo-sidebar.png') }}" alt=""
                style="height:250px; width:250px">
        </a>

        <a href="javascript:void(0);"
            class="layout-menu-toggle menu-link text-white text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        {{-- Dashboard --}}
        {{-- <li class="menu-header small text-uppercase text-warning">
            <span class="menu-header-text">Dashboard</span>
        </li>

        <li class="menu-item {{ Request::is('dashboard') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/dashboard') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-home-circle text-white"></i>
                <div>Dashboard</div>
            </a>
        </li> --}}

        {{-- Sales --}}
        <li class="menu-header small text-uppercase text-warning">
            <span class="menu-header-text">Sales</span>
        </li>

        <li class="menu-item {{ Request::is('posView') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/posView') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-cart text-white"></i>
                <div>Point of Sale</div>
            </a>
        </li>


        {{-- <li class="menu-item {{ Request::is('returnAndExchange*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/returnAndExchange') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-refresh text-white"></i>
                <div>Returns & Exchange</div>
            </a>
        </li> --}}

        <li class="menu-item {{ Request::is('transactions*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/transactions') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-receipt text-white"></i>
                <div>Transactions</div>
            </a>
        </li>

        {{-- Inventory --}}
        <li class="menu-header small text-uppercase text-warning">
            <span class="menu-header-text">Inventory</span>
        </li>

        <li class="menu-item {{ Request::is('productManagement*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/productManagement') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-box text-white"></i>
                <div>Products</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('stockManagement*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/stockManagement') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-package text-white"></i>
                <div>Stock Management</div>
            </a>
        </li>
        <li class="menu-item {{ Request::is('categoryManagement*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/categoryManagement') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-category text-white"></i>
                <div>Category Management</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('supplierManagement*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/supplierManagement') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bxs-truck text-white"></i>
                <div>Supplier Management</div>
            </a>
        </li>


        {{-- Reports --}}
        {{-- <li class="menu-header small text-uppercase text-warning">
            <span class="menu-header-text">Reports</span>
        </li>

        <li class="menu-item {{ Request::is('reports/sales*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/reports/sales') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2 text-white"></i>
                <div>Sales Report</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('reports/inventory*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/reports/inventory') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-line-chart text-white"></i>
                <div>Inventory Report</div>
            </a>
        </li> --}}

        {{-- Administration --}}
        <li class="menu-header small text-uppercase text-warning">
            <span class="menu-header-text">Administration</span>
        </li>

        <li class="menu-item {{ Request::is('userManagement') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/userManagement') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-user text-white"></i>
                <div>User Management</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('userProfile*') ? 'active bg-warning' : '' }}">
            <a href="{{ url('/userProfile') }}" class="menu-link text-white">
                <i class="menu-icon tf-icons bx bx-cog text-white"></i>
                <div>Settings</div>
            </a>
        </li>

    </ul>
</aside>
