@extends('layouts.beranda')

@section('title', 'Data Siswa')

@section('dashboard')
<main class="flex-1">
    <div class="min-h-screen p-4 md:p-6">
        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[1.6rem] ml-4 text-gray-800">Data Siswa</h1>
                <p class="text-sm text-[1.6rem] ml-4 text-gray-500 mt-1">
                    Kelola Data Akun Siswa
                </p>
            </div>

            <button type="button" onclick="openCreateModal()" class="px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-semibold transition">+ Tambah Data Siswa</button>
        </div>

        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded-xl">
                {{ session('success') }}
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
                <form action="{{ route('siswa.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NISN, atau email siswa..." class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-rose-500">

                    <button type="submit" class="rounded-xl bg-gray-800 px-6 py-3 font-semibold text-white hover:bg-gray-700">Cari</button>

                    @if (request('search'))
                        <a href="{{ route('siswa.index') }}"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-center">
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
                            <th class="px-5 py-4">NISN</th>
                            <th class="px-5 py-4">Nama Siswa</th>
                            <th class="px-5 py-4">Kelas</th>
                            <th class="px-5 py-4">Tahun Ajaran</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse ($siswas as $index => $siswa)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    {{ $siswas->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-700">
                                    {{ $siswa->nisn }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">
                                        {{ $siswa->nama_lengkap }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $siswa->jenis_kelamin }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    @if ($siswa->kelas)
                                        {{ $siswa->kelas->tingkat }}
                                        {{ $siswa->kelas->jurusan }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $siswa->tahun_ajaran }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $siswa->email }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex gap-2">
                                        <button type="button"
                                            onclick="openEditModal(this)"
                                            data-url="{{ route('siswa.update', $siswa->id_siswa) }}"
                                            data-username="{{ $siswa->user->username }}"
                                            data-nisn="{{ $siswa->nisn }}"
                                            data-nama-lengkap="{{ $siswa->nama_lengkap }}"
                                            data-jenis-kelamin="{{ $siswa->jenis_kelamin }}"
                                            data-tempat-lahir="{{ $siswa->tempat_lahir }}"
                                            data-tanggal-lahir="{{ $siswa->tanggal_lahir }}"
                                            data-alamat="{{ $siswa->alamat }}"
                                            data-no-telepon="{{ $siswa->no_telepon }}"
                                            data-email="{{ $siswa->email }}"
                                            data-id-kelas="{{ $siswa->id_kelas }}"
                                            data-tahun-ajaran="{{ $siswa->tahun_ajaran }}"
                                            class="px-3 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg">
                                            Edit
                                        </button>

                                        <button type="button" onclick="openDeleteModal('{{ route('siswa.destroy', $siswa->id_siswa) }}',@js($siswa->nama_lengkap))" class="px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                    Belum ada data siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t p-4">
                {{ $siswas->links() }}
            </div>
        </div>
    <div/>
</div>


{{-- MODAL TAMBAH / EDIT --}}
<div id="siswaModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">

        <div class="flex justify-between items-center p-6 border-b">
            <h2 id="modalTitle" class="text-xl font-bold text-gray-800">
                Tambah Siswa
            </h2>

            <button type="button"
                    onclick="closeSiswaModal()"
                    class="text-gray-500 hover:text-gray-800 text-2xl">
                &times;
            </button>
        </div>

        <form id="siswaForm" method="POST" action="{{ route('siswa.store') }}"
              class="p-6 space-y-5">

            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">

            {{-- Akun --}}
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Informasi Akun</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Username</label>
                        <input type="text" name="username" id="username"
                               required
                               class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Password
                        </label>
                        <input type="password" name="password" id="password"
                               minlength="8"
                               class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-rose-500 focus:outline-none">

                        <p id="passwordHint" class="text-xs text-gray-500 mt-1">
                            Minimal 8 karakter.
                        </p>
                    </div>
                </div>
            </div>

            <hr>

            {{-- Identitas --}}
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Identitas Siswa</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium mb-2">NISN</label>
                        <input type="text" name="nisn" id="nisn" required
                               class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap"
                               required class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" required
                                class="w-full px-4 py-3 border rounded-xl">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" id="email" required
                               class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir"
                               required class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                               required class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">No. Telepon</label>
                        <input type="text" name="no_telepon" id="no_telepon"
                               required class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" id="tahun_ajaran"
                               placeholder="Contoh: 2026/2027" required
                               class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" required
                                  class="w-full px-4 py-3 border rounded-xl"></textarea>
                    </div>
                </div>
            </div>

            <hr>

            {{-- Kelas --}}
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Informasi Kelas</h3>

                <label class="block text-sm font-medium mb-2">Kelas</label>
                <select name="id_kelas" id="id_kelas" required
                        class="w-full px-4 py-3 border rounded-xl">
                    <option value="">Pilih kelas</option>

                    @foreach ($kelas as $item)
                        <option value="{{ $item->id_kelas }}">
                            {{ $item->tingkat }}
                            {{ $item->jurusan }}
                            ({{ $item->tahun_ajaran }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-3">
                <button type="button"
                        onclick="closeSiswaModal()"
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


{{-- MODAL HAPUS --}}
<div id="deleteModal"
     class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-lg font-bold text-gray-800">Hapus Data Siswa</h2>

        <p class="text-sm text-gray-600 mt-3">
            Apakah kamu yakin ingin menghapus data siswa
            <span id="deleteStudentName" class="font-semibold"></span>?
        </p>

        <p class="text-xs text-red-600 mt-2">
            Akun pengguna yang terhubung juga akan dihapus.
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


{{-- JAVASCRIPT --}}
<script>
    const siswaModal = document.getElementById('siswaModal');
    const siswaForm = document.getElementById('siswaForm');
    const deleteModal = document.getElementById('deleteModal');

    const fields = [
        'username',
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_telepon',
        'email',
        'id_kelas',
        'tahun_ajaran'
    ];

    function openCreateModal() {
        siswaForm.reset();

        siswaForm.action = "{{ route('siswa.store') }}";

        document.getElementById('formMethod').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Tambah Siswa';
        document.getElementById('submitButton').textContent = 'Simpan';

        document.getElementById('password').required = true;
        document.getElementById('password').placeholder = 'Masukkan password';
        document.getElementById('passwordHint').textContent = 'Minimal 8 karakter.';

        showSiswaModal();
    }

    function openEditModal(button) {
        siswaForm.reset();

        siswaForm.action = button.dataset.url;

        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('modalTitle').textContent = 'Edit Data Siswa';
        document.getElementById('submitButton').textContent = 'Simpan Perubahan';

        fields.forEach(field => {
            document.getElementById(field).value =
                button.dataset[field.replace(/_([a-z])/g, (_, letter) => letter.toUpperCase())] ?? '';
        });

        const password = document.getElementById('password');
        password.required = false;
        password.value = '';
        password.placeholder = 'Kosongkan jika tidak ingin mengubah password';

        document.getElementById('passwordHint').textContent =
            'Kosongkan jika password tidak ingin diubah.';

        showSiswaModal();
    }

    function showSiswaModal() {
        siswaModal.classList.remove('hidden');
        siswaModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeSiswaModal() {
        siswaModal.classList.add('hidden');
        siswaModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openDeleteModal(url, nama) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteStudentName').textContent = nama;

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    // Tutup modal ketika klik area luar
    siswaModal.addEventListener('click', function(event) {
        if (event.target === siswaModal) {
            closeSiswaModal();
        }
    });

    deleteModal.addEventListener('click', function(event) {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    // Tutup modal menggunakan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSiswaModal();
            closeDeleteModal();
        }
    });
</script>
@endsection
