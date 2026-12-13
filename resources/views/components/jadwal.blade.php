<section class="col-span-2 lg:col-span-4">
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-[1.6rem] m-4">Jadwal kamu hari ini</h2>
        <h2 class="text-right text-sm text-neutral-500">{{ $hariIni }}</h2>
    </div>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        @forelse ($jadwalPerHari->get($hariIni, collect()) as $j)
            <div class="flex flex-col rounded-2xl border border-gray-200 p-6">
                <h2>{{ substr($j->jam_mulai, 0, 5) }} – {{ substr($j->jam_selesai, 0, 5) }}</h2>
                <hr class="my-4 border-gray-300">
                <h3 class="py-3 pr-4">Mata Pelajaran: {{ $j->mataPelajaran->nama_mapel }}</h3>
                @if (auth()->user()->role === 'siswa')
                    <h3 class="py-3 pr-4">Guru: {{ $j->guru->nama_lengkap }}</h3>
                @endif
                    <h3 class="py-3 pr-4">Kelas: {{ $j->kelas->tingkat }} {{ $j->kelas->jurusan }} {{$j->kelas->nama_kelas}}</h3>
                    <h3 class="py-3">Ruang: {{ $j->ruang }}</h3>
            </div>
        @empty
            <div class="rounded-2xl border border-gray-200 md:col-span-2 lg:col-span-4">
                <h2 class="text-center text-gray-400 py-6">Kamu tidak ada jadwal hari ini!</h2>
            </div>
        @endforelse
    </div>
</section>
