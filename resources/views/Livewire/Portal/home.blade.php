<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creatize</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --cz-primary: #155dfc;
            --cz-primary-dark: #0b4ad1;
            --cz-secondary: #60a5fa;
            --cz-soft-blue: #eff6ff;
            --cz-bg: #f8fbff;
            --cz-card: rgba(255, 255, 255, 0.82);
            --cz-border: rgba(191, 219, 254, 0.7);
            --cz-text: #0f172a;
            --cz-muted: #64748b;
            --cz-white: #ffffff;
            --cz-shadow: 0 20px 60px rgba(37, 99, 235, 0.12);
            --cz-shadow-soft: 0 10px 30px rgba(37, 99, 235, 0.08);
            --cz-radius: 24px;
            --cz-success: #14b8a6;
            --cz-orange: #f97316;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding-top: 88px;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(96, 165, 250, 0.18), transparent 24%),
                radial-gradient(circle at top right, rgba(37, 99, 235, 0.16), transparent 22%),
                linear-gradient(180deg, #ffffff 0%, #f8fbff 48%, #ffffff 100%);
            color: var(--cz-text);
        }

        .page-shell {
            overflow-x: hidden;
        }

        .main-header-custom {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1100;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(219, 234, 254, 0.9);
            box-shadow: 0 2px 16px rgba(59, 130, 246, 0.07);
        }

        .navbar {
            padding-top: 0.95rem;
            padding-bottom: 0.95rem;
        }

        .brand-wrap {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-title {
            font-size: 2rem;
            font-weight: 900;
            color: var(--cz-text);
            margin: 0;
            letter-spacing: -0.04em;
        }

        .brand-subtitle {
            font-size: 0.88rem;
            color: var(--cz-muted);
            margin: 0;
            font-weight: 500;
        }

        .top-nav-link {
            font-weight: 600;
            color: var(--cz-muted) !important;
            margin-right: 1rem;
            position: relative;
            transition: 0.25s ease;
        }

        .top-nav-link:hover {
            color: var(--cz-text) !important;
        }

        .top-nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -7px;
            width: 0;
            height: 2px;
            background: var(--cz-primary);
            transition: 0.25s ease;
            border-radius: 2px;
        }

        .top-nav-link:hover::after {
            width: 100%;
        }

        .btn-login {
            border: 1px solid transparent;
            color: var(--cz-text);
            background: transparent;
            font-weight: 700;
            padding: 0.7rem 1rem;
            border-radius: 14px;
            transition: 0.25s ease;
        }

        .btn-login:hover {
            background: var(--cz-soft-blue);
            color: var(--cz-primary);
        }

        .btn-register {
            background: var(--cz-primary);
            color: #ffffff !important;
            font-weight: 800;
            padding: 0.82rem 1.25rem;
            border-radius: 16px;
            box-shadow: 0 14px 24px rgba(20, 184, 166, 0.18);
            transition: 0.25s ease;
        }

        .btn-register:hover {
            color: #fff !important;
            transform: translateY(-1px);
            box-shadow: 0 18px 28px rgba(20, 184, 166, 0.24);
        }

        .hero-section {
            padding: 6.8rem 0 4.8rem;
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0.7rem 1.25rem;
            border-radius: 999px;
            background: var(--cz-primary);
            border: 1px solid rgba(20, 184, 166, 0.14);
            color: white;
            font-size: 0.98rem;
            font-weight: 700;
            margin-bottom: 1.6rem;
            box-shadow: var(--cz-shadow-soft);
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 0.98;
            letter-spacing: -0.07em;
            color: var(--cz-text);
            margin-bottom: 1.5rem;
            max-width: 980px;
        }

        .hero-title .accent {
            color: var(--cz-success);
        }

        .hero-title .accent-orange {
            color: var(--cz-orange);
        }

        .hero-text {
            font-size: 1.18rem;
            line-height: 1.75;
            color: var(--cz-muted);
            max-width: 980px;
            margin: 0 auto 2rem;
        }

        .hero-center {
            text-align: center;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 2.2rem;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--cz-primary);
            color: #fff !important;
            border-radius: 18px;
            padding: 1.05rem 1.7rem;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 16px 30px rgba(20, 184, 166, 0.2);
            transition: 0.25s ease;
        }

        .btn-hero-primary:hover {
            color: #fff !important;
            transform: translateY(-2px);
        }

        .btn-hero-outline {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.76);
            color: var(--cz-text) !important;
            border: 1px solid rgba(226, 232, 240, 1);
            border-radius: 18px;
            padding: 1.05rem 1.7rem;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: var(--cz-shadow-soft);
            transition: 0.25s ease;
        }

        .btn-hero-outline:hover {
            color: var(--cz-primary) !important;
            transform: translateY(-2px);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 2.3rem;
        }

        .hero-stat {
            min-width: 190px;
            padding: 1rem 1.2rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(219, 234, 254, 0.95);
            box-shadow: var(--cz-shadow-soft);
            text-align: left;
        }

        .hero-stat strong {
            display: block;
            font-size: 1.15rem;
            color: var(--cz-primary);
            font-weight: 800;
        }

        .hero-stat span {
            display: block;
            margin-top: 0.25rem;
            font-size: 0.94rem;
            color: var(--cz-muted);
        }

        .section-block {
            padding: 1.7rem 0;
            position: relative;
        }

        .section-soft {
            background:
                linear-gradient(180deg, rgba(239, 246, 255, 0.65) 0%, rgba(255, 255, 255, 0.92) 100%);
        }

        .section-kicker {
            color: var(--cz-primary);
            font-size: 0.92rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.8rem;
        }

        .section-title {
            font-size: 2.6rem;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.04em;
            color: var(--cz-text);
            margin-bottom: 1rem;
        }

        .section-text {
            color: var(--cz-muted);
            font-size: 1.05rem;
            line-height: 1.95;
        }

        .mini-card,
        .feature-card,
        .faq-card,
        .step-card,
        .testimonial-card {
            background: var(--cz-card);
            border: 1px solid var(--cz-border);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: var(--cz-radius);
            padding: 1.7rem;
            height: 100%;
            box-shadow: var(--cz-shadow-soft);
        }

        .mini-card h4,
        .feature-card h5,
        .faq-card h5,
        .step-card h5,
        .testimonial-card h5 {
            font-weight: 800;
            color: var(--cz-text);
            margin-bottom: 0.85rem;
        }

        .mini-card p,
        .feature-card p,
        .faq-card p,
        .step-card p,
        .testimonial-card p,
        .mini-card li {
            color: var(--cz-muted);
            line-height: 1.85;
            margin-bottom: 0;
        }

        .feature-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-card:hover,
        .mini-card:hover,
        .faq-card:hover,
        .step-card:hover,
        .testimonial-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(37, 99, 235, 0.12);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
            color: var(--cz-primary);
            font-size: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .step-number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--cz-primary) 0%, var(--cz-secondary) 100%);
            color: #fff;
            font-weight: 800;
            margin-bottom: 1rem;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.18);
        }

        .cta-panel {
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.12), transparent 25%),
                linear-gradient(135deg, #155dfc 0%, #2563eb 45%, #0f3fc7 100%);
            border-radius: 32px;
            padding: 3.4rem 2.2rem;
            text-align: center;
            color: #fff;
            box-shadow: 0 24px 60px rgba(37, 99, 235, 0.22);
            overflow: hidden;
            position: relative;
        }

        .cta-panel::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            top: -80px;
            right: -60px;
        }

        .cta-panel h2 {
            font-size: 2.35rem;
            font-weight: 900;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .cta-panel p {
            max-width: 760px;
            margin: 0 auto 1.6rem;
            color: rgba(255, 255, 255, 0.92);
            line-height: 1.95;
            font-size: 1.05rem;
            position: relative;
            z-index: 1;
        }

        .btn-cta-light {
            background: #fff;
            color: var(--cz-primary);
            border: none;
            border-radius: 14px;
            padding: 0.95rem 1.35rem;
            font-weight: 800;
        }

        .btn-cta-light:hover {
            color: var(--cz-primary);
            background: #eff6ff;
        }

        .btn-cta-outline {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 14px;
            padding: 0.95rem 1.35rem;
            font-weight: 800;
        }

        .btn-cta-outline:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        @media (max-width: 1199.98px) {
            .hero-title {
                font-size: 3.4rem;
            }
        }

        @media (max-width: 991.98px) {
            .hero-title {
                font-size: 2.7rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .hero-section {
                padding: 4.5rem 0 3.2rem;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding-top: 80px;
            }

            .hero-title {
                font-size: 2.15rem;
            }

            .hero-stats {
                flex-direction: column;
                gap: 12px;
            }

            .hero-stat {
                width: 100%;
            }

            .hero-actions {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="page-shell">

        {{-- MENU --}}
        <nav class="navbar navbar-expand-lg navbar-light main-header-custom">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <div class="brand-wrap">
                        <p class="brand-title">Creatize</p>
                        {{-- <p class="brand-subtitle">Visibilité sponsorisée sur Facebook</p> --}}
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link top-nav-link" href="#apropos">A propos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link top-nav-link" href="#services">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link top-nav-link" href="#faq">FAQ</a>
                        </li>
                    </ul>

                    <ul class="navbar-nav align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link btn-login" href="{{ route('client.login') }}">Connexion</a>
                        </li>
                        <li class="nav-item ml-2">
                            <a class="nav-link btn-register" href="{{ route('client.register') }}">S'inscrire</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- HERO --}}
        <section class="hero-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 hero-center">
                        <span class="hero-badge">
                            La marketplace des créateurs africains
                        </span>

                        <h1 class="hero-title">
                            Connectez <span class="text-primary">créateurs</span> et
                            <span class="accent-orange">annonceurs</span>
                        </h1>

                        <p class="hero-text">
                            Creatize facilite la mise en relation entre créateurs de contenu africains et annonceurs.
                            Monétisez votre audience ou trouvez les meilleurs influenceurs pour vos campagnes.
                        </p>

                        <div class="hero-actions">
                            <a href="{{ route('client.register') }}" class="btn-hero-primary">
                                <i class="fas fa-user-plus"></i>
                                Je suis créateur
                                <i class="fas fa-arrow-right"></i>
                            </a>

                            <a href="{{ route('client.login') }}" class="btn-hero-outline">
                                <i class="fas fa-bullhorn"></i>
                                Je suis annonceur
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="hero-stats">
                            <div class="hero-stat">
                                <strong>Facebook</strong>
                                <span>Canal principal</span>
                            </div>
                            <div class="hero-stat">
                                <strong>Afrique francophone</strong>
                                <span>Marché visé</span>
                            </div>
                            {{-- <div class="hero-stat">
                                <strong>Posts sponsorisés</strong>
                                <span>Format de diffusion</span>
                            </div> --}}
                            <div class="hero-stat">
                                <strong>Audience</strong>
                                <span>Pages Facebook ciblées</span>
                            </div>
                            <div class="hero-stat">
                                <strong>Objectif</strong>
                                <span>Plus de visibilité</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- A PROPOS --}}
        <section id="apropos" class="section-block">
            <div class="container">
                <div class="text-center mb-5">
                    <div class="section-kicker">A propos</div>
                    <h2 class="section-title">
                        Une plateforme conçue pour simplifier la visibilité sponsorisée sur Facebook
                    </h2>
                    <p class="section-text mb-0">
                        Nous avons créé une plateforme dans laquelle des éditeurs de pages Facebook
                        diffusent via des posts sponsorisés les offres, services et messages
                        des personnes physiques et morales en quête de visibilité.
                    </p>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="mini-card h-100">
                            <h4>Avant Creatize</h4>
                            <ul class="pl-3 mb-0">
                                <li>Les recherches de pages Facebook se font manuellement.</li>
                                <li>Les échanges sont dispersés entre WhatsApp, appels et Messenger.</li>
                                <li>Les collaborations manquent souvent de cadre structuré.</li>
                                <li>Les campagnes sont difficiles à piloter dans la durée.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="mini-card h-100">
                            <h4>Avec Creatize</h4>
                            <ul class="pl-3 mb-0">
                                <li>Les propriétaires de pages Facebook sont réunis dans un même espace.</li>
                                <li>Les annonceurs publient clairement leurs besoins de visibilité.</li>
                                <li>Les candidatures et échanges sont centralisés.</li>
                                <li>La visibilité sponsorisée devient plus simple et plus professionnelle.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SERVICES --}}
        <section id="services" class="section-block section-soft">
            <div class="container">
                <div class="text-center mb-5">
                    <div class="section-kicker">Services</div>
                    <h2 class="section-title">
                        Tout ce qu’il faut pour connecter les annonceurs et les propriétaires de pages Facebook
                    </h2>
                    <p class="section-text mb-0">
                        Une approche simple, moderne et pensée pour la mise en relation.
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <h5>Publication de besoins</h5>
                            <p>
                                Les annonceurs publient leurs campagnes ou demandes de visibilité
                                depuis leur espace.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5>Catalogue de pages</h5>
                            <p>
                                Les propriétaires de pages présentent leur audience, leur thème et leur potentiel de diffusion.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <h5>Candidatures simplifiées</h5>
                            <p>
                                Les éditeurs de pages ou créateurs peuvent se positionner rapidement sur les opportunités publiées.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h5>Collaboration structurée</h5>
                            <p>
                                Les échanges sont mieux organisés, avec un suivi plus clair des décisions et des actions.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h5>Validation des profils</h5>
                            <p>
                                Les comptes peuvent être contrôlés et validés afin de maintenir la qualité de la plateforme.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5>Visibilité plus efficace</h5>
                            <p>
                                Creatize aide les particuliers, entreprises et institutions à mieux exploiter Facebook.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FONCTIONNEMENT --}}
        <section class="section-block">
            <div class="container">
                <div class="text-center mb-5">
                    <div class="section-kicker">Fonctionnement</div>
                    <h2 class="section-title">Une progression simple en quatre étapes</h2>
                    <p class="section-text mb-0">
                        La plateforme structure la relation entre les deux parties.
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="step-card">
                            <div class="step-number">1</div>
                            <h5>Inscription</h5>
                            <p>
                                Le propriétaire de page ou l’annonceur crée son compte et complète son profil.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="step-card">
                            <div class="step-number">2</div>
                            <h5>Publication</h5>
                            <p>
                                L’annonceur publie son besoin de visibilité ou consulte les opportunités disponibles.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="step-card">
                            <div class="step-number">3</div>
                            <h5>Sélection</h5>
                            <p>
                                Les candidatures sont analysées et les profils les plus adaptés sont retenus.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="step-card">
                            <div class="step-number">4</div>
                            <h5>Diffusion sponsorisée</h5>
                            <p>
                                Les publications sont relayées sur les pages Facebook sélectionnées.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- TEMOIGNAGES / PREUVE --}}
        <section class="section-block section-soft">
            <div class="container">
                <div class="text-center mb-5">
                    <div class="section-kicker">Pourquoi choisir Creatize</div>
                    <h2 class="section-title">Une approche plus claire, plus rapide et plus professionnelle</h2>
                    <p class="section-text mb-0">
                        Pensée pour le marché africain francophone et les usages réels de Facebook.
                    </p>
                </div>

                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div class="testimonial-card">
                            <h5>Pour les annonceurs</h5>
                            <p>
                                Trouvez plus facilement les bons relais de visibilité au lieu de rechercher page par page.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="testimonial-card">
                            <h5>Pour les propriétaires de pages</h5>
                            <p>
                                Valorisez votre audience et accédez à des demandes de publications sponsorisées.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="testimonial-card">
                            <h5>Pour l’écosystème</h5>
                            <p>
                                Professionnalisez la visibilité Facebook avec une plateforme mieux structurée.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="section-block">
            <div class="container">
                <div class="text-center mb-5">
                    <div class="section-kicker">FAQ</div>
                    <h2 class="section-title">Les réponses aux premières questions</h2>
                    <p class="section-text mb-0">
                        L’essentiel pour commencer sur Creatize.
                    </p>
                </div>

                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div class="faq-card">
                            <h5>À qui s’adresse Creatize ?</h5>
                            <p>
                                À toute personne physique ou morale souhaitant gagner en visibilité sur Facebook,
                                ainsi qu’aux propriétaires de pages Facebook.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="faq-card">
                            <h5>Quel est le rôle des propriétaires de pages ?</h5>
                            <p>
                                Ils diffusent via des posts sponsorisés les messages, services ou produits des annonceurs.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="faq-card">
                            <h5>Comment commencer ?</h5>
                            <p>
                                Il suffit de créer un compte, compléter son profil et rejoindre l’espace adapté à son rôle.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA FINAL --}}
        <section class="section-block">
            <div class="container">
                <div class="cta-panel">
                    <h2>Rejoignez Creatize dès maintenant</h2>
                    <p>
                        Que vous soyez propriétaire de page Facebook ou en quête de visibilité,
                        la plateforme vous aide à structurer vos collaborations sponsorisées.
                    </p>

                    <div class="d-flex justify-content-center flex-wrap" style="gap: 12px; position: relative; z-index: 1;">
                        <a href="{{ route('client.register') }}" class="btn btn-cta-light btn-lg">
                            Créer un compte
                        </a>

                        <a href="{{ route('client.login') }}" class="btn btn-cta-outline btn-lg">
                            Se connecter
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        @include('layouts.client.footer')

        <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>

</html>
