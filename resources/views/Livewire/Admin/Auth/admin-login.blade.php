<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}"><b>Creatize</b> Admin</a>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Connectez-vous pour continuer</p>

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
                @error('email') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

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
                @error('password') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

                {{-- Se souvenir de moi --}}
                <div class="icheck-primary mb-3">
                    <input type="checkbox" id="remember" wire:model.defer="remember">
                    <label for="remember">Se souvenir de moi</label>
                </div>

                {{-- Boutons --}}
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{-- route('password.request') --}}"
                       class="btn btn-outline-secondary btn-sm">
                        Mot de passe oublié ?
                    </a>

                    <button type="submit"
                            class="btn btn-primary btn-sm text-nowrap"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Se connecter</span>
                        <span wire:loading>Connexion...</span>
                    </button>
                </div>
            </form>

            <div class="mt-3">
                <a href="{{ url('/') }}">Retour au site</a>
            </div>
        </div>
    </div>
</div>