<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        <style>
            *, *::before, *::after { box-sizing: border-box; }
            body { font-family: 'Figtree', sans-serif; background: #f8f9fa; color: #333; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
            .container { text-align: center; padding: 2rem; }
            h1 { font-size: 3rem; font-weight: 600; color: #e74c3c; margin-bottom: 1rem; }
            p { font-size: 1.2rem; color: #666; }
            a { color: #e74c3c; text-decoration: none; }
            a:hover { text-decoration: underline; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Laravel</h1>
            <p>Welcome to your Laravel application.</p>
            <p><a href="https://laravel.com/docs">Documentation</a></p>
        </div>
    </body>
</html>
