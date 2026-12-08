@extends('layouts.beranda')

@section('title', 'Profil')

@section('profile')

@php
    $nama = $profile->nama_lengkap ?: $user->username;

    $inisial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($nama, 0, 1));

    $peran = ['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa'][$user->role] ?? ucfirst($user->role);

    $status = $user->status === 'active' ? 'Aktif' : 'Nonaktif';

    $tanggalLahir = filled($profile->tanggal_lahir ?? null) ? \Illuminate\Support\Carbon::parse($profile->tanggal_lahir)->format('d-m-Y'): null;

    $detailProfil = match ($user->role) {
        'admin' => [
            ['label' => 'Jenis kelamin', 'value' => $profile->jenis_kelamin],
            ['label' => 'Email', 'value' => $profile->email],
            ['label' => 'Nomor telepon', 'value' => $profile->no_telepon],
        ],

        'guru' => [
            ['label' => 'NIP', 'value' => $profile->nip],
            ['label' => 'Jenis kelamin', 'value' => $profile->jenis_kelamin],
            ['label' => 'Tempat lahir', 'value' => $profile->tempat_lahir],
            ['label' => 'Tanggal lahir', 'value' => $tanggalLahir],
            ['label' => 'Pendidikan terakhir', 'value' => $profile->pendidikan_terakhir],
            ['label' => 'Email', 'value' => $profile->email],
            ['label' => 'Nomor telepon', 'value' => $profile->no_telepon],
            ['label' => 'Alamat', 'value' => $profile->alamat],
        ],

        'siswa' => [
            ['label' => 'NISN', 'value' => $profile->nisn],
            ['label' => 'Jenis kelamin', 'value' => $profile->jenis_kelamin],
            ['label' => 'Tempat lahir', 'value' => $profile->tempat_lahir],
            ['label' => 'Tanggal lahir', 'value' => $tanggalLahir],
            [
                'label' => 'Kelas',
                'value' => $profile->kelas
                    ? $profile->kelas->tingkat . ' ' . $profile->kelas->jurusan
                    : null,
            ],
            ['label' => 'Tahun ajaran', 'value' => $profile->tahun_ajaran],
            ['label' => 'Email', 'value' => $profile->email],
            ['label' => 'Nomor telepon', 'value' => $profile->no_telepon],
            ['label' => 'Alamat', 'value' => $profile->alamat],
        ],

        default => [],
    };
@endphp

<main >
    <div class="min-h-screen p-3 lg:p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="flex flex-col rounded-2xl bg-rose-600 shadow-md border border-gray-200 overflow-hidden">
                <p class="m-5 text-white text-sm font-semibold tracking-wider">AKUN SAYA</p>
                <div class="p-6 md:p-8 bg-white mt-auto">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full text-2xl font-bold text-rose-600 border border-gray-200">
                            {{ $inisial }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h1 class="text-2xl font-bold md:text-3xl">{{ $nama }}</h1>
                            <p class="mt-1">
                                {{ $peran }} &middot; {{ '@' . $user->username }}
                            </p>
                        </div>
                        <span>
                            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                            @csrf
                                <button type="submit"
                                    class="block w-full rounded-full border bg-white px-4 py-2 text-center font-bold hover:bg-rose-50">
                                    Logout
                                </button>
                            </form>
                        </span>
                    </div>
                </div>
            </section>
            <section class="rounded-2xl p-6 shadow-md lg:col-span-2 border border-gray-200">
                <p class="text-sm font-semibold tracking-wider">INFORMASI AKUN</p>
                <hr class="my-4 border-gray-300">
                <dd class="mt-1 break-words font-semibold text-gray-600">
                    Username Kamu : {{ $user->username }}
                </dd>
                <dd class="mt-1 font-semibold text-gray-600">
                    Sebagai : {{ $peran }}
                </dd>
                <dd class="mt-1 font-semibold text-gray-600">
                    Status Akun : {{ $status }}
                </dd>
            </section>
            <section class="rounded-2xl p-6 shadow-md lg:col-span-3 border border-gray-200">
                <p class="text-sm font-semibold tracking-wider">INFORMASI DETAIL</p>
                <hr class="my-4 border-gray-300">
                @foreach ($detailProfil as $item)
                    <p class="text-md text-gray-800">{{ $item['label'] }} : {{ filled($item['value']) ? $item['value'] : 'Belum diisi' }}</p>
                @endforeach
            </section>
        </div>
    </div>
    @include('components.footer')
</main>
@endsection
