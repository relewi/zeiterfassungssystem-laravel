<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zeiterfassung</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script> tailwind.config = { darkMode: 'class' } </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 flex flex-col min-h-screen overflow-x-hidden">

  <!-- HEADER -->
  <header class="bg-white dark:bg-gray-800 shadow-md w-full p-4 flex justify-between items-center sticky top-0 z-50">
    <button id="mobileToggle" class="md:hidden text-2xl">&#9776;</button>
    <h1 class="text-2xl font-bold text-blue-500">Zeiterfassung</h1>
    <nav class="space-x-4">
      <a href="http://zeiterfassung.io/login" class="text-sm text-gray-700 dark:text-gray-200 hover:text-orange-500">Login</a>
      <a href="http://zeiterfassung.io/register" class="text-sm text-gray-700 dark:text-gray-200 hover:text-orange-500">Registrieren</a>
    </nav>
  </header>

  <!-- PAGE STRUCTURE -->
  <div class="flex flex-1 min-h-0">

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="fixed top-16 bottom-16 left-0 z-40 bg-white dark:bg-gray-800 w-full md:w-64 transform -translate-x-full md:translate-x-0 transition-transform overflow-y-auto shadow-lg">
      <div class="p-4">
        <h2 class="text-lg font-semibold mb-2 text-blue-500">Abteilung</h2>

        <!-- Kategorie Accordion -->
        <div class="mb-2">
          <button class="flex justify-between w-full px-2 py-2 bg-gray-100 dark:bg-gray-700 rounded hover:bg-gray-200 dark:hover:bg-gray-600 category-toggle">
            <span>EDV</span>
            <i class="fas fa-chevron-down transition-transform"></i>
          </button>
          <ul class="mt-1 ml-4 space-y-1 hidden category-list">
            <li><a href="#" class="block text-gray-800 dark:text-gray-100 hover:underline">Teil A1</a></li>
            <li><a href="#" class="block text-gray-800 dark:text-gray-100 hover:underline">Teil A2</a></li>
          </ul>
        </div>

        <div class="mb-2">
          <button class="flex justify-between w-full px-2 py-2 bg-gray-100 dark:bg-gray-700 rounded hover:bg-gray-200 dark:hover:bg-gray-600 category-toggle">
            <span>Schulamt</span>
            <i class="fas fa-chevron-down transition-transform"></i>
          </button>
          <ul class="mt-1 ml-4 space-y-1 hidden category-list">
            <li><a href="#" class="block text-gray-800 dark:text-gray-100 hover:underline">Teil B1</a></li>
            <li><a href="#" class="block text-gray-800 dark:text-gray-100 hover:underline">Teil B2</a></li>
          </ul>
        </div>

        <div class="mb-2">
          <button class="flex justify-between w-full px-2 py-2 bg-gray-100 dark:bg-gray-700 rounded hover:bg-gray-200 dark:hover:bg-gray-600 category-toggle">
            <span>Projekt C</span>
            <i class="fas fa-chevron-down transition-transform"></i>
          </button>
          <ul class="mt-1 ml-4 space-y-1 hidden category-list">
            <li><a href="#" class="block text-gray-800 dark:text-gray-100 hover:underline">Teil C1</a></li>
          </ul>
        </div>
      </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-0 md:ml-64 p-4 overflow-auto mt-16 mb-16">
      <h2 class="text-xl font-bold mb-4">Willkommen zur Zeiterfassung</h2>
      <p class="text-gray-700 dark:text-gray-300">Bitte wähle oben rechts Login aus.<br> Wenn Sie neu sind, klicken Sie bitte auf Registrieren.</p>
    </main>
  </div>

  <!-- FOOTER -->
  <footer class="fixed bottom-0 left-0 w-full bg-white dark:bg-gray-800 text-center py-4 shadow-inner z-50">
    <p class="text-sm text-gray-600 dark:text-gray-400">© 2025 Zeiterfassung. Alle Rechte vorbehalten.</p>
  </footer>

  <!-- SCRIPTS -->
  <script>
    document.getElementById('mobileToggle').addEventListener('click', () => {
      document.getElementById('sidebar').classList.toggle('-translate-x-full');
    });

    document.querySelectorAll('.category-toggle').forEach((btn) => {
      btn.addEventListener('click', () => {
        const list = btn.nextElementSibling;
        list.classList.toggle('hidden');
        btn.querySelector('i').classList.toggle('rotate-180');
      });
    });
  </script>
</body>
</html>
