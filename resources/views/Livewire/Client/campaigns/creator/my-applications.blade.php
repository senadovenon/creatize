<div>
    <section class="content-header">
        <div class="container-fluid">
            <h3 class="mb-3">Mes candidatures</h3>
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
                                    <h3 class="mb-2 font-weight-bold">Suivez vos candidatures</h3>
                                    <p class="mb-0" style="font-size: 1rem; line-height: 1.7;">
                                        Retrouvez ici l’ensemble des campagnes auxquelles vous avez postulé,
                                        consultez leur statut et suivez l’évolution de vos opportunités
                                        sur la plateforme Creatize.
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
                                            <th>Campagne</th>
                                            <th>Statut</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($applications as $a)
                                            <tr>
                                                <td>{{ $a->campaign?->title ?? '—' }}</td>
                                                <td>
                                                    <span class="badge badge-{{ $a->status === 'accepted' ? 'success' : ($a->status === 'rejected' ? 'danger' : 'secondary') }}">
                                                        {{ $a->status }}
                                                    </span>
                                                </td>
                                                <td>{{ $a->created_at?->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted py-4">
                                                    Aucune candidature envoyée.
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