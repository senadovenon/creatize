<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="m-0">Détails de la campagne</h1>

                <a href="{{ route('admin.campaigns') }}" class="btn btn-outline-secondary">
                    Retour
                </a>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ $campaign->title }}</h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <p><strong>ID :</strong> {{ $campaign->id }}</p>
                                    <p><strong>Annonceur :</strong> {{ $campaign->advertiser->name ?? '-' }}</p>
                                    <p><strong>Email annonceur :</strong> {{ $campaign->advertiser->email ?? '-' }}</p>
                                    <p><strong>Plateforme :</strong> {{ $campaign->platform ?? '-' }}</p>
                                    <p><strong>Pays :</strong> {{ $campaign->country ?? '-' }}</p>
                                </div>

                                <div class="col-md-6">
                                    <p><strong>Budget :</strong> {{ $campaign->budget ?? '-' }}</p>
                                    <p><strong>Min followers :</strong> {{ $campaign->min_followers ?? '-' }}</p>
                                    <p><strong>Deadline :</strong>
                                        {{ $campaign->deadline ? \Carbon\Carbon::parse($campaign->deadline)->format('d/m/Y') : '-' }}
                                    </p>
                                    <p>
                                        <strong>Statut :</strong>
                                        @if($campaign->status === 'draft')
                                            <span class="badge badge-secondary">Brouillon</span>
                                        @elseif($campaign->status === 'published')
                                            <span class="badge badge-success">Publiée</span>
                                        @elseif($campaign->status === 'closed')
                                            <span class="badge badge-danger">Fermée</span>
                                        @endif
                                    </p>
                                    <p><strong>Créée le :</strong> {{ $campaign->created_at?->format('d/m/Y H:i') }}</p>
                                </div>

                            </div>

                            <hr>

                            <div>
                                <h5>Description</h5>
                                <div class="p-3 bg-light rounded" style="white-space: pre-line;">
                                    {{ $campaign->description }}
                                </div>
                            </div>

                            <div class="mt-4 d-flex flex-wrap" style="gap:8px;">
                                <a href="{{ route('admin.campaigns.applications', $campaign->id) }}"
                                   class="btn btn-info">
                                    Voir candidatures
                                </a>

                                <a href="{{ route('admin.campaigns') }}"
                                   class="btn btn-outline-secondary">
                                    Retour à la liste
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>