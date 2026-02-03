@extends('layouts.admin')
@section('title', 'Tambah Akun | e-Form Bank Lampung')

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
                <span class="text-black font-medium">Tambah</span>
            </li>
        </ol>
    </nav>

    {{-- HEADER --}}
    <h1 class="text-xl font-medium text-[#000]">Tambah Akun Manual</h1>
    <p class="text-base font-normal text-[#607D8B] mb-5">Membuat akun pegawai baru secara manual</p>

    {{-- CARD --}}
    <div class="bg-white border border-[#E0E0E0] rounded-2xl px-9 py-8">

        <div x-data class="flex items-center justify-between mb-[42px]">
            <h2 class="text-xl font-semibold text-[#212121]">Tambah Akun</h2>
            <button @click.prevent="window.dispatchEvent(new Event('open-modal-import'))"
                class="cursor-pointer p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-[10px] text-base font-normal hover:opacity-90 transition">
                Import dari Proposal
            </button>
        </div>

        <form id="form-add-account" action="{{ route('admin.account.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- LEFT --}}
                <div class="space-y-6">
                    <div>
                        <label class="text-base font-normal text-[#757575]">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Masukan Nama Lengkap"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="contoh@gmail.com"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('email') border-red-500 @enderror">
                        @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Role <span class="text-red-600">*</span></label>
                        <select name="role" class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('role') border-red-500 @enderror">
                            <option value="" disabled selected>Pilih Role Pegawai</option>
                            <option value="HELPDESK" {{ old('role') == 'HELPDESK' ? 'selected' : '' }}>Helpdesk</option>
                            <option value="FO" {{ old('role') == 'FO' ? 'selected' : '' }}>Funding Officer</option>
                            <option value="SUPER_ADMIN" {{ old('role') == 'SUPER_ADMIN' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                        @error('role') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Password <span class="text-red-600">*</span></label>
                        <div class="relative">
                            <input type="password" name="password" id="passwordInput"
                                placeholder="Minimal 6 Karakter"
                                class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('password') border-red-500 @enderror">
                            <span onclick="togglePasswordInput()" class="absolute right-3 top-[calc(50%+2px)] -translate-y-1/2 text-gray-500 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.45703 12C3.73103 7.943 7.52203 5 11.999 5C16.477 5 20.267 7.943 21.541 12C20.267 16.057 16.477 19 11.999 19C7.52203 19 3.73103 16.057 2.45703 12Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                        @error('password') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Konfirmasi Password <span class="text-red-600">*</span></label>
                        <input type="password" name="password_confirmation"
                            placeholder="Ulang password"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                    </div>
                </div>

                {{-- RIGHT --}}
                <div class="space-y-6">
                    <div>
                        <label class="text-base font-normal text-[#757575]">Username <span class="text-red-600">*</span></label>
                        <input type="text" name="username" value="{{ old('username') }}"
                            placeholder="Masukan username"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('username') border-red-500 @enderror">
                        @error('username') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Kantor Cabang <span class="text-red-600">*</span></label>
                        <select name="office_code" class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('office_code') border-red-500 @enderror">
                            <option value="" disabled selected>Pilih Kantor Cabang</option>
                            @foreach($offices as $office)
                                <option value="{{ $office->office_code }}" {{ old('office_code') == $office->office_code ? 'selected' : '' }}>
                                    {{ $office->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('office_code') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">NPP <span class="text-red-600">*</span></label>
                        <input type="text" name="npp" value="{{ old('npp') }}"
                            placeholder="Nomor Pokok Pegawai"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('npp') border-red-500 @enderror">
                        @error('npp') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- UPLOAD --}}
                    <div>
                        <label class="text-base font-normal text-[#546E7A]">
                            Upload Kartu Pegawai <span class="text-[#90A4AE]">(Opsional)</span>
                        </label>
                        <div class="mt-2 border-2 border-dashed border-[#CBD0DC] rounded-3xl p-8 flex flex-col items-center justify-center text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                                <path d="M8.75168 20.0004C7.52045 20.0018 6.332 19.5488 5.41402 18.7283C4.49603 17.9078 3.91307 16.7774 3.77682 15.5537C3.64056 14.3301 3.96059 13.0991 4.6756 12.0968C5.3906 11.0944 6.4503 10.3911 7.65168 10.1217C7.30408 8.50052 7.61471 6.80769 8.51524 5.41559C9.41576 4.02348 10.8324 3.04612 12.4536 2.69853C14.0747 2.35093 15.7675 2.66156 17.1596 3.56208C18.5517 4.46261 19.5291 5.87926 19.8767 7.5004H20.0017C21.5516 7.49884 23.0468 8.07325 24.1971 9.11212C25.3473 10.151 26.0706 11.5802 26.2263 13.1223C26.3821 14.6644 25.9593 16.2093 25.04 17.4572C24.1208 18.7051 22.7706 19.567 21.2517 19.8754M18.7517 16.2504L15.0017 12.5004M15.0017 12.5004L11.2517 16.2504M15.0017 12.5004V27.5004" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <p class="mt-6 text-base font-normal text-[#292D32]">Pilih file atau seret dan lepaskan di sini</p>
                            <p class="text-base font-normal text-[#A9ACB4] mt-4">Format JPG, PNG, PDF • Maksimal 50 MB</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-4 p-3 mt-6">
                <a href="{{ route('admin.account') }}" class="p-3 text-base font-normal text-[#000] hover:text-gray-600 transition">Batal</a>
                <button type="submit"
                    class="p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-lg text-base font-normal hover:opacity-90 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePasswordInput() {
        const input = document.getElementById('passwordInput');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>

@push('modals')
<x-modal-import-proposal />
@endpush

@endsection
