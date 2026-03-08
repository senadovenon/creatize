<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard Admin</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <div class="alert alert-success">
                Bienvenue <b>{{ auth()->user()->name ?? 'Admin' }}</b> 👋
            </div>

            {{-- KPIs --}}
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $usersCount }}</h3>
                            <p>Utilisateurs</p>
                            <small>
                                Actifs : {{ $activeUsersCount }} |
                                <a href="{{ route('admin.users', ['status' => 'pending']) }}"
                                   class="text-white font-weight-bold"
                                   style="text-decoration: underline;">
                                    En attente : {{ $pendingUsersCount }}
                                </a>
                            </small>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <a href="{{ route('admin.users') }}" class="small-box-footer">
                            Voir <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $creatorsCount }}</h3>
                            <p>Créateurs</p>
                            <small>
                                Actifs : {{ $activeCreatorsCount }} |
                                <a href="{{ route('admin.users', ['role' => 'creator', 'status' => 'pending']) }}"
                                   class="text-white font-weight-bold"
                                   style="text-decoration: underline;">
                                    En attente : {{ $pendingCreatorsCount }}
                                </a>
                            </small>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <a href="{{ route('admin.users', ['role' => 'creator']) }}" class="small-box-footer">
                            Voir <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $advertisersCount }}</h3>
                            <p>Annonceurs</p>
                            <small>
                                Actifs : {{ $activeAdvertisersCount }} |
                                <a href="{{ route('admin.users', ['role' => 'advertiser', 'status' => 'pending']) }}"
                                   class="text-dark font-weight-bold"
                                   style="text-decoration: underline;">
                                    En attente : {{ $pendingAdvertisersCount }}
                                </a>
                            </small>
                        </div>
                        <div class="icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <a href="{{ route('admin.users', ['role' => 'advertiser']) }}" class="small-box-footer">
                            Voir <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $transactionsCount }}</h3>
                            <p>Transactions</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Voir <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Zone contenu --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Actions rapides</h3>
                        </div>

                        <div class="card-body">
                            <div class="d-flex flex-wrap" style="gap:10px;">
                                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-users mr-1"></i> Gérer les utilisateurs
                                </a>

                                <a href="{{ route('admin.users', ['role' => 'creator']) }}" class="btn btn-outline-success">
                                    <i class="fas fa-user mr-1"></i> Créateurs
                                </a>

                                <a href="{{ route('admin.users', ['role' => 'advertiser']) }}" class="btn btn-outline-warning">
                                    <i class="fas fa-bullhorn mr-1"></i> Annonceurs
                                </a>

                                <a href="#" class="btn btn-outline-danger">
                                    <i class="fas fa-credit-card mr-1"></i> Transactions
                                </a>
                            </div>

                            <hr>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>