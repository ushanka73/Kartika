@extends('layouts.beranda')

@section('title', 'Data Mata Pelajaran')

@section('dashboard')
<div class="min-h-screen p-4 md:p-6">
    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[1.6rem] ml-4 text-gray-800">
                Data Mata Pelajaran
            </h1>
            <p class="text-sm text-[1.6rem] ml-4 text-gray-500 mt-1">
                Kelola data mata pelajaran.
            </p>
        </div>

        <button type="button" onclick="openCreateModal()" class="px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-semibold">
            + Tambah Data Mata Pelajaran
        </button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-100 text-green-700 rounded-xl mt-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 bg-red-100 text-red-700 rounded-xl mt-4">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-100 text-red-700 rounded-xl mt-4">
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
            <form action="{{ route('mata-pelajaran.index') }}" method="GET"
                class="flex flex-col sm:flex-row gap-3">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama mata pelajaran..." class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:outline-none">

                <button type="submit" class="rounded-xl bg-gray-800 px-6 py-3 font-semibold text-white hover:bg-gray-700">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('mata-pelajaran.index') }}" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-center">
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
                        <th class="px-5 py-4">Kode Mapel</th>
                        <th class="px-5 py-4">Nama Mata Pelajaran</th>
                        <th class="px-5 py-4">Deskripsi</th>
                        <th class="px-5 py-4">KKM</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($mataPelajaran as $index => $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4">
                                {{ $mataPelajaran->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-700">
                                {{ $item->kode_mapel }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $item->nama_mapel }}
                            </td>

                            <td class="px-5 py-4 text-gray-700 max-w-xs truncate">
                                {{ $item->deskripsi ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ number_format($item->kkm, 2, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-2">
                                    <button type="button"
                                        onclick="openEditModal(this)"
                                        data-url="{{ route('mata-pelajaran.update', $item->id_mapel) }}"
                                        data-kode-mapel="{{ $item->kode_mapel }}"
                                        data-nama-mapel="{{ $item->nama_mapel }}"
                                        data-deskripsi="{{ $item->deskripsi }}"
                                        data-kkm="{{ $item->kkm }}"
                                        class="px-3 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg">
                                        Edit
                                    </button>

                                    <button type="button"
                                        onclick="openDeleteModal(
                                            '{{ route('mata-pelajaran.destroy', $item->id_mapel) }}',
                                            @js($item->nama_mapel)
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
                                Belum ada data mata pelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-100">
            {{ $mataPelajaran->links() }}
        </div>
    </div>
</div>

<div id="mapelModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-2xl w-full max-w-xl">
        <div class="flex justify-between items-center p-6 border-b">
            <h2 id="modalTitle" class="text-xl font-bold text-gray-800">
                Tambah Mata Pelajaran
            </h2>

            <button type="button" onclick="closeMapelModal()"
                class="text-gray-500 hover:text-gray-800 text-2xl">
                &times;
            </button>
        </div>

        <form id="mapelForm"
            action="{{ route('mata-pelajaran.store') }}"
            method="POST"
            class="p-6 space-y-5">

            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div>
                <label class="block text-sm font-medium mb-2">
                    Kode Mata Pelajaran
                </label>
                <input type="text" name="kode_mapel" id="kode_mapel"
                    placeholder="Contoh: MTK001"
                    required maxlength="20"
                    class="w-full px-4 py-3 border rounded-xl">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Nama Mata Pelajaran
                </label>
                <input type="text" name="nama_mapel" id="nama_mapel"
                    placeholder="Contoh: Matematika"
                    required maxlength="100"
                    class="w-full px-4 py-3 border rounded-xl">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Deskripsi
                </label>
                <textarea name="deskripsi" id="deskripsi"
                    rows="3"
                    placeholder="Masukkan deskripsi mata pelajaran..."
                    class="w-full px-4 py-3 border rounded-xl"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    KKM
                </label>
                <input type="number" name="kkm" id="kkm"
                    min="0" max="100" step="0.01"
                    value="75"
                    required
                    class="w-full px-4 py-3 border rounded-xl">
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeMapelModal()"
                    class="px-5 py-3 bg-gray-100 hover:bg-gray-200 rounded-xl">
                    Batal
                </button>

                <button type="submit" id="submitButton"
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
        <h2 class="text-lg font-bold text-gray-800">
            Hapus Mata Pelajaran
        </h2>

        <p class="text-sm text-gray-600 mt-3">
            Apakah kamu yakin ingin menghapus mata pelajaran
            <span id="deleteMapelName" class="font-semibold"></span>?
        </p>

        <form id="deleteForm" method="POST"
            class="flex justify-end gap-3 mt-6">
            @csrf
            @method('DELETE')

            <button type="button" onclick="closeDeleteModal()"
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
    const mapelModal = document.getElementById('mapelModal');
    const mapelForm = document.getElementById('mapelForm');
    const deleteModal = document.getElementById('deleteModal');

    function openCreateModal() {
        mapelForm.reset();

        mapelForm.action = "{{ route('mata-pelajaran.store') }}";

        document.getElementById('formMethod').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Tambah Mata Pelajaran';
        document.getElementById('submitButton').textContent = 'Simpan';
        document.getElementById('kkm').value = '75';

        showMapelModal();
    }

    function openEditModal(button) {
        mapelForm.reset();

        mapelForm.action = button.dataset.url;

        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('modalTitle').textContent = 'Edit Mata Pelajaran';
        document.getElementById('submitButton').textContent = 'Simpan Perubahan';

        document.getElementById('kode_mapel').value = button.dataset.kodeMapel;
        document.getElementById('nama_mapel').value = button.dataset.namaMapel;
        document.getElementById('deskripsi').value = button.dataset.deskripsi;
        document.getElementById('kkm').value = button.dataset.kkm;

        showMapelModal();
    }

    function showMapelModal() {
        mapelModal.classList.remove('hidden');
        mapelModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeMapelModal() {
        mapelModal.classList.add('hidden');
        mapelModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openDeleteModal(url, nama) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteMapelName').textContent = nama;

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    mapelModal.addEventListener('click', function(event) {
        if (event.target === mapelModal) {
            closeMapelModal();
        }
    });

    deleteModal.addEventListener('click', function(event) {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeMapelModal();
            closeDeleteModal();
        }
    });
</script>
@endsection
