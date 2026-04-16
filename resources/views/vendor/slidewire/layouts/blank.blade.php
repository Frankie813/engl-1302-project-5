<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Is PHP Dead?</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%238993be'/><text y='0.9em' font-size='62' x='50%25' text-anchor='middle' fill='white' font-family='monospace' font-weight='bold'>PHP</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        html, body {
            margin: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #080d19;
        }
    </style>
</head>
<body>
    {{ $slot }}

    @livewireScripts
</body>
</html>