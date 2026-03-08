<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creatize</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-header-custom {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .brand-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 0.95rem;
            color: #6c757d;
            margin: 0;
        }

        .hero-section {
            position: relative;
            min-height: 520px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)),
                url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1400&q=80');
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .hero-content {
            max-width: 760px;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .hero-text {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .section-text {
            color: #6c757d;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .feature-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            height: 100%;
            transition: 0.2s ease-in-out;
        }

        .feature-card:hover {
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .feature-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .classic-footer {
            background: #1f2937;
            color: #e5e7eb;
        }

        .classic-footer a {
            color: #ffffff;
            text-decoration: none;
        }

        .classic-footer a:hover {
            text-decoration: underline;
        }

        .top-nav-link {
            font-weight: 500;
            color: #374151 !important;
        }

        .top-nav-link:hover {
            color: #0d6efd !important;
        }
    </style>
</head>

<body>
    <div>
        {{-- Header / Menu horizontal --}}
        <nav class="navbar navbar-expand-lg navbar-light main-header-custom">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <div>
                        <p class="brand-title">Creatize</p>
                        <p class="brand-subtitle">Créateurs & annonceurs</p>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ml-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link top-nav-link" href="{{ url('/') }}">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link top-nav-link" href="{{ route('client.login') }}">Connexion</a>
                        </li>
                        <li class="nav-item ml-lg-2">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('client.register') }}">
                                S'inscrire
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">
                        Creatize, la première plateforme de mise en relation entre créateurs de contenu et annonceurs.
                    </h1>

                    <p class="hero-text">
                        Creatize facilite la collaboration entre les marques, entreprises et annonceurs d’une part,
                        et les créateurs de contenu d’autre part. La plateforme permet de publier des campagnes,
                        recevoir des candidatures ciblées, valider les profils et structurer les collaborations
                        dans un cadre simple, moderne et professionnel.
                    </p>

                    <div class="d-flex flex-wrap" style="gap: 12px;">
                        <a href="{{ route('client.login') }}" class="btn btn-primary btn-lg">
                            Se connecter
                        </a>

                        <a href="{{ route('client.register') }}" class="btn btn-outline-light btn-lg">
                            S'inscrire
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Présentation --}}
        <section class="py-5 bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="section-title">Une plateforme pensée pour structurer les collaborations digitales</h2>
                        <p class="section-text">
                            Creatize a été conçue pour répondre à un besoin concret : offrir un espace unique où
                            les annonceurs peuvent trouver des créateurs qualifiés, publier leurs campagnes et
                            suivre les candidatures, tandis que les créateurs peuvent valoriser leur profil,
                            découvrir des opportunités et postuler facilement.
                        </p>
                        <p class="section-text mb-0">
                            L’objectif est de professionnaliser la relation entre les deux parties, tout en donnant
                            à l’administrateur une vision claire de l’activité, de la validation des comptes et de la
                            modération des contenus.
                        </p>
                    </div>

                    <div class="col-lg-6">
                        <img
                            src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80"
                            alt="Creatize plateforme"
                            class="img-fluid rounded shadow-sm">
                    </div>
                </div>
            </div>
        </section>

        {{-- Fonctionnalités --}}
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title">Fonctionnalités principales</h2>
                    <p class="section-text mb-0">
                        Une solution claire, accessible et orientée résultats.
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card feature-card">
                            <div class="card-body">
                                <div class="feature-icon bg-primary text-white">
                                    <i class="fas fa-user-edit"></i>
                                </div>
                                <h5>Profils créateurs et annonceurs</h5>
                                <p class="text-muted mb-0">
                                    Chaque utilisateur dispose d’un espace adapté à son rôle avec des informations
                                    structurées et faciles à exploiter.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card feature-card">
                            <div class="card-body">
                                <div class="feature-icon bg-success text-white">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <h5>Publication de campagnes</h5>
                                <p class="text-muted mb-0">
                                    Les annonceurs peuvent créer et gérer leurs campagnes marketing avec des critères
                                    adaptés à leurs besoins.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card feature-card">
                            <div class="card-body">
                                <div class="feature-icon bg-info text-white">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <h5>Candidatures simplifiées</h5>
                                <p class="text-muted mb-0">
                                    Les créateurs consultent les opportunités disponibles et envoient leurs candidatures
                                    en quelques clics.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card feature-card">
                            <div class="card-body">
                                <div class="feature-icon bg-warning text-white">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h5>Validation des comptes</h5>
                                <p class="text-muted mb-0">
                                    Les inscriptions peuvent être soumises à validation afin d’assurer la qualité
                                    et la fiabilité des profils.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card feature-card">
                            <div class="card-body">
                                <div class="feature-icon bg-danger text-white">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <h5>Suivi et pilotage</h5>
                                <p class="text-muted mb-0">
                                    L’espace administrateur permet de superviser les utilisateurs, les contenus,
                                    les campagnes et l’activité générale.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card feature-card">
                            <div class="card-body">
                                <div class="feature-icon bg-secondary text-white">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <h5>Mise en relation professionnelle</h5>
                                <p class="text-muted mb-0">
                                    Creatize ambitionne de devenir la référence pour des collaborations plus
                                    transparentes, mieux organisées et plus performantes.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Appel à l'action --}}
        <section class="py-5 bg-white">
            <div class="container text-center">
                <h2 class="section-title">Rejoignez Creatize</h2>
                <p class="section-text mb-4">
                    Créez votre compte, soumettez votre demande d’accès et rejoignez l’écosystème
                    Creatize en tant que créateur ou annonceur.
                </p>

                <div class="d-flex justify-content-center flex-wrap" style="gap: 12px;">
                    <a href="{{ route('client.register') }}" class="btn btn-primary btn-lg">
                        Créer un compte
                    </a>

                    <a href="{{ route('client.login') }}" class="btn btn-outline-primary btn-lg">
                        Accéder à mon espace
                    </a>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        @include('layouts.client.footer')

        <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</div>

</html>