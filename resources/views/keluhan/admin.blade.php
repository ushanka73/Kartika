@extends('layouts.beranda')

@section('title', 'Keluhan')

@section('keluhan')

@php
    $headerUser = auth()->user();

    $headerProfile = match ($headerUser?->role) {
        'admin' => $headerUser->admin,
        default => null,
    };

    $headerName = $headerProfile?->nama_lengkap
        ?? $headerUser?->username
        ?? 'Pengguna';
@endphp

<main>
    <div class="flex flex-col p-3 gap-6 md:p-6 min-h-screen bg-neutral-100/50">
        <header class="relative overflow-hidden p-6 md:p-10 shadow-md rounded-2xl bg-rose-600 min-h-60 flex flex-col justify-end text-white">
            <div class="relative z-10 lg:max-w-[60%]">
                <h1 class="text-[2rem] font-bold">
                    Senang melihatmu, <span>{{ $headerName }}!</span>
                </h1>
                <p class="text-[1rem]">Tanggapi keluhan siswa untuk membuat mereka merasa nyaman!</p>
            </div>
        </header>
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
                                <th scope="col" class="px-6 py-3.5">Oleh</th>
                                <th scope="col" class="px-6 py-3.5">Dibuat pada</th>
                                <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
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
                                        {{$item->siswa->nama_lengkap}}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{($item->created_at)->format('H:i, d M Y')}}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                onclick="openEditModal(this)"
                                                data-url="{{ route('keluhan.update', $item->id_keluhan) }}"
                                                data-status="{{ $item->status }}"
                                                class="px-2.5 py-1.5 text-xs font-medium text-white bg-amber-500 rounded-md hover:bg-amber-600 transition cursor-pointer">
                                                Edit
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-gray-400">
                                        Belum ada data keluhan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-2xl">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-xl font-bold">Edit Status</h2>
                    <button type="button" onclick="closeEditModal()" class="text-2xl leading-none text-gray-400 hover:text-gray-600">×</button>
                </div>
                <form id="editForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="mb-1 block text-sm font-bold">Status</label>
                        <select id="edit_status" name="status" required
                            class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                            <option value="Menunggu">Menunggu</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeEditModal()"
                            class="rounded-md border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @include('components.footer')
</main>
<script>
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');

    function openEditModal(button) {
        editForm.action = button.dataset.url;

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
    }

    function closeEditModal() {
        editModal.classList.add('hidden');
        editModal.classList.remove('flex');
    }
</script>
@endsection
