@extends('layouts.admin')
@section('title', 'Detail Akun | e-Form Bank Lampung')
@section('content')
<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex items-center text-xs font-normal text-[#607D8B]">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-800 transition">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.account') }}" class="hover:text-slate-800 transition">Kelola Akun</a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Detail</span>
            </li>
        </ol>
    </nav>

    {{-- HEADER --}}
    <h1 class="text-xl font-medium text-[#000]">Detail Akun</h1>
    <p class="text-base font-normal text-[#607D8B] mb-5">Detail Data Akun</p>

    {{-- CARD --}}
    <div class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-9 py-7">

        <div x-data class="flex items-start justify-between mb-[34px]">
            <h1 class="text-xl font-semibold text-[#212121]">Detail Akun</h1>

            <div class="flex items-center justify-center gap-2">
                <a href="{{ route('admin.account.edit', $account->_id ?? $account->id) }}"
                    class="cursor-pointer bg-white hover:bg-gray-100 px-4 py-2 rounded-sm text-xs font-medium flex items-center gap-[2px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 20 20" fill="none">
                        <path d="M17.414 2.58606C17.0389 2.21112 16.5303 2.00049 16 2.00049C15.4697 2.00049 14.9611 2.21112 14.586 2.58606L7 10.1721V13.0001H9.828L17.414 5.41406C17.7889 5.03901 17.9996 4.53039 17.9996 4.00006C17.9996 3.46973 17.7889 2.96112 17.414 2.58606Z" fill="#4CAF50"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="#4CAF50"/>
                    </svg>
                    Edit
                </a>

                <button @click.prevent="window.dispatchEvent(new Event('open-modal-delete'))"
                    class="cursor-pointer bg-red-50 text-[#E53935] px-2 py-2 rounded-sm text-xs font-medium flex items-center gap-[2px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M10 11V17M14 11V17M4 7H20M19 7L18.133 19.142C18.0971 19.6466 17.8713 20.1188 17.5011 20.4636C17.1309 20.8083 16.6439 21 16.138 21H7.862C7.35614 21 6.86907 20.8083 6.49889 20.4636C6.1287 20.1188 5.90292 19.6466 5.867 19.142L5 7H19ZM15 7V4C15 3.73478 14.8946 3.48043 14.7071 3.29289C14.5196 3.10536 14.2652 3 14 3H10C9.73478 3 9.48043 3.10536 9.29289 3.29289C9.10536 3.48043 9 3.73478 9 4V7H15Z" stroke="#E53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Hapus
                </button>
            </div>
        </div>

        {{-- Data Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-24 text-base">
            <div class="space-y-4">
                <div>
                    <p class="font-normal text-[#757575]">Nama Lengkap</p>
                    <p class="font-medium text-black">{{ $account->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Email</p>
                    <p class="font-medium text-black">{{ $account->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Role</p>
                    @php
                        $roleLabel = '';
                        switch($account->role ?? '') {
                            case 'SUPER_ADMIN':
                                $roleLabel = 'Super Admin';
                                break;
                            case 'HELPDESK':
                                $roleLabel = 'Helpdesk';
                                break;
                            case 'FO':
                                $roleLabel = 'Funding Officer';
                                break;
                            default:
                                $roleLabel = $account->role ?? '-';
                        }
                    @endphp
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                        @if(($account->role ?? '') === 'SUPER_ADMIN') bg-purple-100 text-purple-800
                        @elseif(($account->role ?? '') === 'HELPDESK') bg-blue-100 text-blue-800
                        @elseif(($account->role ?? '') === 'FO') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $roleLabel }}
                    </span>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="font-normal text-[#757575]">Username</p>
                    <p class="font-medium text-black">{{ $account->username ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Nama Cabang</p>
                    <p class="font-medium text-black">{{ $account->office_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Kode Cabang</p>
                    <p class="font-medium text-black">{{ $account->office_code ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">NPP</p>
                    <p class="font-medium text-black">{{ $account->npp ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Status Akun --}}
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-24 text-base">
                <div>
                    <p class="font-normal text-[#757575]">Status Akun</p>
                    @if($account->is_active ?? true)
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Tidak Aktif
                        </span>
                    @endif
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Terdaftar Sejak</p>
                    <p class="font-medium text-black">
                        {{ isset($account->created_at) ? \Carbon\Carbon::parse($account->created_at)->format('d F Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Password (Hidden for security) --}}
        <div class="mt-8 pt-6 border-t border-gray-200 text-base">
            <p class="font-normal text-[#455A64] mb-2">Password</p>
            <div class="flex items-center gap-4">
                <p class="text-black font-medium">••••••••</p>
                <span class="text-xs text-gray-500 italic">Password tidak dapat ditampilkan untuk keamanan</span>
            </div>
        </div>

        {{-- Kartu Pegawai (jika ada) --}}
        @if(isset($account->employee_card_file) && $account->employee_card_file)
        <div class="mt-8 pt-6 border-t border-gray-200">
            <p class="font-normal text-[#455A64] mb-3">Kartu Pegawai</p>
            <div class="border border-gray-200 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M13 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V9M13 2L20 9M13 2V9H20" stroke="#4CAF50" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-black">{{ basename($account->employee_card_file) }}</p>
                        <p class="text-xs text-gray-500">File kartu pegawai</p>
                    </div>
                </div>
                <a href="{{ $account->employee_card_file }}" target="_blank"
                   class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    Lihat File
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

@push('modals')
<x-modal-delete-account
    :account-id="$account->_id ?? $account->id"
    :account-npp="$account->npp ?? ''" />
@endpush

@endsection
