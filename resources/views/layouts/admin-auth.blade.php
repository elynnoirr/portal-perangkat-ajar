<!DOCTYPE html>
<html lang="id" class="h-full bg-surface-container-low">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login Administrator | Portal UPB' }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center font-body text-on-surface">
    <div class="max-w-md w-full mx-4">
        {{ $slot }}
    </div>
</body>
</html>
