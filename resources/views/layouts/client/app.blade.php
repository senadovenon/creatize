<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') . ' - Client' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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

<body class="layout-top-nav" style="background:#eef2f5; min-height:100vh; margin:0;">

    <div class="wrapper d-flex flex-column" style="min-height:100vh;">

        {{-- NAVBAR --}}
        @include('layouts.client.navbar')

        {{-- CONTENU --}}
        <div class="content-wrapper flex-fill" style="margin-left:0; background:transparent;">
            {{ $slot }}
        </div>

        {{-- FOOTER --}}
        @include('layouts.client.footer')

    </div>

    @livewireScripts
</body>

</html>