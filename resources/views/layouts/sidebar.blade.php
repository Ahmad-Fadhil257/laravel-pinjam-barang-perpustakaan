<div class="sidebar" data-color="purple" data-background-color="white" data-image="{{ asset('img/sidebar-1.jpg') }}">
    <div class="logo">
        <a href="{{ url('/') }}" class="simple-text logo-normal">
            {{ config('app.name', 'Perpustakaan') }}
        </a>
    </div>
    <div class="sidebar-wrapper">
        <ul class="nav">
            <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="material-icons">dashboard</i>
                    <p>Dashboard</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('items*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('items.index') }}">
                    <i class="material-icons">book</i>
                    <p>Data Buku</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('loans*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('loans.index') }}">
                    <i class="material-icons">assignment</i>
                    <p>Peminjaman</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <i class="material-icons">people</i>
                    <p>Data Siswa</p>
                </a>
            </li>
        </ul>
    </div>
</div>
