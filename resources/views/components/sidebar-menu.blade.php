<nav class="px-1 pb-1 flex-1 flex flex-col justify-between" aria-label="Menu utama">
    <ul class="space-y-1 font-bold">
        @foreach ($menu as $item)
            <li>
                <a href="{{ $item['href'] }}"
                    @class([
                        'block rounded-full px-4 py-3 transition-colors duration-150',
                        'bg-white text-rose-600' => request()->routeIs($item['active']),
                        'hover:bg-rose-700' => !request()->routeIs($item['active']),
                    ])>

                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('profile') }}"
        @class([
            'block rounded-full px-4 py-3 text-center font-bold transition-colors duration-150',
            'bg-white text-rose-600' => request()->routeIs('profile'),
            'border border-white/40 hover:bg-rose-700' => !request()->routeIs('profile'),
        ])>
        Profile
    </a>
</nav>
