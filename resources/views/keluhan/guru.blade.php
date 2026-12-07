@extends('layouts.beranda')

@section('title', 'Keluhan')

@section('keluhan')

@php
    $headerUser = auth()->user();

    $headerProfile = match ($headerUser?->role) {
        'guru' => $headerUser->guru,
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
                <p class="text-[1rem]">Dengarkan keluhan siswa untuk membuat mereka merasa nyaman!</p>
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
    </div>
    @include('components.footer')
</main>
@endsection
