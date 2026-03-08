<nav class="main-header navbar navbar-expand-md navbar-white navbar-light border-bottom">
    <div class="container-fluid">

        <a href="{{ route('client.dashboard') }}" class="navbar-brand">
            <span class="brand-text font-weight-bold">Creatize</span>
        </a>

        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#clientNavbar"
            aria-controls="clientNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        @php($role = auth()->user()->role)

        <div class="collapse navbar-collapse order-3" id="clientNavbar">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a href="{{ route('client.dashboard') }}"
                       class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('client.profile') }}"
                       class="nav-link {{ request()->routeIs('client.profile') ? 'active' : '' }}">
                        Mon profil
                    </a>
                </li>

                @if($role === 'creator')
                    <li class="nav-item">
                        <a href="{{ route('client.applications.mine') }}"
                           class="nav-link {{ request()->routeIs('client.applications.mine') ? 'active' : '' }}">
                            Mes candidatures
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('client.browse') }}"
                           class="nav-link {{ request()->routeIs('client.browse') || request()->routeIs('client.browse.show') ? 'active' : '' }}">
                            Campagnes disponibles
                        </a>
                    </li>
                @endif

                @if($role === 'advertiser')
                    <li class="nav-item">
                        <a href="{{ route('client.campaigns.index') }}"
                           class="nav-link {{ request()->routeIs('client.campaigns.*') ? 'active' : '' }}">
                            Mes campagnes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                           class="nav-link">
                            Paiements
                        </a>
                    </li>
                @endif

            </ul>

            <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto align-items-center">
                <li class="nav-item mr-3">
                    <span class="text-muted">
                        {{ auth()->user()->name ?? 'Client' }}
                    </span>
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('client.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>