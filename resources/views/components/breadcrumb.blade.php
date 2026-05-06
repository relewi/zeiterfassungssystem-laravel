@props(['title' => ''])

<nav class="text-sm text-gray-600" aria-label="Breadcrumb">
    <ol class="list-reset flex items-center space-x-2">
        <li>
            <a href="{{ url('/') }}" class="text-blue-600 hover:underline">Zeiterfassung.io</a>
        </li>
        <li><span class="mx-2">/</span></li>
        <li class="text-gray-800">
            {{ $title }}
        </li>
    </ol>
</nav>
