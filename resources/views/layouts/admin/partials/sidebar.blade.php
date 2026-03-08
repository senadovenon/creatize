<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Logo --}}
    <a href="{{-- route('admin.dashboard') --}}" class="brand-link">
        <span class="brand-text font-weight-light">Creatize Admin</span>
    </a>

    {{-- Sidebar --}}
    <div class="sidebar">

        {{-- User panel --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->name ?? 'Admin' }}
                </a>
            </div>
        </div>

        {{-- Menu --}}
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : ''}}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- ================= GESTION ================= --}}
                <li class="nav-header">GESTION</li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Utilisateurs
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.users') }}"
                                class="nav-link {{ request()->routeIs('admin.users') ? 'active' : ''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tous les utilisateurs</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- ================= ACTIVITÉS ================= --}}
                <li class="nav-header">ACTIVITÉS</li>

                <li class="nav-item">
                    <a href="{{ route('admin.campaigns') }}" class="nav-link {{ request()->routeIs('admin.campaigns') ? 'active' : ''}}">
                        <i class="nav-icon fas fa-bullhorn"></i>
                        <p>Campagnes</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{route('admin.contents')}}" class="nav-link {{ request()->routeIs('admin.contents') ? 'active' : ''}}">
                        <i class="nav-icon fas fa-photo-video"></i>
                        <p>Contenus</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-credit-card"></i>
                        <p>Transactions</p>
                    </a>
                </li>

                {{-- ================= PARAMÈTRES ================= --}}
                <li class="nav-header">PARAMÈTRES</li>

                <li class="nav-item">
                    <a href="{{route('admin.categories')}}" class="nav-link {{ request()->routeIs(patterns: 'admin.categories') ? 'active' : ''}}">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Catégories</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{route('admin.settings')}}" class="nav-link {{ request()->routeIs(patterns: 'admin.settings') ? 'active' : ''}}">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Paramètres</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>