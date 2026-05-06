<!DOCTYPE html>
@props(['pageTitle' => 'Zeiterfassung'])

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Zeiterfassung</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>

<body
    class="font-sans antialiased bg-gray-100 text-gray-900 dark:text-gray-100 flex flex-col min-h-screen">

    @props(['pageTitle' => 'Zeiterfassung', 'title' => ''])

<header class="bg-white shadow p-4 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Haupttitel für die Seiten -->
        <span class="block text-2xl font-bold text-blue-600">
            {{ $pageTitle }}
        </span>

        <!-- Breadcrumb darunter -->
        <nav class="mt-1 text-sm text-gray-600" aria-label="Breadcrumb">
            <ol class="list-reset flex items-center space-x-2">
                <li>
                    <a href="{{ url('/') }}" class="text-blue-600 hover:underline">Start</a>
                </li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-800">
                    {{ $title }}
                </li>
            </ol>
        </nav>

    </div>
</header>




    <main class="flex-grow overflow-auto flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-full sm:max-w-md md:max-w-lg lg:max-w-xl px-4">
            {{ $slot }}
        </div>
    </main>

    <footer class="bg-white text-center text-sm text-gray-500 dark:text-gray-400 py-4 mt-auto w-full">
        © {{ date('Y') }} Zeiterfassung. Alle Rechte vorbehalten.
    </footer>

</body>

</html>