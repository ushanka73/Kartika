@extends('layouts.beranda')

@section('title', 'Jadwal Kelas ' . $kela->tingkat . ' ' . $kela->jurusan . ' ' . $kela->nama_kelas)

@section('dashboard')
<main class="flex-1">
    <div class="min-h-screen p-4 md:p-6">
        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('kelas.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">
                    &larr; Kembali ke Data Kelas
                </a>
                <h1 class="mt-1 text-2xl font-bold text-gray-800">
                    Jadwal Kelas {{ $kela->tingkat }} {{ $kela->jurusan }} {{ $kela->nama_kelas }}
                </h1>
                <p class="text-sm text-gray-500">
                    Wali Kelas: {{ $kela->guru?->nama_lengkap ?? '-' }} &middot; Tahun Ajaran: {{ $kela->tahun_ajaran }}
                </p>
            </div>

            <button type="button" onclick="bukaTambahJadwal()"
                    class="rounded-xl bg-rose-600 px-5 py-3 text-sm font-semibold text-white shadow-md hover:bg-rose-700">
                + Tambah Jadwal
            </button>
        </div>

        @if (session('sukses'))
            <div class="mt-5 rounded-xl bg-green-100 p-4 text-sm font-semibold text-green-700">
                {{ session('sukses') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-100 p-4 text-sm text-red-700">
                <p class="font-semibold">Terdapat kesalahan input:</p>
                <ul class="ml-5 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($hariList as $hari)
                <section>
                    <h2 class="mb-3 ml-2 text-lg font-bold text-gray-800">{{ $hari }}</h2>
                    <div class="overflow-x-auto rounded-2xl bg-white p-5 border border-gray-200">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b text-gray-500">
                                    <th class="py-3 pr-4 font-bold">Jam</th>
                                    <th class="py-3 pr-4 font-bold">Mata Pelajaran</th>
                                    <th class="py-3 pr-4 font-bold">Guru</th>
                                    <th class="py-3 pr-4 font-bold">Ruang</th>
                                    <th class="py-3 pr-4 font-bold">Semester</th>
                                    <th class="py-3 text-center font-bold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jadwalPerHari->get($hari, collect()) as $j)
                                    <tr @class(['border-b' => ! $loop->last])>
                                        <td class="py-3 pr-4 whitespace-nowrap">
                                            {{ substr($j->jam_mulai, 0, 5) }} – {{ substr($j->jam_selesai, 0, 5) }}
                                        </td>
                                        <td class="py-3 pr-4 font-medium">{{ $j->mataPelajaran->nama_mapel }}</td>
                                        <td class="py-3 pr-4">{{ $j->guru->nama_lengkap }}</td>
                                        <td class="py-3 pr-4">{{ $j->ruang }}</td>
                                        <td class="py-3 pr-4">{{ $j->semester }}</td>
                                        <td class="py-3">
                                            <div class="flex justify-center gap-2">
                                                <button type="button"
                                                        onclick="bukaEditJadwal({{ Js::from(route('jadwal.update', $j)) }}, {{ Js::from([
                                                            'id_mapel'     => $j->id_mapel,
                                                            'id_guru'      => $j->id_guru,
                                                            'hari'         => $j->hari,
                                                            'jam_mulai'    => substr($j->jam_mulai, 0, 5),
                                                            'jam_selesai'  => substr($j->jam_selesai, 0, 5),
                                                            'ruang'        => $j->ruang,
                                                            'semester'     => $j->semester,
                                                            'tahun_ajaran' => $j->tahun_ajaran,
                                                        ]) }})"
                                                        class="rounded-lg bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-200">
                                                    Edit
                                                </button>
                                                <button type="button"
                                                        onclick="bukaHapusJadwal({{ Js::from(route('jadwal.destroy', $j)) }}, {{ Js::from($j->mataPelajaran->nama_mapel . ' (' . $j->hari . ')') }})"
                                                        class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-200">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-5 text-center text-gray-400">Tidak ada jadwal</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach
        </div>
    </div>
    @include('components.footer')
</main>

{{-- Modal Tambah / Edit Jadwal --}}
<div id="modal-jadwal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="max-h-full w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-xl">
        <h3 id="judul-modal-jadwal" class="mb-4 text-xl font-bold">Tambah Jadwal</h3>

        <form id="form-jadwal" method="POST" action="{{ route('jadwal.store') }}">
            @csrf
            <input type="hidden" name="_method" id="jadwal-method" value="POST">
            <input type="hidden" name="id_kelas" value="{{ $kela->id_kelas }}">
            <input type="hidden" name="mode" id="jadwal-mode" value="{{ old('mode', 'tambah') }}">
            <input type="hidden" name="url_edit" id="jadwal-url-edit" value="{{ old('url_edit') }}">

            <label class="mb-1 block text-sm font-bold">Hari</label>
            <select name="hari" id="jadwal-hari" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                <option value="">-- Pilih hari --</option>
                @foreach ($hariList as $h)
                    <option value="{{ $h }}" @selected(old('hari') === $h)>{{ $h }}</option>
                @endforeach
            </select>

            <label class="mt-4 mb-1 block text-sm font-bold">Mata Pelajaran</label>
            <select name="id_mapel" id="jadwal-id_mapel" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                <option value="">-- Pilih mata pelajaran --</option>
                @foreach ($mapelList as $m)
                    <option value="{{ $m->id_mapel }}" @selected(old('id_mapel') == $m->id_mapel)>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>

            <label class="mt-4 mb-1 block text-sm font-bold">Guru</label>
            <select name="id_guru" id="jadwal-id_guru" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                <option value="">-- Pilih guru --</option>
                @foreach ($guruList as $g)
                    <option value="{{ $g->id_guru }}"
                            data-id-mapel="{{ $g->id_mapel }}"
                            @selected(old('id_guru') == $g->id_guru)>
                        {{ $g->nama_lengkap }} ({{ $g->mataPelajaran?->nama_mapel }})
                    </option>
                @endforeach
            </select>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-sm font-bold">Jam mulai</label>
                    <input type="time" name="jam_mulai" id="jadwal-jam_mulai" value="{{ old('jam_mulai') }}" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold">Jam selesai</label>
                    <input type="time" name="jam_selesai" id="jadwal-jam_selesai" value="{{ old('jam_selesai') }}" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                </div>
            </div>

            <label class="mt-4 mb-1 block text-sm font-bold">Ruang</label>
            <input type="text" name="ruang" id="jadwal-ruang" value="{{ old('ruang') }}" placeholder="mis. R-101" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">

            <div class="mt-4 grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-sm font-bold">Semester</label>
                    <select name="semester" id="jadwal-semester" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                        <option value="Ganjil" @selected(old('semester', 'Ganjil') === 'Ganjil')>Ganjil</option>
                        <option value="Genap" @selected(old('semester') === 'Genap')>Genap</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold">Tahun ajaran</label>
                    <input type="text" name="tahun_ajaran" id="jadwal-tahun_ajaran" value="{{ old('tahun_ajaran', $kela->tahun_ajaran) }}" class="w-full rounded-xl border border-gray-300 px-4 py-2 text-sm">
                </div>
            </div>

            <div class="mt-6 flex gap-2">
                <button type="button" onclick="tutupModalJadwal()" class="flex-1 rounded-full border border-gray-300 py-2.5 text-sm font-bold hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 rounded-full bg-rose-600 py-2.5 text-sm font-bold text-white hover:bg-rose-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus Jadwal --}}
<div id="modal-hapus-jadwal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-xl">
        <h3 class="text-lg font-bold">Hapus jadwal?</h3>
        <p class="mt-1 text-sm text-gray-500">Jadwal <b id="nama-hapus-jadwal"></b> akan dihapus permanen.</p>
        <form id="form-hapus-jadwal" method="POST" action="" class="mt-6 flex gap-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="tutupModalJadwal()" class="flex-1 rounded-full border border-gray-300 py-2.5 text-sm font-bold hover:bg-gray-50">Batal</button>
            <button type="submit" class="flex-1 rounded-full bg-red-600 py-2.5 text-sm font-bold text-white hover:bg-red-700">Hapus</button>
        </form>
    </div>
</div>

<script>
    const kolomJadwal = ['id_mapel', 'id_guru', 'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'semester', 'tahun_ajaran'];

    function filterGuruByMapel(selectedGuruId = null) {
        const mapelId = document.getElementById('jadwal-id_mapel').value;
        const guruSelect = document.getElementById('jadwal-id_guru');

        Array.from(guruSelect.options).forEach(function (opt) {
            if (!opt.value) return;
            const cocok = !mapelId || opt.dataset.idMapel === mapelId;
            opt.hidden = !cocok;
            opt.disabled = !cocok;
        });

        if (selectedGuruId !== null) {
            guruSelect.value = selectedGuruId;
        } else {
            const terpilih = guruSelect.selectedOptions[0];
            if (terpilih && terpilih.hidden) guruSelect.value = '';
        }
    }

    document.getElementById('jadwal-id_mapel').addEventListener('change', function () {
        filterGuruByMapel();
    });

    function tampilkanModalJadwal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
    }

    function tutupModalJadwal() {
        ['modal-jadwal', 'modal-hapus-jadwal'].forEach(function (id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        });
    }

    function isiFormJadwal(judul, url, method, mode, data) {
        document.getElementById('judul-modal-jadwal').innerText = judul;
        document.getElementById('form-jadwal').action = url;
        document.getElementById('jadwal-method').value = method;
        document.getElementById('jadwal-mode').value = mode;
        document.getElementById('jadwal-url-edit').value = (mode === 'edit') ? url : '';

        kolomJadwal.forEach(function (kolom) {
            document.getElementById('jadwal-' + kolom).value = data[kolom] ?? '';
        });

        filterGuruByMapel(data.id_guru ? String(data.id_guru) : '');
        tampilkanModalJadwal('modal-jadwal');
    }

    function bukaTambahJadwal() {
        isiFormJadwal('Tambah Jadwal', {{ Js::from(route('jadwal.store')) }}, 'POST', 'tambah', {
            semester: 'Ganjil',
            tahun_ajaran: {{ Js::from($kela->tahun_ajaran) }},
        });
    }

    function bukaEditJadwal(url, data) {
        isiFormJadwal('Edit Jadwal', url, 'PUT', 'edit', data);
    }

    function bukaHapusJadwal(url, nama) {
        document.getElementById('form-hapus-jadwal').action = url;
        document.getElementById('nama-hapus-jadwal').innerText = nama;
        tampilkanModalJadwal('modal-hapus-jadwal');
    }

    @if ($errors->any())
        if ({{ Js::from(old('mode')) }} === 'edit') {
            document.getElementById('judul-modal-jadwal').innerText = 'Edit Jadwal';
            document.getElementById('form-jadwal').action = {{ Js::from(old('url_edit')) }};
            document.getElementById('jadwal-method').value = 'PUT';
        }
        filterGuruByMapel({{ Js::from((string) old('id_guru', '')) }});
        tampilkanModalJadwal('modal-jadwal');
    @endif
</script>
@endsection
