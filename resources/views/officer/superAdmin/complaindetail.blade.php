@extends('layouts.admin')
@section('title', 'Detail Pengaduan | e-Form Bank Lampung')
@section('content')

<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins overflow-x-hidden">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex items-center text-xs font-normal text-[#607D8B]">
                <a href="#">Pengaduan</a>
                <span class="mx-2">/</span>
                <a href="#">Pengajuan</a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Detail</span>
            </li>
        </ol>
    </nav>


    {{-- Title --}}
    <div class="mb-3">
        <h1 class="text-xl font-medium text-black">Detail Pengaduan</h1>
        <p class="text-base font-normal text-[#607D8B]">Detail Data Pengaduan</p>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-4 md:px-9 py-7">

        <div class="flex flex-wrap items-start justify-between gap-3 mb-[34px]">
            <h1 class="text-xl font-semibold text-[#212121]">Detail Pengaduan</h1>

            <button class="bg-red-50 text-[#E53935] px-2 py-2 rounded-sm text-xs font-medium flex items-center gap-[2px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M10 11V17M14 11V17M4 7H20M19 7L18.133 19.142C18.0971 19.6466 17.8713 20.1188 17.5011 20.4636C17.1309 20.8083 16.6439 21 16.138 21H7.862C7.35614 21 6.86907 20.8083 6.49889 20.4636C6.1287 20.1188 5.90292 19.6466 5.867 19.142L5 7H19ZM15 7V4C15 3.73478 14.8946 3.48043 14.7071 3.29289C14.5196 3.10536 14.2652 3 14 3H10C9.73478 3 9.48043 3.10536 9.29289 3.29289C9.10536 3.48043 9 3.73478 9 4V7H15Z" stroke="#E53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Hapus
            </button>
        </div>

        {{-- Data Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-[427px] text-base">

            <div class="space-y-2">
                <div>
                    <p class="font-normal text-[#757575]">Nama Lengkap</p>
                    <p class="font-medium text-black">Budiman</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Email</p>
                    <p class="font-medium text-black break-all">budimanganteng@gmail.com</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Subjek Pengaduan</p>
                    <p class="font-medium text-black">Kartu ATM Tertelan</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Tanggal Pengaduan</p>
                    <p class="font-medium text-black">08-01-2026, 10:23</p>
                </div>
            </div>

            <div class="space-y-2">
                <div>
                    <p class="font-normal text-[#757575]">Nomor Rekening</p>
                    <p class="font-medium text-black break-all">1923-129231-1232</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Nomor Telepon</p>
                    <p class="font-medium text-black break-all">081912378412</p>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-4 text-base">
            <p class="mt-7 font-normal text-[#455A64] mb-2">Detail Pengaduan</p>
            <p class="text-black font-medium break-all">
                Kartu ATM saya tertelan di mesin ATM Cabang Tanjung Karang. Bagaimana cara mengambilnya?
            </p>
        </div>

    </div>

    {{-- Response Box --}}
    <div class="mt-5 bg-[#FEF3C6] rounded-2xl px-4 md:px-9 py-7">
        <h1 class="text-xl font-semibold text-[#212121] mb-4">Respon Dari : -</h1>
        <p class="text-lg font-normal text-[#627084]">Belum ada jawaban dari helpdesk</p>
    </div>

</div>
@endsection
