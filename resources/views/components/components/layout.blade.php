<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokémon App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-components.navbar />
    <main class="container mt-4">
        {{ $slot }}
    </main>
</body>
</html>
