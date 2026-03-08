<div>
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Gestion des contenus</h1>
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
                                    <select class="form-control" wire:model.live="typeFilter">
                                        <option value="">Tous les contenus</option>
                                        <option value="creator">Contenus créateurs</option>
                                        <option value="advertiser">Contenus annonceurs</option>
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
                                            <th>Email</th>
                                            <th style="width: 140px;">Type</th>
                                            {{--<th>Contenu</th>--}}
                                            <th style="width: 140px;">Statut</th>
                                            <th style="width: 120px;">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>

                                            <td>{{ $user->name }}</td>

                                            <td>{{ $user->email }}</td>

                                            <td>
                                                @if($user->role === 'creator')
                                                <span class="badge badge-success">Créateur</span>
                                                @else
                                                <span class="badge badge-warning">Annonceur</span>
                                                @endif
                                            </td>

                                            {{--<td>
                                                @if($user->role === 'creator' && $user->creatorProfile)
                                                <div>
                                                    <strong>Plateforme :</strong> {{ $user->creatorProfile->platform ?? '-' }} <br>
                                                    <strong>Followers :</strong> {{ $user->creatorProfile->followers ?? 0 }} <br>
                                                    <strong>Bio :</strong> {{ \Illuminate\Support\Str::limit($user->creatorProfile->bio, 80) }}
                                                </div>
                                                @elseif($user->role === 'advertiser' && $user->advertiserProfile)
                                                <div>
                                                    <strong>Entreprise :</strong> {{ $user->advertiserProfile->company_name ?? '-' }} <br>
                                                    <strong>Site :</strong> {{ $user->advertiserProfile->website ?? '-' }} <br>
                                                    <strong>Description :</strong> {{ \Illuminate\Support\Str::limit($user->advertiserProfile->description, 80) }}
                                                </div>
                                                @else
                                                <span class="text-muted">Aucun contenu</span>
                                                @endif
                                            </td>--}}

                                            <td>
                                                @if($user->is_active)
                                                <span class="badge badge-success">Visible</span>
                                                @else
                                                <span class="badge badge-danger">Masqué</span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="{{ route('admin.contents.show', $user->id) }}"
                                                    class="btn btn-sm btn-primary"
                                                    title="Voir détails contenu">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                Aucun contenu trouvé.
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