@extends('layouts.beranda')

@section('title', 'Keluhan')

@section('keluhan')

<main>
    <div class="flex flex-col p-3 gap-6 md:p-6 min-h-screen bg-neutral-100/50">
        <div class="flex flex-col md:flex-row gap-6">
            <div class="p-6 rounded-xl shadow-sm border border-gray-200 space-y-3 bg-white w-full">
                <form action="{{ route('keluhan.store') }}" method="POST" class="space-y-3">
                    <h1 class="text-xl font-semibold text-gray-800 border-gray-100">Laporkan Keluhan</h1>
                    <hr>
                    @csrf
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">
                            Judul
                        </label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul keluhan" required
                            class="w-full px-3.5 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        @error('judul')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="isi" class="block text-sm font-medium text-gray-700 mb-1">
                            Isi Keluhan
                        </label>
                        <textarea id="isi" name="isi" rows="5" placeholder="Tuliskan isi keluhan..." required
                            class="w-full px-3.5 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">{{ old('isi') }}</textarea>
                        @error('isi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">
                            Kategori Keluhan
                        </label>
                        <select id="kategori" name="kategori" required class="w-full px-3.5 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Fasilitas" {{ old('kategori', 'fasilitas') == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                            <option value="Akademik" {{ old('kategori', 'fasilitas') == 'akademik' ? 'selected' : '' }}>Akademik</option>
                            <option value="Pelayanan" {{ old('kategori', 'fasilitas') == 'pelayanan' ? 'selected' : '' }}>Pelayanan</option>
                            <option value="Lainnya" {{ old('kategori', 'fasilitas') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ url()->previous() }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Kembali
                        </a>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
            <div class="flex flex-col p-6 md:p-10 shadow-md rounded-xl bg-rose-600 text-white w-full">
                <h1 class="text-[1.5rem] font-bold mt-auto">Laporkan Keluhanmu disini!</h1>
            </div>
        </div>
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs font-semibold text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 w-12">No</th>
                                <th scope="col" class="px-6 py-3.5">Judul</th>
                                <th scope="col" class="px-6 py-3.5">Isi</th>
                                <th scope="col" class="px-6 py-3.5">Kategori</th>
                                <th scope="col" class="px-6 py-3.5">Status</th>
                                <th scope="col" class="px-6 py-3.5">Dibuat pada</th>
                                <th scope="col" class="px-6 py-3.5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($keluhans as $item)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="px-6 py-4 text-center">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <div class="text-gray-900 truncate">{{ $item->judul }}</div>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <p class="text-gray-500 truncate mt-0.5">{{ Str::limit($item->isi, 60) }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        {{$item->kategori}}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{$item->status}}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{($item->created_at)->format('H:i, d M Y')}}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                onclick="openViewModal(this)"
                                                data-judul="{{ $item->judul }}"
                                                data-isi="{{ $item->isi }}"
                                                data-kategori="{{ $item->kategori }}"
                                                data-status="{{ $item->status }}"
                                                data-tanggal="{{ $item->created_at->format('H:i, d M Y') }}"
                                                class="px-2.5 py-1.5 text-xs font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition cursor-pointer">
                                                View
                                            </button>
                                            <button type="button"
                                                onclick="openDeleteModal(this)"
                                                data-url="{{ route('keluhan.destroy', $item->id_keluhan) }}"
                                                data-judul="{{ $item->judul }}"
                                                class="px-2.5 py-1.5 text-xs font-medium text-white bg-rose-600 rounded-md hover:bg-rose-700 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                        Belum ada data keluhan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-2xl">
                <h2 class="text-lg font-bold text-gray-900 mb-2">Hapus Keluhan?</h2>
                <h2 id="delete_judul" class="font-semibold text-gray-900"></h2>
                <p class="text-sm text-gray-600 mt-2">
                    Keluhan akan dihapus permanen.
                </p>

                <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-2">
                    @csrf
                    @method('DELETE')

                    <button type="button" onclick="closeDeleteModal()"
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        <div id="viewModal" onclick="if(event.target === this) closeViewModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-2xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h2 class="text-xl font-bold text-gray-800">Detail Keluhan</h2>
                    <button type="button" onclick="closeViewModal()" class="text-2xl leading-none text-gray-400 hover:text-gray-600 cursor-pointer">×</button>
                </div>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase text-gray-400">Judul</p>
                        <p id="view_judul" class="mt-1 text-base font-semibold text-gray-900"></p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-lg bg-gray-50 p-3">
                        <div>
                            <p class="text-xs font-semibold uppercase text-gray-400">Kategori</p>
                            <p id="view_kategori" class="mt-0.5 font-medium text-gray-800"></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-gray-400">Status</p>
                            <span id="view_status" class="mt-0.5 inline-block rounded-full bg-gray-200 px-2.5 py-0.5 text-xs font-semibold text-gray-700"></span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-gray-400">Dibuat Pada</p>
                            <p id="view_tanggal" class="mt-0.5 font-medium text-gray-800"></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-gray-400">Isi Keluhan</p>
                        <div class="mt-1 max-h-60 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50/50 p-3.5">
                            <p id="view_isi" class="whitespace-pre-line text-gray-700 leading-relaxed"></p>
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="button" onclick="closeViewModal()"
                        class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900 cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    @include('components.footer')
</main>
<script>
    const viewModal = document.getElementById('viewModal');
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');

    function openViewModal(button) {
        document.getElementById('view_judul').textContent = button.dataset.judul;
        document.getElementById('view_isi').textContent = button.dataset.isi;
        document.getElementById('view_kategori').textContent = button.dataset.kategori;
        document.getElementById('view_tanggal').textContent = button.dataset.tanggal;

        const statusEl = document.getElementById('view_status');
        statusEl.textContent = button.dataset.status;

        const statusClass = {
            'Menunggu': 'bg-amber-100 text-amber-700',
            'Diproses': 'bg-blue-100 text-blue-700',
            'Selesai':  'bg-emerald-100 text-emerald-700',
            'Ditolak':  'bg-rose-100 text-rose-700',
        }[button.dataset.status] || 'bg-gray-200 text-gray-700';

        statusEl.className = `mt-0.5 inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold ${statusClass}`;

        viewModal.classList.remove('hidden');
        viewModal.classList.add('flex');
    }

    function closeViewModal() {
        viewModal.classList.add('hidden');
        viewModal.classList.remove('flex');
    }

    function openDeleteModal(button) {
        deleteForm.action = button.dataset.url;
        document.getElementById('delete_judul').textContent = `"${button.dataset.judul}"`;
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeViewModal();
            closeDeleteModal();
        }
    });
</script>
@endsection
