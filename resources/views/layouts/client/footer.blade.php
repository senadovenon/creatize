    <footer class="classic-footer pt-4 pb-3">
        <div class="container">

            <div class="row text-center text-md-left">

                <div class="col-md-4 mb-3">
                    <h5 class="font-weight-bold">Creatize</h5>
                    <p class="mb-0">
                        Plateforme de mise en relation entre créateurs de contenu et annonceurs.
                        Solution pensée pour structurer les collaborations digitales.
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5 class="font-weight-bold">Accès</h5>
                    <ul class="list-unstyled mb-0">
                        <li><a href="{{ url('/') }}">Accueil</a></li>
                        <li><a href="{{ route('client.login') }}">Connexion</a></li>
                        <li><a href="{{ route('client.register') }}">Inscription</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-3">
                    <h5 class="font-weight-bold">Références</h5>
                    <ul class="list-unstyled mb-0">
                        <li>Email : admin@creatize.com</li>
                        <li>Plateforme : Creatize</li>
                        <li>Année : {{ date('Y') }}</li>
                        <li>Tous droits réservés</li>
                    </ul>
                </div>

            </div>

            <hr style="border-color: rgba(255,255,255,0.12);">

            <div class="text-center">
                <small>
                    © {{ date('Y') }} Creatize — Première plateforme de mise en relation entre créateurs et annonceurs.
                </small>
            </div>

        </div>
    </footer>