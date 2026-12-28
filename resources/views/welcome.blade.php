<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body {
                    font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
                    background-color: #fdfdfc;
                    color: #1b1b18;
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 2rem;
                }
                .card {
                    max-width: 640px;
                    width: 100%;
                    background: #ffffff;
                    border: 1px solid #e3e3e0;
                    border-radius: 8px;
                    padding: 3rem;
                    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
                }
                .badge {
                    display: inline-block;
                    font-size: 0.75rem;
                    font-weight: 500;
                    color: #f53003;
                    background: #fff2f2;
                    padding: 0.25rem 0.625rem;
                    border-radius: 9999px;
                    margin-bottom: 1rem;
                }
                h1 {
                    font-size: 2rem;
                    font-weight: 600;
                    letter-spacing: -0.02em;
                    margin-bottom: 0.75rem;
                }
                p {
                    color: #706f6c;
                    line-height: 1.6;
                    margin-bottom: 1.5rem;
                }
                .links {
                    display: flex;
                    gap: 1rem;
                    flex-wrap: wrap;
                }
                a {
                    display: inline-block;
                    padding: 0.5rem 1rem;
                    font-size: 0.875rem;
                    font-weight: 500;
                    border-radius: 6px;
                    text-decoration: none;
                    border: 1px solid #1b1b18;
                    background: #1b1b18;
                    color: #ffffff;
                }
                a.secondary {
                    background: transparent;
                    color: #1b1b18;
                    border-color: #e3e3e0;
                }
                @media (prefers-color-scheme: dark) {
                    body { background-color: #0a0a0a; color: #ededec; }
                    .card { background: #161615; border-color: #3e3e3a; }
                    .badge { background: #1d0002; color: #ff4433; }
                    p { color: #a1a09a; }
                    a { background: #eeeeec; color: #1c1c1a; border-color: #eeeeec; }
                    a.secondary { background: transparent; color: #ededec; border-color: #3e3e3a; }
                }
            </style>
        @endif
    </head>
    <body>
        <main class="card">
            <span class="badge">Laravel {{ app()->version() }}</span>
            <h1>Let's get started</h1>
            <p>
                Your fresh Laravel application is ready. Build something amazing starting from
                <code>routes/web.php</code> and <code>resources/views/welcome.blade.php</code>.
            </p>
            <div class="links">
                <a href="https://laravel.com/docs" target="_blank" rel="noopener">Documentation</a>
                <a href="https://laracasts.com" target="_blank" rel="noopener" class="secondary">Laracasts</a>
            </div>
        </main>
    </body>
</html>
