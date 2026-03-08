<div>
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Gestion des campagnes</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-3">
                                    <select class="form-control" wire:model.live="statusFilter">
                                        <option value="">Tous les statuts</option>
                                        <option value="draft">Brouillons</option>
                                        <option value="published">Publiées</option>
                                        <option value="closed">Fermées</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 80px;">ID</th>
                                            <th style="min-width: 220px;">Titre</th>
                                            <th style="min-width: 50px;">Annonceur</th>
                                            <th style="min-width: 50px;">Plateforme</th>
                                            <th style="min-width: 50px;">Pays</th>
                                            <th style="width: 80px;">Statut</th>
                                            <th style="width: 200px;">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($campaigns as $campaign)
                                            <tr>
                                                <td>{{ $campaign->id }}</td>

                                                <td>{{ $campaign->title }}</td>

                                                <td>{{ $campaign->advertiser->name ?? '-' }}</td>

                                                <td>{{ $campaign->platform ?? '-' }}</td>

                                                <td>{{ $campaign->country ?? '-' }}</td>

                                                <td>
                                                    @if($campaign->status === 'draft')
                                                        <span class="badge badge-secondary">Brouillon</span>
                                                    @elseif($campaign->status === 'published')
                                                        <span class="badge badge-success">Publiée</span>
                                                    @elseif($campaign->status === 'closed')
                                                        <span class="badge badge-danger">Fermée</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">

                                                        {{-- Voir détails --}}
                                                        <a href="{{ route('admin.campaigns.show', $campaign->id) }}"
                                                           class="btn btn-sm btn-primary"
                                                           title="Voir détails">
                                                            <i class="fas fa-eye"></i>
                                                        </a>

                                                        {{-- Voir candidatures --}}
                                                        <a href="{{ route('admin.campaigns.applications', $campaign->id) }}"
                                                           class="btn btn-sm btn-info"
                                                           title="Voir candidatures">
                                                            <i class="fas fa-users"></i>
                                                        </a>

                                                        {{-- Publier --}}
                                                        @if($campaign->status === 'draft')
                                                            <button
                                                                class="btn btn-sm btn-success"
                                                                wire:click="publishCampaign({{ $campaign->id }})"
                                                                title="Publier">
                                                                <i class="fas fa-upload"></i>
                                                            </button>
                                                        @endif

                                                        {{-- Brouillon --}}
                                                        @if($campaign->status !== 'draft')
                                                            <button
                                                                class="btn btn-sm btn-secondary"
                                                                wire:click="draftCampaign({{ $campaign->id }})"
                                                                title="Mettre en brouillon">
                                                                <i class="fas fa-file-alt"></i>
                                                            </button>
                                                        @endif

                                                        {{-- Fermer --}}
                                                        @if($campaign->status !== 'closed')
                                                            <button
                                                                class="btn btn-sm btn-danger"
                                                                wire:click="closeCampaign({{ $campaign->id }})"
                                                                title="Fermer">
                                                                <i class="fas fa-times-circle"></i>
                                                            </button>
                                                        @endif

                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    Aucune campagne trouvée.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>