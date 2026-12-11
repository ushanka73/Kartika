@extends('layouts.beranda')

@section('title', 'Data Guru')

@section('dashboard')
<main class="flex-1">
    <div class="min-h-screen p-4 md:p-6">
        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[1.6rem] ml-4 text-gray-800">Data Guru</h2>
                <p class="text-sm text-[1.6rem] text-gray-500 ml-4">
                    Kelola Data Akun Guru.
                </p>
            </div>

            <button type="button" onclick="openCreateModal()" class="rounded-xl bg-rose-600 px-5 py-3 font-semibold text-white hover:bg-rose-700">+ Tambah Data Guru</button>
        </div>

        @if (session('success'))
            <div class="mt-5 rounded-xl bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-100 p-4 text-red-700">
                <p class="font-semibold">Terdapat kesalahan input:</p>
                <ul class="ml-5 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-md">
            <div class="border-b p-4">
                <form action="{{ route('guru.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, atau email guru..." class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-rose-500">

                    <button type="submit" class="rounded-xl bg-gray-800 px-6 py-3 font-semibold text-white hover:bg-gray-700">Cari</button>

                    @if (request('search'))
                        <a href="{{ route('guru.index') }}" class="rounded-xl border px-6 py-3 text-center hover:bg-gray-50">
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
                            <th class="px-5 py-4">NIP</th>
                            <th class="px-5 py-4">Nama Guru</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Username</th>
                            <th class="px-5 py-4">Mata Pelajaran</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse ($gurus as $index => $guru)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    {{ $gurus->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $guru->nip }}
                                </td>

                                <td class="px-5 py-4 font-medium">
                                    {{ $guru->nama_lengkap }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $guru->email }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $guru->user->username }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $guru->mataPelajaran?->nama_mapel ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex gap-2">
                                        <button type="button"
                                            onclick="openEditModal(this)"
                                            data-url="{{ route('guru.update', $guru->id_guru) }}"
                                            data-username="{{ $guru->user->username }}"
                                            data-nip="{{ $guru->nip }}"
                                            data-nama_lengkap="{{ $guru->nama_lengkap }}"
                                            data-jenis_kelamin="{{ $guru->jenis_kelamin }}"
                                            data-tempat_lahir="{{ $guru->tempat_lahir }}"
                                            data-tanggal_lahir="{{ $guru->tanggal_lahir }}"
                                            data-alamat="{{ $guru->alamat }}"
                                            data-no_telepon="{{ $guru->no_telepon }}"
                                            data-email="{{ $guru->email }}"
                                            data-pendidikan_terakhir="{{ $guru->pendidikan_terakhir }}"
                                            data-id_mapel="{{ $guru->id_mapel }}"
                                            class="rounded-lg bg-blue-100 px-3 py-2 font-medium text-blue-700 hover:bg-blue-200">
                                            Edit
                                        </button>

                                        <button type="button" onclick="openDeleteModal('{{ route('guru.destroy', $guru->id_guru) }}', '{{ addslashes($guru->nama_lengkap) }}')" class="rounded-lg bg-red-100 px-3 py-2 font-medium text-red-700 hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada data guru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t p-4">
                {{ $gurus->links() }}
            </div>
        </div>
    </div>
</main>

<div id="guruModal"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4">

    <div class="my-auto w-full max-w-3xl rounded-2xl bg-white shadow-xl">

        <div class="flex items-center justify-between border-b p-5">
            <h3 id="modalTitle" class="text-xl font-bold">Tambah Data Akun Guru</h3>

            <button type="button" onclick="closeGuruModal()" class="text-2xl text-gray-500 hover:text-gray-800">
                &times;
            </button>
        </div>

        <form id="guruForm" method="POST" action="{{ route('guru.store') }}">
            @csrf

            <input type="hidden" name="_method" id="formMethod" disabled>

            <div class="max-h-[70vh] space-y-5 overflow-y-auto p-5">

                <div>
                    <h4 class="mb-3 font-bold text-rose-600">Informasi Akun</h4>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium">Username</label>
                            <input type="text" name="username" id="username"
                                required maxlength="255"
                                class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">
                                Password
                            </label>
                            <input type="password" name="password" id="password"
                                minlength="8"
                                class="w-full rounded-xl border px-4 py-3">

                            <p id="passwordHint" class="mt-1 text-xs text-gray-500">
                                Minimal 8 karakter.
                            </p>
                        </div>
                    </div>
                </div>

                <hr>

                <div>
                    <h4 class="mb-3 font-bold text-rose-600">Informasi Pribadi</h4>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-1 block text-sm font-medium">NIP</label>
                            <input type="text" name="nip" id="nip" required
                                class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap"
                                required class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" required
                                class="w-full rounded-xl border px-4 py-3">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir"
                                required class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                required class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Nomor Telepon</label>
                            <input type="text" name="no_telepon" id="no_telepon"
                                required class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Email</label>
                            <input type="email" name="email" id="email"
                                required class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_terakhir"
                                id="pendidikan_terakhir" required
                                class="w-full rounded-xl border px-4 py-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Mata Pelajaran</label>
                            <select name="id_mapel" id="id_mapel" required
                                class="w-full rounded-xl border px-4 py-3">
                                <option value="">Pilih mata pelajaran</option>
                                @foreach ($mapels as $mapel)
                                    <option value="{{ $mapel->id_mapel }}">{{ $mapel->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-sm font-medium">Alamat</label>
                            <textarea name="alamat" id="alamat" rows="3" required
                                class="w-full rounded-xl border px-4 py-3"></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t p-5">
                <button type="button" onclick="closeGuruModal()"
                    class="rounded-xl border px-5 py-3 hover:bg-gray-50">
                    Batal
                </button>

                <button type="submit" id="submitButton"
                    class="rounded-xl bg-rose-600 px-5 py-3 font-semibold text-white hover:bg-rose-700">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <h3 class="text-xl font-bold text-gray-800">Hapus Data Guru?</h3>

        <p class="mt-3 text-gray-600">
            Apakah kamu yakin ingin menghapus data
            <strong id="deleteGuruName"></strong>?
        </p>

        <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')

            <button type="button" onclick="closeDeleteModal()"
                class="rounded-xl border px-5 py-3 hover:bg-gray-50">
                Batal
            </button>

            <button type="submit"
                class="rounded-xl bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

<script>
    const guruModal = document.getElementById('guruModal');
    const deleteModal = document.getElementById('deleteModal');
    const guruForm = document.getElementById('guruForm');
    const formMethod = document.getElementById('formMethod');
    const passwordInput = document.getElementById('password');

    const fields = [
        'username',
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_telepon',
        'email',
        'pendidikan_terakhir',
        'id_mapel'
    ];

    function openCreateModal() {
        guruForm.reset();
        guruForm.action = "{{ route('guru.store') }}";

        formMethod.disabled = true;
        passwordInput.required = true;

        document.getElementById('modalTitle').textContent = 'Tambah Guru';
        document.getElementById('submitButton').textContent = 'Simpan';
        document.getElementById('passwordHint').textContent =
            'Password wajib diisi, minimal 8 karakter.';

        guruModal.classList.remove('hidden');
        guruModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function openEditModal(button) {
        guruForm.reset();

        guruForm.action = button.dataset.url;
        formMethod.disabled = false;
        formMethod.value = 'PUT';

        fields.forEach(field => {
            document.getElementById(field).value = button.dataset[field] ?? '';
        });

        passwordInput.value = '';
        passwordInput.required = false;

        document.getElementById('modalTitle').textContent = 'Edit Data Guru';
        document.getElementById('submitButton').textContent = 'Simpan Perubahan';
        document.getElementById('passwordHint').textContent =
            'Kosongkan jika tidak ingin mengganti password.';

        guruModal.classList.remove('hidden');
        guruModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeGuruModal() {
        guruModal.classList.add('hidden');
        guruModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openDeleteModal(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteGuruName').textContent = name;

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    [guruModal, deleteModal].forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                if (modal === guruModal) closeGuruModal();
                else closeDeleteModal();
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeGuruModal();
            closeDeleteModal();
        }
    });
</script>
@endsection
