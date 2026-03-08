<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Creatize' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="hold-transition layout-top-nav" style="background:#eef2f5;">
    <div class="wrapper">
        <div class="content-wrapper" style="background:transparent;">
            <div class="content">
               {{ $slot }}
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>