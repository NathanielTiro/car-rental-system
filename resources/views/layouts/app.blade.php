<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Car Rental')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Tailwind CDN (quick dev) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <div class="container mx-auto p-4">
        @yield('content')
    </div>
</body>
</html>
