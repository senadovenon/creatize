<div>
    <section class="content-header">
        <div class="container-fluid">
            <h3 class="mb-3">Mes campagnes</h3>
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
                                        url('https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80');
                                    background-size:cover;
                                    background-position:center;
                                    border-radius:.25rem;
                                    min-height:520px;
                                    display:flex;
                                    align-items:end;
                                "
                            >
                                <div class="p-4 text-white">
                                    <h3 class="mb-2 font-weight-bold">Gérez vos campagnes</h3>
                                    <p class="mb-0" style="font-size:1rem; line-height:1.7;">
                                        Créez et pilotez vos campagnes marketing sur Creatize.
                                        Publiez vos offres de collaboration, consultez les candidatures
                                        des créateurs et suivez l'évolution de vos campagnes en temps réel.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne contenu --}}
                <div class="col-12 col-lg-7">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Mes campagnes</h4>
                        <a href="{{ route('client.campaigns.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Créer
                        </a>
                    </div>

                    <div class="card">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Statut</th>
                                    <th>Deadline</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($campaigns as $c)
                                    <tr>
                                        <td>{{ $c->title }}</td>

                                        <td>
                                            <span class="badge {{ $c->status === 'published' ? 'badge-success' : 'badge-secondary' }}">
                                                {{ $c->status }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $c->deadline ? \Carbon\Carbon::parse($c->deadline)->format('d/m/Y') : '-' }}
                                        </td>

                                        <td class="text-right">

                                            <button
                                                class="btn btn-sm btn-outline-info"
                                                wire:click="toggleStatus({{ $c->id }})"
                                            >
                                                {{ $c->status === 'published' ? 'Dépublier' : 'Publier' }}
                                            </button>

                                            <a
                                                class="btn btn-sm btn-outline-primary"
                                                href="{{ route('client.campaigns.applications', $c->id) }}"
                                            >
                                                Candidatures
                                            </a>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Aucune campagne pour le moment.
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
    </section>
</div>