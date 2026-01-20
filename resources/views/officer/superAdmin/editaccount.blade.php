@extends('layouts.admin')
@section('title', 'Edit Akun | e-Form Bank Lampung')

@section('content')
<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex items-center text-xs font-normal text-[#607D8B]">
                <a href="#">Manajemen Cabang</a>
                <span class="mx-2">/</span>
                <a href="#">Manajemen Akun</a>
                <span class="mx-2">/</span>
                <a href="#">Kelola Akun</a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Detail</span>
            </li>
        </ol>
    </nav>

    {{-- HEADER PAGE --}}
    <h1 class="text-xl font-medium text-[#000]">
        Detail Akun 
    </h1>
    <p class="text-base font-normal text-[#607D8B] mb-5">
        Detail Data Akun
    </p>

    {{-- CARD BESAR --}}
    <div class="bg-white border border-[#E0E0E0] rounded-2xl px-9 py-8">

        {{-- HEADER CARD --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-xl font-semibold text-[#212121]">
                    Data akun
                </h2>
            </div>

            {{-- ACTION BUTTON --}}
            <div x-data class="flex justify-end gap-4 p-3">
                <a href="{{url ('/detail-akun')}}" class="p-3 text-base font-normal text-[#000]">
                    Batal
                </a>
                <button @click.prevent="window.dispatchEvent(new Event('open-modal-edit'))"
                    class=" cursor-pointer p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-lg text-base font-normal hover:bg-blue-700 transition">
                    Simpan
                </button>
            </div>
        </div>

        {{-- FORM --}}
        <form class="space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- LEFT --}}
                <div class="space-y-6">

                    <div>
                        <label class="text-base font-normal text-[#757575]">Nama Lengkap</label>
                        <input type="text" placeholder="Budi Santoso"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Email</label>
                        <input type="email" placeholder="budimanganteng@gmail.com"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Role</label>
                        <select
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                            <option>Pilih Role Pegawai</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Password</label>
                        <div class="relative">
                            <input type="password" placeholder="********"
                                class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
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
                        <label class="text-base font-normal text-[#757575]">Username</label>
                        <input type="text" placeholder="budi.santoso"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">Nama Cabang</label>
                        <input type="text" placeholder="Bank Lampung Pusat"
                            class="w-full mt-1 px-3 py-2 border border-[#CFD8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                    </div>

                    <div>
                        <label class="text-base font-normal text-[#757575]">NPP</label>
                        <input type="text" placeholder="198501001"
                            class="w-full mt-1 px-3 py-2 border border-[#DCF8DC] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none">
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('modals')
<x-modal-edit-account />
@endpush

@endsection
