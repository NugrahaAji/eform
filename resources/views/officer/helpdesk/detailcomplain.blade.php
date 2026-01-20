@extends('layouts.admin')
@section('title', 'Detail Pengaduan | e-Form Bank Lampung')
@section('content')

<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex items-center text-xs font-normal text-[#607D8B]">
                <a href="#">Pengaduan</a>
                <span class="mx-2">/</span>
                <a href="#">Pengajuan</a>
                <span class="mx-2">/</span>
                <a href="#">Kelola  </a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Detail</span>
            </li>
        </ol>
    </nav>


    {{-- Title --}}
    <div class="mb-3">
        <h1 class="text-xl font-medium text-black">Detail Pengaduan</h1>
        <p class="text-base font-normal text-[#607D8B]">Dafyar pengajuan pengaduan yang perlu ditangani</p>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-9 py-7">

        <div class="flex items-start justify-between mb-[34px]">
            <h1 class="text-xl font-semibold text-[#212121]">Detail Pengaduan</h1>
        </div>

        {{-- Data Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-[427px] text-base">

            <div class="space-y-2">
                <div>
                    <p class="font-normal text-[#757575]">Nama Lengkap</p>
                    <p class="font-medium text-black">Budiman</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Email</p>
                    <p class="font-medium text-black">budimanganteng@gmail.com</p>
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
                    <p class="font-medium text-black">1923-129231-1232</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Nomor Telepon</p>
                    <p class="font-medium text-black">081912378412</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Status</p>
                    <div class="flex items-center justify-start w-1/2 gap-3">
                    <p class="font-medium text-black">Belum selesai</p>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                                </svg>
                    </div>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-4 text-base">
            <p class="mt-7 font-normal text-[#455A64] mb-2">Detail Pengaduan</p>
            <p class="text-black font-medium">
                Kartu ATM saya tertelan di mesin ATM Cabang Tanjung Karang. Bagaimana cara mengambilnya?
            </p>
        </div>

    </div>

    {{-- Kirim Respon --}}
<div class="mt-6 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-9 py-7">

    <h1 class="text-xl font-semibold text-[#212121] mb-6">
        Kirim Respon
    </h1>

    {{-- Textarea --}}
    <div class="mb-6">
        <label class="block text-sm font-normal text-[#455A64] mb-2">
            Pesan Balasan
        </label>

        <textarea
            rows="5"
            placeholder="Tuliskan respon untuk pengaduan ini"
            class="w-full px-4 py-3 border border-[#B0BEC5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#155DFC] transition"
        ></textarea>
    </div>

    {{-- Button --}}
    <button 
        type="submit"
        class="w-full py-3 rounded-xl font-medium text-white 
               bg-gradient-to-br from-[#155DFC] to-[#193CB8] 
               hover:brightness-110 transition flex items-center justify-center gap-3"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none">
            <path d="M17 1L8 10" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <path d="M17 1L11 17L8 10L1 7L17 1Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Kirim Balasan
    </button>

</div>


</div>
@endsection
