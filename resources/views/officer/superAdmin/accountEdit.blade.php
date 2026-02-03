@extends('layouts.admin')
@section('title', 'Edit Akun | e-Form Bank Lampung')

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
                <a href="{{ route('admin.account.detail', $account['id']) }}" class="hover:text-slate-800 transition">Detail</a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Edit</span>
            </li>
        </ol>
    </nav>

    {{-- ERROR MESSAGES --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Error:</strong>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <h1 class="text-xl font-medium text-[#000]">Edit Akun</h1>
    <p class="text-base font-normal text-[#607D8B] mb-5">Perbarui Data Akun</p>

    {{-- CARD --}}
    <div class="bg-white border border-[#E0E0E0] rounded-2xl px-9 py-8">

        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl font-semibold text-[#212121]">Data Akun</h2>

            <div class="flex justify-end gap-4 p-3">
                <a href="{{ route('admin.account.detail', $account['id']) }}"
                   class="p-3 text-base font-normal text-[#000] hover:text-gray-600 transition">
                    Batal
                </a>

                {{-- Tombol Simpan — pakai vanilla JS dispatch karena di luar scope Alpine --}}
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-modal-edit'))"
                        class="cursor-pointer p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-lg text-base font-normal hover:opacity-90 transition">
                    Simpan
                </button>
            </div>
        </div>

        <form id="form-edit-account" action="{{ route('admin.account.update', $account['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- LEFT --}}
                <div class="space-y-6">
                    <div>
                        <label class="text-base font-normal text-[#757575]">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $account['name']) }}"
                            placeholder="Masukan Nama Lengkap"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $account['email']) }}"
                            placeholder="contoh@gmail.com"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('email') border-red-500 @enderror">
                        @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Role <span class="text-red-600">*</span></label>
                        <select name="role" class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('role') border-red-500 @enderror">
                            <option value="" disabled>Pilih Role Pegawai</option>
                            <option value="HELPDESK" {{ old('role', $account['role']) == 'HELPDESK' ? 'selected' : '' }}>Helpdesk</option>
                            <option value="FO" {{ old('role', $account['role']) == 'FO' ? 'selected' : '' }}>Funding Officer</option>
                            <option value="SUPER_ADMIN" {{ old('role', $account['role']) == 'SUPER_ADMIN' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                        @error('role') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Password <span class="text-[#90A4AE]">(Opsional)</span></label>
                        <div class="relative">
                            <input type="password" name="password" id="passwordInput"
                                placeholder="Kosongkan jika tidak berubah"
                                class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                            <span onclick="togglePasswordInput()" class="absolute right-3 top-[calc(50%+2px)] -translate-y-1/2 text-gray-500 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.45703 12C3.73103 7.943 7.52203 5 11.999 5C16.477 5 20.267 7.943 21.541 12C20.267 16.057 16.477 19 11.999 19C7.52203 19 3.73103 16.057 2.45703 12Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT --}}
                <div class="space-y-6">
                    <div>
                        <label class="text-base font-normal text-[#757575]">Username <span class="text-red-600">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $account['username']) }}"
                            placeholder="Masukan username"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('username') border-red-500 @enderror">
                        @error('username') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Kantor Cabang <span class="text-red-600">*</span></label>
                        <select name="office_code" class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('office_code') border-red-500 @enderror">
                            <option value="" disabled>Pilih Kantor Cabang</option>
                            @foreach($offices as $office)
                                <option value="{{ $office->office_code }}"
                                    {{ old('office_code', $account['office_code']) == $office->office_code ? 'selected' : '' }}>
                                    {{ $office->name }} ({{ $office->office_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('office_code') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">NPP <span class="text-red-600">*</span></label>
                        <input type="text" name="npp" value="{{ old('npp', $account['npp']) }}"
                            placeholder="Nomor Pokok Pegawai"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none @error('npp') border-red-500 @enderror">
                        @error('npp') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- HIDDEN: Nilai diisi dari modal sebelum form di-submit --}}
                    <input type="hidden" name="confirm_npp" id="hidden_confirm_npp" value="">
                </div>
            </div>
        </form>
    </div>

    {{-- Modal Edit Account — di-render di sini, masih di dalam @section('content') --}}
    <x-modal-edit-account
        :account-id="$account['id']"
        :account-npp="$account['npp']" />

</div>
@endsection

@push('scripts')
<script>
    function togglePasswordInput() {
        const input = document.getElementById('passwordInput');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush
