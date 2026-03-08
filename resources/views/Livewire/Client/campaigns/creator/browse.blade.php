<div>
    <section class="content-header">
        <div class="container-fluid">
            <h3 class="mb-3">Campagnes disponibles</h3>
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
                                        url('https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1200&q=80');
                                    background-size:cover;
                                    background-position:center;
                                    border-radius:.25rem;
                                    min-height:520px;
                                    display:flex;
                                    align-items:end;
                                "
                            >
                                <div class="p-4 text-white">
                                    <h3 class="mb-2 font-weight-bold">Découvrez les campagnes</h3>
                                    <p class="mb-0" style="font-size:1rem; line-height:1.7;">
                                        Explorez les campagnes proposées par les annonceurs et
                                        trouvez celles qui correspondent à votre audience,
                                        votre plateforme et votre style de contenu.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne tableau --}}
                <div class="col-12 col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-0">

                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Pays</th>
                                            <th>Plateforme</th>
                                            <th class="text-right">Voir</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($campaigns as $c)
                                        <tr>
                                            <td>{{ $c->title }}</td>
                                            <td>{{ $c->country ?? '-' }}</td>
                                            <td>{{ $c->platform ?? '-' }}</td>
                                            <td class="text-right">
                                                <a href="{{ route('client.browse.show', $c->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    Détails
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                Aucune campagne publiée.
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