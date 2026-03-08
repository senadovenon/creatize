<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ route('client.dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">Creatize</span>
    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->name ?? 'Client' }}
                </a>
                <small class="text-muted d-block">
                    {{ auth()->user()->role ?? 'client' }}
                </small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('client.dashboard') }}"
                       class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Menus selon rôle --}}
                @php($role = auth()->user()->role)

                @if($role === 'creator')
                    <li class="nav-header">CRÉATEUR</li>

                    <li class="nav-item">
                        <a href="{{ route('client.profile') }}" class="nav-link">
                            <i class="nav-icon fas fa-id-card"></i>
                            <p>Mon profil</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('client.applications.mine')}}" class="nav-link">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Mes candidatures</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('client.browse')}}" class="nav-link">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Campagnes disponibles</p>
                        </a>
                    </li>
                @endif

                @if($role === 'advertiser')
                    <li class="nav-header">ANNONCEUR</li>

                    <li class="nav-item">
                        <a href="{{ route('client.campaigns.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>Mes campagnes</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>Paiements</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>

    </div>
</aside>