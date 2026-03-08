<div>
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Mon profil</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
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
                                        linear-gradient(rgba(15, 23, 42, 0.35), rgba(15, 23, 42, 0.35)),
                                        url('https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=1200&q=80');
                                    background-size: cover;
                                    background-position: center;
                                    border-radius: .25rem;
                                    min-height: 720px;
                                    display: flex;
                                    align-items: end;
                                "
                            >
                                <div class="p-4 text-white">
                                    <h3 class="mb-2 font-weight-bold">Complétez votre profil</h3>
                                    <p class="mb-0" style="font-size: 1rem; line-height: 1.7;">
                                        Renseignez vos informations pour présenter au mieux votre activité
                                        sur Creatize et faciliter les collaborations avec les annonceurs.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne formulaire à droite --}}
                <div class="col-12 col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <div class="mb-3">
                                <span class="badge badge-info text-uppercase">
                                    {{ $role }}
                                </span>
                            </div>

                            <form wire:submit.prevent="save">

                                {{-- Pays --}}
                                <div class="form-group">
                                    <label>Pays</label>

                                    <select class="form-control" wire:model.defer="country">
                                        <option value="">-- Choisir un pays --</option>

                                        @foreach($countries as $country)
                                            <option value="{{ $country }}">
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('country')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- PROFIL CREATOR --}}
                                @if($role === 'creator')

                                    <div class="form-group">
                                        <label>Nom public</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            wire:model.defer="username">

                                        @error('username')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Plateforme</label>

                                        <select class="form-control" wire:model.defer="platform">
                                            <option value="">-- Choisir --</option>
                                            <option value="youtube">YouTube</option>
                                            <option value="instagram">Instagram</option>
                                            <option value="tiktok">TikTok</option>
                                            <option value="facebook">Facebook</option>
                                        </select>

                                        @error('platform')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Lien chaîne / page</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            wire:model.defer="channel_url">

                                        @error('channel_url')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Nombre de followers</label>

                                        <input
                                            type="number"
                                            class="form-control"
                                            wire:model.defer="followers"
                                            min="0">

                                        @error('followers')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Bio</label>

                                        <textarea
                                            class="form-control"
                                            rows="4"
                                            wire:model.defer="bio"></textarea>

                                        @error('bio')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                @endif

                                {{-- PROFIL ADVERTISER --}}
                                @if($role === 'advertiser')

                                    <div class="form-group">
                                        <label>Nom entreprise</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            wire:model.defer="company_name">

                                        @error('company_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Site web</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            wire:model.defer="website">

                                        @error('website')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Description</label>

                                        <textarea
                                            class="form-control"
                                            rows="4"
                                            wire:model.defer="description"></textarea>

                                        @error('description')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                @endif

                                {{-- Boutons --}}
                                <div class="mt-4 d-flex justify-content-between align-items-center">
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        wire:click="cancel">
                                        Annuler
                                    </button>

                                    <button
                                        type="submit"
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