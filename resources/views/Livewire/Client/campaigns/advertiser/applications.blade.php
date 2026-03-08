<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Candidatures - {{ $campaign->title }}</h3>
                <a href="{{ route('client.campaigns.index') }}" class="btn btn-outline-secondary">Retour</a>
            </div>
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
                                    min-height: 100%;
                                    height: 100%;
                                    background:
                                        linear-gradient(rgba(15, 23, 42, 0.40), rgba(15, 23, 42, 0.40)),
                                        url('https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80');
                                    background-size: cover;
                                    background-position: center;
                                    border-radius: .25rem;
                                    min-height: 520px;
                                    display: flex;
                                    align-items: end;
                                "
                            >
                                <div class="p-4 text-white">
                                    <h3 class="mb-2 font-weight-bold">Gérez vos candidatures reçues</h3>
                                    <p class="mb-0" style="font-size: 1rem; line-height: 1.7;">
                                        Consultez les créateurs ayant postulé à cette campagne,
                                        examinez leurs messages et prenez rapidement une décision
                                        en acceptant ou en refusant chaque candidature.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne tableau à droite --}}
                <div class="col-12 col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Créateur</th>
                                            <th>Message</th>
                                            <th>Statut</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($applications as $a)
                                            <tr>
                                                <td>{{ $a->creator?->name ?? '—' }}</td>

                                                <td class="text-muted">
                                                    {{ \Illuminate\Support\Str::limit($a->message, 80) }}
                                                </td>

                                                <td>
                                                    <span class="badge badge-{{ $a->status === 'accepted' ? 'success' : ($a->status === 'rejected' ? 'danger' : 'secondary') }}">
                                                        {{ $a->status }}
                                                    </span>
                                                </td>

                                                <td class="text-right">
                                                    <button
                                                        class="btn btn-sm btn-outline-success"
                                                        wire:click="setStatus({{ $a->id }}, 'accepted')">
                                                        Accepter
                                                    </button>

                                                    <button
                                                        class="btn btn-sm btn-outline-danger"
                                                        wire:click="setStatus({{ $a->id }}, 'rejected')">
                                                        Refuser
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Aucune candidature reçue.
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