<div>
    <section class="content-header">
        <div class="container-fluid">
            <h3 class="mb-3">Dashboard</h3>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row align-items-stretch">

                {{-- Colonne image --}}
                <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-0 h-100">
                            <div
                                style="
                                    min-height:100%;
                                    height:100%;
                                    background:
                                        linear-gradient(rgba(15,23,42,0.40), rgba(15,23,42,0.40)),
                                        url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80');
                                    background-size:cover;
                                    background-position:center;
                                    border-radius:.25rem;
                                    min-height:520px;
                                    display:flex;
                                    align-items:end;
                                "
                            >
                                <div class="p-4 text-white">
                                    <h3 class="mb-2 font-weight-bold">Votre espace Creatize</h3>
                                    <p class="mb-0" style="font-size:1rem; line-height:1.7;">
                                        Consultez vos statistiques, suivez vos candidatures
                                        et découvrez de nouvelles opportunités de collaboration
                                        avec les annonceurs sur la plateforme Creatize.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne dashboard --}}
                <div class="col-12 col-lg-7">

                    <div class="alert alert-info text-center">
                        {{--Bienvenue <b>{{ auth()->user()->name ?? 'Client' }}</b> 👋--}}
                    </div>

                    <div class="row">

                        <div class="col-12 col-sm-6">
                            <div class="small-box bg-primary">
                                <div class="inner">
                                    <h3>{{ $publishedCampaignsCount ?? 0 }}</h3>
                                    <p>Campagnes publiées</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <a href="{{ route('client.browse') ?? '#' }}" class="small-box-footer">
                                    Voir les campagnes <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="small-box bg-secondary">
                                <div class="inner">
                                    <h3>{{ $myApplicationsCount ?? 0 }}</h3>
                                    <p>Mes candidatures</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <a href="{{ route('client.applications.mine') ?? '#' }}" class="small-box-footer">
                                    Voir mes candidatures <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $pendingApplicationsCount ?? 0 }}</h3>
                                    <p>En attente</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <a href="{{ route('client.applications.mine') ?? '#' }}" class="small-box-footer">
                                    Détails <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ $acceptedApplicationsCount ?? 0 }}</h3>
                                    <p>Acceptées</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <a href="{{ route('client.applications.mine') ?? '#' }}" class="small-box-footer">
                                    Détails <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>
</div>