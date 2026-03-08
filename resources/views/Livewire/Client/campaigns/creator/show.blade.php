<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">{{ $campaign->title }}</h3>
                <a href="{{ route('client.browse') }}" class="btn btn-outline-secondary">Retour</a>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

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
                                        url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80');
                                    background-size: cover;
                                    background-position: center;
                                    border-radius: .25rem;
                                    min-height: 520px;
                                    display: flex;
                                    align-items: end;
                                "
                            >
                                <div class="p-4 text-white">
                                    <h3 class="mb-2 font-weight-bold">Postulez à cette campagne</h3>
                                    <p class="mb-0" style="font-size: 1rem; line-height: 1.7;">
                                        Consultez les informations de la campagne, analysez les attentes
                                        de l’annonceur et soumettez votre candidature directement depuis
                                        votre espace client Creatize.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne détails + formulaire --}}
                <div class="col-12 col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <p class="text-muted mb-2">
                                <b>Pays:</b> {{ $campaign->country ?? '-' }} |
                                <b>Plateforme:</b> {{ $campaign->platform ?? '-' }} |
                                <b>Budget:</b> {{ $campaign->budget ?? '-' }}
                            </p>

                            <hr>

                            <p style="white-space: pre-line;">{{ $campaign->description }}</p>

                            <hr>

                            @if($alreadyApplied)
                                <div class="alert alert-info mb-0">
                                    Vous avez déjà postulé à cette campagne.
                                </div>
                            @else
                                <form wire:submit.prevent="apply">
                                    <div class="form-group">
                                        <label>Message (optionnel)</label>
                                        <textarea class="form-control" rows="4" wire:model.defer="message"></textarea>
                                        @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <button class="btn btn-primary" wire:loading.attr="disabled">
                                        <span wire:loading.remove>Postuler</span>
                                        <span wire:loading>Envoi...</span>
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>