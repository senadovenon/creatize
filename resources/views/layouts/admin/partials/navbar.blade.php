<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    {{-- Left navbar links --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    {{-- Right navbar links --}}
    <ul class="navbar-nav ml-auto">

        {{-- User name --}}
        <li class="nav-item d-flex align-items-center mr-3">
            <span class="text-muted">
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </li>

        {{-- Logout --}}
        <li class="nav-item">
            <form method="POST" action="{{-- route('admin.logout') --}}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </li>

    </ul>

</nav>