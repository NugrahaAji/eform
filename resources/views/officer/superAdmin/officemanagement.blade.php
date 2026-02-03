@extends('layouts.admin')
@section('title', 'Kelola Cabang | e-Form Bank Lampung')

@section('content')
<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex items-center text-xs font-normal text-[#607D8B]">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-800 transition">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.office') }}" class="hover:text-slate-800 transition">Kantor Cabang</a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Kelola</span>
            </li>
        </ol>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if (session()->has('success'))
        <div class="flex items-start gap-3 mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="flex items-start gap-3 mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" y1="9" x2="9" y2="15"/>
                <line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
            <p class="text-sm text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="flex items-start gap-3 mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <ul class="text-sm text-red-700 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER --}}
    <h1 class="text-xl font-medium text-[#000]">Manajemen Cabang</h1>
    <p class="text-base font-normal text-[#607D8B] mb-[27px]">Mengelola Data Seluruh Cabang Bank Lampung</p>

    {{-- CARD DETAIL CABANG --}}
    <div class="bg-white border border-[#E0E0E0] w-full rounded-2xl p-6 shadow-sm mb-4">

        <div x-data class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-base font-bold text-[#212121]">{{ $office['name'] ?? '-' }}</h2>
                <p class="text-sm font-normal text-[#757575]">Kode Cabang : {{ $office['code'] ?? '-' }}</p>
            </div>

            <button @click.prevent="window.dispatchEvent(new Event('open-modal-detail'))"
                class="cursor-pointer flex items-center gap-2 text-base font-medium text-[#757575] hover:text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M17.414 2.58606C17.0389 2.21112 16.5303 2.00049 16 2.00049C15.4697 2.00049 14.9611 2.21112 14.586 2.58606L7 10.1721V13.0001H9.828L17.414 5.41406C17.7889 5.03901 17.9996 4.53039 17.9996 4.00006C17.9996 3.46973 17.7889 2.96112 17.414 2.58606Z" fill="#4CAF50"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="#4CAF50"/>
                </svg>
                Edit
            </button>
        </div>

        {{-- FREEZE / UNFREEZE BUTTON --}}
        @if ($office['status'] === 'FROZE')
            <form action="{{ route('admin.office.unfreeze', $office['id']) }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                    </svg>
                    Buka Pembekuan
                </button>
            </form>
        @else
            <form action="{{ route('admin.office.freeze', $office['id']) }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-[#E53935] bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Bekukan Cabang
                </button>
            </form>
        @endif
    </div>

    {{-- CARD DAFTAR PEGAWAI --}}
    <div class="bg-white border border-[#E0E0E0] w-full rounded-2xl p-6 shadow-sm">

        @php $employees = $office['employees'] ?? []; @endphp

        <div class="flex items-start justify-between mb-9">
            <div>
                <h2 class="text-base font-bold text-[#212121]">Daftar Pegawai</h2>
                <p class="text-sm font-normal text-[#757575]">{{ count($employees) }} Pegawai</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs font-normal">
                <thead>
                    <tr class="text-[#607D8B] border-b border-gray-300">
                        <th class="text-left py-3 px-2">No</th>
                        <th class="text-left py-3 px-2">Nama</th>
                        <th class="text-left py-3 px-2">Username</th>
                        <th class="text-left py-3 px-2">Role</th>
                        <th class="text-left py-3 px-2">Email</th>
                        <th class="text-left py-3 px-2">NPP</th>
                        <th class="text-center py-3 px-2">Status Akun</th>
                        <th class="text-center py-3 px-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($employees as $index => $employee)
                    <tr class="border-b border-gray-200 text-black text-sm font-normal hover:bg-gray-50 transition">
                        <td class="text-left py-4 px-2">{{ $index + 1 }}.</td>

                        <td class="text-left py-4 px-2">{{ $employee['name'] ?? '-' }}</td>

                        <td class="text-left py-4 px-2 text-[#607D8B]">{{ $employee['username'] ?? '-' }}</td>

                        {{-- Role Badge --}}
                        <td class="text-left py-4 px-2">
                            @php
                                $role = strtolower($employee['role'] ?? '');
                                $roleBadge = match(true) {
                                    $role === 'superadmin' => 'bg-purple-100 text-purple-700',
                                    $role === 'admin'      => 'bg-blue-100 text-blue-700',
                                    $role === 'officer'    => 'bg-green-100 text-green-700',
                                    default                => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $roleBadge }}">
                                {{ $employee['role'] ?? '-' }}
                            </span>
                        </td>

                        <td class="text-left py-4 px-2 text-[#607D8B]">{{ $employee['email'] ?? '-' }}</td>

                        <td class="text-left py-4 px-2">{{ $employee['npp'] ?? '-' }}</td>

                        {{-- Aksi --}}
                        <td class="text-center py-4 px-2">
                            <a href="{{ route('admin.account.detail', $employee['id']) }}"
                                class="inline-flex items-center gap-1 text-xs font-medium text-[#4CAF50] hover:text-green-700 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-6 text-[#757575]">Belum ada pegawai di kantor ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('modals')
<x-modal-detail-office :office="$office" />
@endpush

@endsection
