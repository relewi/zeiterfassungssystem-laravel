<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" >
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Zeiterfassung') }}</title>
    

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">


    <div class="min-h-screen flex flex-col">
        
        

        <!-- Optional Header -->
        @isset($header)
            <header class="bg-white shadow mb-12">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-grow pb-16">
            {{ $slot }}
        </main>

        <!-- optional Footer -->
        <footer class="bg-white text-center text-sm text-gray-500 py-4 mt-12">
            © {{ date('Y') }} Zeiterfassung. Alle Rechte vorbehalten.
        </footer>
    </div>

</body>
</html>
