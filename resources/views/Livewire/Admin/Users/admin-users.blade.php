<div>
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Gestion des utilisateurs</h1>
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
                                    <select class="form-control" wire:model.live="roleFilter">
                                        <option value="">Tous les rôles</option>
                                        <option value="creator">Creators</option>
                                        <option value="advertiser">Advertisers</option>
                                        <option value="admin">Admins</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 20px;">ID</th>
                                            <th style="width: 220px;">Nom</th>
                                            <th>Email</th>
                                            <th style="width: 100px;">Rôle</th>

                                            @if($statusFilter !== 'pending')
                                                <th style="width: 50px;">Statut</th>
                                            @endif

                                            <th style="width: 200px;" class="text-center">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($users as $user)
                                            <tr>
                                                <td>{{ $user->id }}</td>

                                                <td>{{ $user->name }}</td>

                                                <td>{{ $user->email }}</td>

                                                <td>
                                                    <span class="badge badge-info">
                                                        {{ $user->role }}
                                                    </span>
                                                </td>

                                                @if($statusFilter !== 'pending')
                                                    <td>
                                                        @if($user->is_active)
                                                            <span class="badge badge-success">
                                                                Actif
                                                            </span>
                                                        @else
                                                            <span class="badge badge-danger">
                                                                Suspendu
                                                            </span>
                                                        @endif
                                                    </td>
                                                @endif

                                                <td>
                                                    @if($statusFilter === 'pending')
                                                        <div class="d-flex flex-wrap align-items-center" style="gap:8px;">

                                                            <button
                                                                class="btn btn-sm btn-success"
                                                                wire:click="approveUser({{ $user->id }})">
                                                                Approuver
                                                            </button>

                                                            <button
                                                                class="btn btn-sm btn-danger"
                                                                wire:click="startReject({{ $user->id }})">
                                                                Rejeter
                                                            </button>
                                                        </div>

                                                        @if(isset($rejectingUserId) && $rejectingUserId == $user->id)
                                                            <div class="mt-2">
                                                                <textarea
                                                                    class="form-control"
                                                                    rows="3"
                                                                    wire:model.defer="rejectReason"
                                                                    placeholder="Saisir le motif du rejet..."></textarea>

                                                                @error('rejectReason')
                                                                    <small class="text-danger">{{ $message }}</small>
                                                                @enderror

                                                                <div class="mt-2 d-flex" style="gap:8px;">
                                                                    <button
                                                                        class="btn btn-sm btn-danger"
                                                                        wire:click="confirmReject({{ $user->id }})">
                                                                        Confirmer le rejet
                                                                    </button>

                                                                    <button
                                                                        class="btn btn-sm btn-outline-secondary"
                                                                        wire:click="cancelReject">
                                                                        Annuler
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="d-flex flex-wrap" style="gap:8px;">
                                                            @if($user->is_active)
                                                                <button
                                                                    class="btn btn-sm btn-warning"
                                                                    wire:click="suspendUser({{ $user->id }})">
                                                                    Suspendre
                                                                </button>
                                                            @else
                                                                <button
                                                                    class="btn btn-sm btn-success"
                                                                    wire:click="activateUser({{ $user->id }})">
                                                                    Activer
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ $statusFilter === 'pending' ? 5 : 6 }}"
                                                    class="text-center text-muted py-4">
                                                    Aucun utilisateur trouvé.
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