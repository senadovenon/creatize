<div>
    <section class="content">
        <div class="container-fluid">

            <div class="row align-items-stretch">

                {{-- Image gauche --}}
                <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-0 h-100">

                            <div
                                style="
                                    min-height:100%;
                                    height:100%;
                                    background:
                                        linear-gradient(rgba(15,23,42,0.45), rgba(15,23,42,0.45)),
                                        url('https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1400&q=80');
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
                                        Rejoignez Creatize
                                    </h3>

                                    <p class="mb-0" style="font-size:1rem; line-height:1.7;">
                                        Créez votre compte sur Creatize pour collaborer
                                        avec des créateurs ou des annonceurs, participer
                                        à des campagnes marketing et développer votre
                                        présence digitale sur la première plateforme
                                        dédiée aux collaborations entre créateurs
                                        et marques.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                {{-- Formulaire droite --}}
                <div class="col-12 col-lg-6 d-flex align-items-center">

                    <div class="w-100">

                        <div class="register-box w-100 mx-auto" style="max-width:420px;">

                            <div class="register-logo text-center mb-4">
                                <a href="{{ url('/') }}">
                                    <h1 class="mb-1" style="font-weight:700;color:#1f2937;">
                                        <span style="color:#111827;">Creatize</span>
                                    </h1>
                                </a>
                            </div>

                            <div class="card shadow-sm border-0">
                                <div class="card-body register-card-body p-4">

                                    <p class="login-box-msg text-center">
                                        Créer un compte
                                    </p>

                                    @if(session()->has('success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    <form wire:submit.prevent="register">

                                        <div class="input-group mb-3">
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="Nom complet"
                                                wire:model.defer="name">

                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-user"></span>
                                                </div>
                                            </div>
                                        </div>

                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror


                                        <div class="input-group mb-3">
                                            <input
                                                type="email"
                                                class="form-control"
                                                placeholder="Email"
                                                wire:model.defer="email">

                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-envelope"></span>
                                                </div>
                                            </div>
                                        </div>

                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror


                                        <div class="input-group mb-3">
                                            <select class="form-control" wire:model.defer="role">
                                                <option value="">Type de compte</option>
                                                <option value="creator">
                                                    Créateur
                                                </option>
                                                <option value="advertiser">
                                                    Annonceur
                                                </option>
                                            </select>
                                        </div>

                                        @error('role')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror


                                        <div class="input-group mb-3">
                                            <input
                                                type="password"
                                                class="form-control"
                                                placeholder="Mot de passe"
                                                wire:model.defer="password">

                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-lock"></span>
                                                </div>
                                            </div>
                                        </div>

                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror


                                        <div class="input-group mb-3">
                                            <input
                                                type="password"
                                                class="form-control"
                                                placeholder="Confirmer mot de passe"
                                                wire:model.defer="password_confirmation">

                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-lock"></span>
                                                </div>
                                            </div>
                                        </div>


                                        <button
                                            type="submit"
                                            class="btn btn-primary btn-block">
                                            S'inscrire
                                        </button>

                                    </form>


                                    <div class="mt-3 text-center">
                                        <p class="text-muted mb-1">
                                            Vous avez déjà un compte ?
                                        </p>

                                        <a href="{{ route('client.login') }}">
                                            Se connecter
                                        </a>
                                    </div>


                                    <div class="mt-3 text-center">
                                        <a href="{{ url('/') }}">
                                            Retour au site
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>
</div>