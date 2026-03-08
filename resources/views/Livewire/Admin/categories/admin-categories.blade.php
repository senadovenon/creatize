<div>
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Gestion des référentiels</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                {{ $editingId ? 'Modifier un référentiel' : 'Nouveau référentiel' }}
                            </h3>
                        </div>

                        <div class="card-body">
                            <form wire:submit.prevent="save">
                                <div class="form-group">
                                    <label>Nom</label>
                                    <input type="text" class="form-control" wire:model.defer="name">
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Type</label>
                                    <select class="form-control" wire:model.defer="type">
                                        <option value="">Choisir un type</option>
                                        <option value="campaign_category">Catégorie campagne</option>
                                        <option value="platform">Plateforme</option>
                                        <option value="content_type">Type de contenu</option>
                                        <option value="advertiser_sector">Secteur annonceur</option>
                                        <option value="country_zone">Pays / Zone</option>
                                    </select>
                                    @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Ordre</label>
                                    <input type="number" class="form-control" wire:model.defer="sort_order" min="0">
                                    @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="d-flex" style="gap:8px;">
                                    <button type="submit" class="btn btn-primary">
                                        {{ $editingId ? 'Mettre à jour' : 'Ajouter' }}
                                    </button>

                                    @if($editingId)
                                    <button type="button" class="btn btn-outline-secondary" wire:click="cancelEdit">
                                        Annuler
                                    </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-12 col-md-5">
                                    <select class="form-control" wire:model.live="typeFilter">
                                        <option value="">Tous les types</option>
                                        <option value="campaign_category">Catégorie campagne</option>
                                        <option value="platform">Plateforme</option>
                                        <option value="content_type">Type de contenu</option>
                                        <option value="advertiser_sector">Secteur annonceur</option>
                                        <option value="country_zone">Pays / Zone</option>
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
                                            <th>Nom</th>
                                            {{--<th>Type</th>--}}
                                            <th style="width: 100px;">Ordre</th>
                                            <th style="width: 120px;">Statut</th>
                                            <th style="width: 180px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $category)
                                        <tr>
                                            <td>{{ $category->id }}</td>
                                            <td>{{ $category->name }}</td>
                                            {{--<td>
                                                @switch($category->type)
                                                @case('campaign_category')
                                                <span class="badge badge-primary">Catégorie campagne</span>
                                                @break
                                                @case('platform')
                                                <span class="badge badge-info">Plateforme</span>
                                                @break
                                                @case('content_type')
                                                <span class="badge badge-success">Type de contenu</span>
                                                @break
                                                @case('advertiser_sector')
                                                <span class="badge badge-warning">Secteur annonceur</span>
                                                @break
                                                @case('country_zone')
                                                <span class="badge badge-dark">Pays / Zone</span>
                                                @break
                                                @default
                                                <span class="badge badge-secondary">{{ $category->type }}</span>
                                                @endswitch
                                            </td>--}}
                                            <td>{{ $category->sort_order }}</td>
                                            <td>
                                                @if($category->is_active)
                                                <span class="badge badge-success">Actif</span>
                                                @else
                                                <span class="badge badge-danger">Inactif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap:8px;">
                                                    <button class="btn btn-sm btn-primary" wire:click="edit({{ $category->id }})" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <button class="btn btn-sm btn-warning" wire:click="toggleStatus({{ $category->id }})" title="Activer / Désactiver">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>

                                                    <button class="btn btn-sm btn-danger" wire:click="delete({{ $category->id }})" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                Aucun référentiel trouvé.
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