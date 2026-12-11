
@extends('layouts.beranda')

@section('title', 'Data Kelas')

@section('dashboard')
<div class="min-h-screen p-4 md:p-6">
    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[1.6rem] ml-4 text-gray-800">Data Kelas</h1>
            <p class="text-sm text-[1.6rem] ml-4 text-gray-500 mt-1">
                Kelola data kelas dan wali kelas.
            </p>
        </div>

        <button type="button" onclick="openCreateModal()" class="px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-semibold">
            + Tambah Data Kelas
        </button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-100 text-green-700 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 bg-red-100 text-red-700 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-100 text-red-700 rounded-xl">
            <p class="font-semibold mb-2">Terjadi kesalahan:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-md">
        <div class="border-b p-4">
            <form action="{{ route('kelas.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tingkat, jurusan, atau tahun ajaran..." class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:outline-none">

                <button type="submit" class="rounded-xl bg-gray-800 px-6 py-3 font-semibold text-white hover:bg-gray-700">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('kelas.index') }}" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-rose-50 text-gray-700">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kelas</th>
                        <th class="px-5 py-4">Wali Kelas</th>
                        <th class="px-5 py-4">Tahun Ajaran</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($kelas as $index => $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4">
                                {{ $kelas->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $item->tingkat }}
                                {{ $item->jurusan }}
                                {{ $item->nama_kelas }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $item->guru?->nama_lengkap ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $item->tahun_ajaran }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('kelas.show', $item->id_kelas) }}"
                                    class="px-3 py-2 bg-rose-100 hover:bg-rose-200 text-rose-700 rounded-lg font-medium">
                                        Jadwal ({{ $item->jadwals_count ?? 0 }})
                                    </a>

                                    <button type="button"
                                            onclick="openEditModal(this)"
                                            data-url="{{ route('kelas.update', $item->id_kelas) }}"
                                            data-wali-kelas="{{ $item->wali_kelas }}"
                                            data-tingkat="{{ $item->tingkat }}"
                                            data-jurusan="{{ $item->jurusan }}"
                                            data-tahun-ajaran="{{ $item->tahun_ajaran }}"
                                            class="px-3 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg">
                                        Edit
                                    </button>

                                    <button type="button"
                                            onclick="openDeleteModal(
                                                '{{ route('kelas.destroy', $item->id_kelas) }}',
                                                @js($item->tingkat . ' ' . $item->jurusan)
                                            )"
                                            class="px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg">
                                        Hapus
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-100">
            {{ $kelas->links() }}
        </div>
    </div>
</div>

<div id="kelasModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-2xl w-full max-w-xl">

        <div class="flex justify-between items-center p-6 border-b">
            <h2 id="modalTitle" class="text-xl font-bold text-gray-800">
                Tambah Kelas
            </h2>

            <button type="button"
                    onclick="closeKelasModal()"
                    class="text-gray-500 hover:text-gray-800 text-2xl">
                &times;
            </button>
        </div>

        <form id="kelasForm"
              action="{{ route('kelas.store') }}"
              method="POST"
              class="p-6 space-y-5">

            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div>
                <label class="block text-sm font-medium mb-2">Tingkat</label>
                <select name="tingkat" id="tingkat" required
                        class="w-full px-4 py-3 border rounded-xl">
                    <option value="">Pilih tingkat</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Nama Kelas</label>

                <select name="nama_kelas" id="nama_kelas" required
                    class="w-full px-4 py-3 border rounded-xl">
                    <option value="">Pilih nama kelas</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jurusan</label>
                <select name="jurusan" id="jurusan" required
                        class="w-full px-4 py-3 border rounded-xl">
                    <option value="">Pilih jurusan</option>
                    <option value="IPA">IPA</option>
                    <option value="IPS">IPS</option>
                    <option value="Bahasa">Bahasa</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Wali Kelas</label>
                <select name="wali_kelas" id="wali_kelas" required
                        class="w-full px-4 py-3 border rounded-xl">
                    <option value="">Pilih wali kelas</option>

                    @foreach ($gurus as $guru)
                        <option value="{{ $guru->id_guru }}">
                            {{ $guru->nama_lengkap }} ({{ $guru->nip }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tahun Ajaran</label>
                <input type="text"
                       name="tahun_ajaran"
                       id="tahun_ajaran"
                       placeholder="Contoh: 2026/2027"
                       required
                       class="w-full px-4 py-3 border rounded-xl">
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button"
                        onclick="closeKelasModal()"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 rounded-xl">
                    Batal
                </button>

                <button type="submit"
                        id="submitButton"
                        class="px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-xl">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal"
     class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-lg font-bold text-gray-800">Hapus Data Kelas</h2>

        <p class="text-sm text-gray-600 mt-3">
            Apakah kamu yakin ingin menghapus kelas
            <span id="deleteKelasName" class="font-semibold"></span>?
        </p>

        <p class="text-xs text-red-600 mt-2">
            Kelas yang masih memiliki siswa tidak dapat dihapus.
        </p>

        <form id="deleteForm" method="POST" class="flex justify-end gap-3 mt-6">
            @csrf
            @method('DELETE')

            <button type="button"
                    onclick="closeDeleteModal()"
                    class="px-5 py-3 bg-gray-100 hover:bg-gray-200 rounded-xl">
                Batal
            </button>

            <button type="submit"
                    class="px-5 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl">
                Hapus
            </button>
        </form>
    </div>
</div>

<script>
    const kelasModal = document.getElementById('kelasModal');
    const kelasForm = document.getElementById('kelasForm');
    const deleteModal = document.getElementById('deleteModal');

    function openCreateModal() {
        kelasForm.reset();

        kelasForm.action = "{{ route('kelas.store') }}";

        document.getElementById('formMethod').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Tambah Kelas';
        document.getElementById('submitButton').textContent = 'Simpan';

        showKelasModal();
    }

    function openEditModal(button) {
        kelasForm.reset();

        kelasForm.action = button.dataset.url;

        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('nama_kelas').value = button.dataset.namaKelas;
        document.getElementById('modalTitle').textContent = 'Edit Data Kelas';
        document.getElementById('submitButton').textContent = 'Simpan Perubahan';

        document.getElementById('tingkat').value = button.dataset.tingkat;
        document.getElementById('jurusan').value = button.dataset.jurusan;
        document.getElementById('wali_kelas').value = button.dataset.waliKelas;
        document.getElementById('tahun_ajaran').value = button.dataset.tahunAjaran;

        showKelasModal();
    }

    function showKelasModal() {
        kelasModal.classList.remove('hidden');
        kelasModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeKelasModal() {
        kelasModal.classList.add('hidden');
        kelasModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openDeleteModal(url, nama) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteKelasName').textContent = nama;

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    kelasModal.addEventListener('click', function(event) {
        if (event.target === kelasModal) {
            closeKelasModal();
        }
    });

    deleteModal.addEventListener('click', function(event) {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeKelasModal();
            closeDeleteModal();
        }
    });
</script>
@endsection
