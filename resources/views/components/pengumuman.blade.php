<section class="flex flex-col col-span-1 md:col-span-2 lg:col-span-3">
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-[1.6rem] m-4">Pengumuman</h2>
        <h2 class="text-right text-sm text-neutral-500">Jangan sampai ketinggalan info yaa!</h2>
    </div>
    <div class="flex-1 rounded-2xl bg-white p-6 shadow-md border border-gray-200">
        <ul class="space-y-4">
            @foreach ($pengumuman as $item)
                <li class="border-l-4 border-rose-600 pl-3 transition-all duration-300 ease-out hover:border-l-8">
                    <p class="font-bold">{{ $item->judul }}</p>
                    <p class="text-sm text-gray-500">{{ $item->isi }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
