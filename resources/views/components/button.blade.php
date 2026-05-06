@props(['color' => 'blue'])

@switch($color)
    @case('red')
        <button {{ $attributes->merge(['class' => 'rounded px-4 py-2 bg-red-600 hover:bg-red-700 text-white']) }}>
            {{ $slot }}
        </button>
        @break

    @case('yellow')
        <button {{ $attributes->merge(['class' => 'rounded px-4 py-2 bg-yellow-500 hover:bg-yelow-900 text-black']) }}>
            {{ $slot }}
        </button>
        @break

        @case('green')
        <button {{ $attributes->merge(['class' => 'rounded px-4 py-2 bg-green-600 hover:bg-green-900 text-white']) }}>
            {{ $slot }}
        </button>
        @break

    @default
        <button {{ $attributes->merge(['class' => 'rounded px-4 py-2 bg-blue-600 hover:bg-blue-900 text-white']) }}>
            {{ $slot }}
        </button>
@endswitch
