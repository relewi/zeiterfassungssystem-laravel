<!DOCTYPE html>
<html lang="de" >

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md hidden md:block">
            <div class="p-4 text-xl font-bold border-b">Kategorien</div>
            <ul class="p-4 space-y-2">
                <li><a href="#" class="block p-2 rounded hover:bg-gray-100">Kategorie 1</a></li>
                <li><a href="#" class="block p-2 rounded hover:bg-gray-100">Kategorie 2</a></li>
                <li><a href="#" class="block p-2 rounded hover:bg-gray-100">Kategorie 3</a></li>
            </ul>
        </aside>
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="/" class="text-lg font-semibold">Startseite</a>
                    <a href="/edit" class="text-lg font-semibold">Edit</a>
                    <a href="/create" class="text-lg font-semibold">Person hinzufügen</a>
                </div>

                <x-breadcrumb :title="$pageTitle" />

                <div class="flex items-center space-x-4">
                    <form action="/search" method="GET" class="relative">
                        <input type="text" name="q" placeholder="Suche..."
                            class="border rounded-full pl-4 pr-10 py-1 focus:outline-none focus:ring w-48">
                        <button type="submit" class="absolute right-2 top-1 text-gray-500">
                            🔍
                        </button>
                    </form>
                    <a href="/login" class="text-sm text-gray-600 hover:text-black">Login</a>

                    <!-- Profile Dropdown -->
                    <div class="relative group">
                        <button class="focus:outline-none">
                            <img src="https://via.placeholder.com/32" class="rounded-full" alt="Profil">
                        </button>
                        <div
                            class="absolute right-0 mt-2 w-48 bg-white border rounded shadow-md hidden group-hover:block">
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Einstellungen</a>
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Abmelden</a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-4 flex-1 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

</body>

</html>