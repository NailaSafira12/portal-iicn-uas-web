<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteSetting?->institution_name ?? 'Institut Informatika Cerdas Nusantara')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF7FA] text-[#4A1D34] font-sans antialiased overflow-x-hidden flex flex-col min-h-screen">
    <x-navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
