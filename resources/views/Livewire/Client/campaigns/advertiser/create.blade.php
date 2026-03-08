<div>

    <section class="content-header">
        <div class="container-fluid">
            <h3 class="mb-3">Créer une campagne</h3>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row align-items-stretch">

                {{-- IMAGE --}}
                <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-0 h-100">

                            <div
                                style="
                                    min-height:100%;
                                    height:100%;
                                    background:
                                    linear-gradient(rgba(15,23,42,0.40),rgba(15,23,42,0.40)),
                                    url('https://images.unsplash.com/photo-1557838923-2985c318be48?auto=format&fit=crop&w=1200&q=80');
                                    background-size:cover;
                                    background-position:center;
                                    border-radius:.25rem;
                                    min-height:520px;
                                    display:flex;
                                    align-items:end;
                                "
                            >
                                <div class="p-4 text-white">

                                    <h3 class="mb-2 font-weight-bold">
                                        Lancez votre campagne
                                    </h3>

                                    <p class="mb-0" style="font-size:1rem; line-height:1.7;">
                                        Décrivez votre projet et trouvez rapidement des créateurs
                                        capables de promouvoir votre marque.
                                        Creatize vous permet de structurer vos collaborations
                                        et d’atteindre une audience qualifiée.
                                    </p>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- FORMULAIRE --}}
                <div class="col-12 col-lg-7">

                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <form wire:submit.prevent="save">

                                <div class="form-group">
                                    <label>Titre</label>
                                    <input class="form-control" wire:model.defer="title">
                                    @error('title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea
                                        class="form-control"
                                        rows="5"
                                        wire:model.defer="description">
                                    </textarea>

                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-row">

                                    <div class="form-group col-md-6">
                                        <label>Plateforme</label>
                                        <input
                                            class="form-control"
                                            wire:model.defer="platform"
                                            placeholder="instagram / tiktok / youtube">

                                        @error('platform')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Pays</label>
                                        <input
                                            class="form-control"
                                            wire:model.defer="country">

                                        @error('country')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-row">

                                    <div class="form-group col-md-4">
                                        <label>Budget</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            wire:model.defer="budget"
                                            min="0">

                                        @error('budget')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Min followers</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            wire:model.defer="min_followers"
                                            min="0">

                                        @error('min_followers')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Deadline</label>
                                        <input
                                            type="date"
                                            class="form-control"
                                            wire:model.defer="deadline">

                                        @error('deadline')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="d-flex justify-content-between">

                                    <a href="{{ route('client.campaigns.index') }}"
                                       class="btn btn-outline-secondary">
                                        Annuler
                                    </a>

                                    <button
                                        class="btn btn-primary"
                                        wire:loading.attr="disabled">

                                        <span wire:loading.remove>
                                            Enregistrer
                                        </span>

                                        <span wire:loading>
                                            Enregistrement...
                                        </span>

                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

</div>