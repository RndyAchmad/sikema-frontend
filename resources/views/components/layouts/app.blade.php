<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIKEMA FASILKOM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50 antialiased font-sans flex text-gray-800 h-screen overflow-hidden">

    <x-sidebar />

    <div class="flex-1 flex flex-col min-w-0">
        <x-navbar />

        <main class="flex-1 p-8 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

    @yield('scripts')

</body>

</html>