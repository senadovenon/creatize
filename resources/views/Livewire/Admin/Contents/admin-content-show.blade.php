<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="m-0">Détails du contenu</h1>

                <a href="{{ route('admin.contents') }}" class="btn btn-outline-secondary">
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
                            <h3 class="card-title">
                                {{ $user->name }}
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <p><strong>ID :</strong> {{ $user->id }}</p>
                                    <p><strong>Nom :</strong> {{ $user->name }}</p>
                                    <p><strong>Email :</strong> {{ $user->email }}</p>
                                    <p>
                                        <strong>Type :</strong>
                                        @if($user->role === 'creator')
                                        <span class="badge badge-success">Créateur</span>
                                        @elseif($user->role === 'advertiser')
                                        <span class="badge badge-warning">Annonceur</span>
                                        @else
                                        <span class="badge badge-secondary">{{ $user->role }}</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <p>
                                        <strong>Statut :</strong>
                                        @if($user->is_active)
                                        <span class="badge badge-success">Visible</span>
                                        @else
                                        <span class="badge badge-danger">Masqué</span>
                                        @endif
                                    </p>
                                    <p><strong>Inscrit le :</strong> {{ $user->created_at?->format('d/m/Y H:i') }}</p>
                                </div>

                            </div>

                            <hr>

                            @if($user->role === 'creator' && $user->creatorProfile)
                            <h5 class="mb-3">Contenu créateur</h5>

                            <p><strong>Pays :</strong> {{ $user->creatorProfile->country ?? '-' }}</p>
                            <p><strong>Nom public :</strong> {{ $user->creatorProfile->username ?? '-' }}</p>
                            <p><strong>Plateforme :</strong> {{ $user->creatorProfile->platform ?? '-' }}</p>
                            <p><strong>Lien chaîne / page :</strong> {{ $user->creatorProfile->channel_url ?? '-' }}</p>
                            <p><strong>Followers :</strong> {{ $user->creatorProfile->followers ?? 0 }}</p>

                            <div class="mt-3">
                                <strong>Bio :</strong>
                                <div class="p-3 bg-light rounded mt-2" style="white-space: pre-line;">
                                    {{ $user->creatorProfile->bio ?? 'Aucune bio renseignée.' }}
                                </div>
                            </div>
                            @endif

                            @if($user->role === 'advertiser' && $user->advertiserProfile)
                            <h5 class="mb-3">Contenu annonceur</h5>

                            <p><strong>Pays :</strong> {{ $user->advertiserProfile->country ?? '-' }}</p>
                            <p><strong>Entreprise :</strong> {{ $user->advertiserProfile->company_name ?? '-' }}</p>
                            <p><strong>Site web :</strong> {{ $user->advertiserProfile->website ?? '-' }}</p>

                            <div class="mt-3">
                                <strong>Description :</strong>
                                <div class="p-3 bg-light rounded mt-2" style="white-space: pre-line;">
                                    {{ $user->advertiserProfile->description ?? 'Aucune description renseignée.' }}
                                </div>
                            </div>
                            @endif

                            @if(
                            ($user->role === 'creator' && !$user->creatorProfile) ||
                            ($user->role === 'advertiser' && !$user->advertiserProfile)
                            )
                            <div class="alert alert-warning mb-0">
                                Aucun contenu détaillé disponible pour cet utilisateur.
                            </div>
                            @endif

                            <div class="mt-4">
                                <a href="{{ route('admin.contents') }}" class="btn btn-outline-secondary">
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