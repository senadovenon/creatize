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
                                        url('https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1400&q=80');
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
                                        Accédez à votre espace Creatize
                                    </h3>

                                    <p class="mb-0" style="font-size:1rem; line-height:1.7;">
                                        Connectez-vous à votre espace sécurisé pour gérer vos campagnes,
                                        suivre vos candidatures et collaborer avec les créateurs
                                        et annonceurs sur la plateforme Creatize.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                {{-- Formulaire droite --}}
                <div class="col-12 col-lg-6 d-flex align-items-center">

                    <div class="w-100">

                        <div class="login-box w-100 mx-auto" style="max-width:420px;">

                            <div class="login-logo text-center mb-4">
                                <a href="{{ url('/') }}">
                                    <h1 class="mb-1" style="font-weight:700;color:#1f2937;">
                                        <span style="color:#111827;">Creatize</span>
                                    </h1>
                                </a>
                            </div>

                            <div class="card shadow-sm border-0">
                                <div class="card-body login-card-body p-4">

                                    <div class="text-center mb-4">
                                        <p class="text-muted mb-0">
                                            Connectez-vous à votre espace sécurisé
                                        </p>
                                    </div>

                                    <form wire:submit.prevent="login">

                                        <div class="input-group mb-3">
                                            <input type="email"
                                                class="form-control"
                                                placeholder="Email"
                                                wire:model.defer="email"
                                                autocomplete="username">

                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-envelope"></span>
                                                </div>
                                            </div>
                                        </div>

                                        @error('email')
                                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                                        @enderror


                                        <div class="input-group mb-3">
                                            <input type="password"
                                                class="form-control"
                                                placeholder="Mot de passe"
                                                wire:model.defer="password"
                                                autocomplete="current-password">

                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-lock"></span>
                                                </div>
                                            </div>
                                        </div>

                                        @error('password')
                                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                                        @enderror


                                        <div class="icheck-primary mb-3">
                                            <input type="checkbox" id="remember" wire:model.defer="remember">
                                            <label for="remember">Se souvenir de moi</label>
                                        </div>


                                        <div class="d-flex justify-content-between align-items-center">

                                            <a href="{{-- route('password.request') --}}"
                                                class="btn btn-outline-secondary btn-sm">
                                                Mot de passe oublié ?
                                            </a>

                                            <button type="submit"
                                                class="btn btn-primary btn-sm text-nowrap"
                                                wire:loading.attr="disabled">

                                                <span wire:loading.remove>
                                                    Se connecter
                                                </span>

                                                <span wire:loading>
                                                    Connexion...
                                                </span>

                                            </button>

                                        </div>

                                    </form>

                                    <hr class="my-4">

                                    <div class="text-center">
                                        <p class="mb-2 text-muted">
                                            Je n'ai pas de compte
                                        </p>

                                        <a href="{{ route('client.register') }}" class="btn btn-outline-primary btn-sm">
                                            S'inscrire
                                        </a>
                                    </div>

                                    <div class="mt-4 text-center">
                                        <a href="{{ url('/') }}" class="text-decoration-none">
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