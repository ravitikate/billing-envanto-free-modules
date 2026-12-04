<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Vertscend CRM setup</title>
    <style>
        body { background: #f4f6f9; color: #252a34; font: 15px/1.5 Arial, sans-serif; margin: 0; }
        main { background: #fff; border-radius: 8px; box-shadow: 0 8px 32px #1f29331a; margin: 7vh auto; max-width: 720px; padding: 32px; }
        header { align-items: center; border-bottom: 1px solid #e8ebef; display: flex; gap: 16px; padding-bottom: 20px; }
        header img { max-height: 48px; max-width: 190px; }
        h1 { font-size: 24px; margin: 0; }
        h2 { font-size: 19px; margin-top: 26px; }
        .steps, .checks { list-style: none; margin: 20px 0; padding: 0; }
        .steps { color: #687386; display: flex; flex-wrap: wrap; gap: 12px; }
        .checks li { border-bottom: 1px solid #edf0f3; padding: 10px 0; }
        .ok { color: #16834a; } .fail { color: #bd2b34; }
        .field { margin: 16px 0; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input { border: 1px solid #cbd2dc; border-radius: 4px; box-sizing: border-box; font: inherit; padding: 10px; width: 100%; }
        button, .button { background: #3156a6; border: 0; border-radius: 4px; color: #fff; cursor: pointer; display: inline-block; font: inherit; padding: 10px 18px; text-decoration: none; }
        .errors { background: #fff2f0; border: 1px solid #ffd1cc; border-radius: 4px; color: #9e2522; margin: 16px 0; padding: 12px 16px; }
        .actions { margin-top: 24px; }
        @media (max-width: 600px) { main { margin: 0; min-height: 100vh; padding: 22px; } }
    </style>
</head>
<body>
<main>
    <header>
        <img src="{{ asset('img/vertscend-logo.svg') }}" alt="Vertscend CRM">
        <h1>@yield('title')</h1>
    </header>
    <ol class="steps">
        <li>Welcome</li><li>Requirements</li><li>Permissions</li><li>Database</li>
    </ol>
    @if ($errors->any())
        <div class="errors" role="alert">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
