<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Krankmeldung') - Meldungsverwaltung</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-layout">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div style="margin-bottom: 30px;">
                <h2 style="color: #fff; margin: 0; font-size: 18px;">Meldung</h2>
            </div>
            <div class="sidebar-search">
                <input type="text" placeholder="Suchen...">
            </div>
            <nav style="margin-top: 30px; display: flex; flex-direction: column; gap: 12px;">
                <a href="{{ route('krankmeldungen.index') }}" style="color: #fff; text-decoration: none; padding: 10px; border-radius: 6px; transition: all 0.3s; display: block;">📊 Startseite</a>
                <a href="{{ route('krankmeldungen.index') }}" style="color: #fff; text-decoration: none; padding: 10px; border-radius: 6px; transition: all 0.3s; display: block;">📋 Alle Meldungen</a>
                <a href="{{ route('krankmeldungen.create') }}" style="color: #fff; text-decoration: none; padding: 10px; border-radius: 6px; transition: all 0.3s; display: block;">➕ Neue Meldung</a>
            </nav>
        </div>

        <!-- Top Bar -->
        <div style="display: flex; flex-direction: column; flex: 1; height: 100vh; overflow: hidden;">
            <div class="topbar">
                <h1 style="margin: 0; font-size: 20px;">@yield('page_title', 'Krankmeldungsverwaltung')</h1>
                <div>👤 Admin</div>
            </div>

            <!-- Main Content Area -->
            <div class="app-main">
                <div class="module-page">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
