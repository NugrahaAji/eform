@extends('layouts.admin')
@section('title', 'Detail Pengaduan | e-Form Bank Lampung')
@section('content')

<div class="px-3 sm:px-4 lg:px-6 py-6 min-h-[calc(100vh-80px)] font-poppins">

<x-breadcrumb :links="$breadcrumbs" />

    {{-- Title --}}
    <div class="mb-3">
        <h1 class="text-lg sm:text-xl font-medium text-black">Detail Pengaduan</h1>
        <p class="text-sm sm:text-base font-normal text-[#607D8B]">Informasi lengkap pengaduan</p>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-4 sm:px-7 lg:px-9 py-7">

        <div class="flex items-start justify-between mb-[34px]">
            <h1 class="text-base sm:text-xl font-semibold text-[#212121]">Informasi Pengaduan</h1>

        </div>

        {{-- Data Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-24 text-sm sm:text-base">

            <div class="space-y-4">
                <div>
                    <p class="font-normal text-[#757575]">Nama Lengkap</p>
                    <p class="font-medium text-black">{{ $complaint['name'] }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Email</p>
                    <p class="font-medium text-black">{{ $complaint['email'] }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Subjek Pengaduan</p>
                    <p class="font-medium text-black">{{ $complaint['subject'] }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Tanggal Pengaduan</p>
                    <p class="font-medium text-black">
                        {{ $complaint['created_at'] ? \Carbon\Carbon::parse($complaint['created_at'])->format('d-m-Y, H:i') : '-' }}
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="font-normal text-[#757575]">Nomor Rekening</p>
                    <p class="font-medium text-black">{{ $complaint['rekening'] }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Nomor Telepon</p>
                    <p class="font-medium text-black">{{ $complaint['phone'] }}</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Status</p>
                    <p class="font-medium text-black">
                        @if ($complaint['status'] === 'SUBMITTED')
                        <span class="flex items-center gap-2 text-sm sm:text-base font-normal text-[#000]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                            </svg>
                            Belum Selesai
                        </span>
                        @else
                        <span class="flex items-center gap-2 text-sm sm:text-base font-normal text-[#000]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
                            </svg>
                            Selesai
                        </span>
                        @endif
                    </p>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-6 pt-6 text-sm sm:text-base">
            <p class="font-normal text-[#455A64] mb-2">Detail Pengaduan</p>
            <p class="text-black">{{ $complaint['detail'] }}</p>
        </div>

    </div>

@if($complaint['status'] === "SUBMITTED")
    {{-- Kirim Respon --}}
    <div class="mt-6 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-4 sm:px-7 lg:px-9 py-7">

        <h1 class="text-base sm:text-xl font-semibold text-[#212121] mb-6">
            Kirim Respon
        </h1>

        <form action="{{ route('helpdesk.respond', $complaint['id']) }}" class="flex items-end flex-col" method="POST">
            @csrf
            @method('POST')
            <div class="mb-6 w-full">
                <label class="block text-sm font-normal text-[#455A64] mb-2">
                    Pesan Balasan
                </label>

                <textarea
                    name="response_text"
                    placeholder="Tuliskan respon untuk pengaduan ini"
                    class="w-full px-4 py-3 border border-[#B0BEC5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#155DFC] transition min-h-36.5"
                    required
                ></textarea>
            </div>

            <button type="submit"
                class="pl-4 pr-3 py-4 rounded-[10px] text-sm sm:text-base bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white font-normal hover:shadow-md transition flex items-center gap-2">
                Kirim
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none">
                    <path d="M17 1L8 10" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <path d="M17 1L11 17L8 10L1 7L17 1Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </form>

    </div>
@else
    {{-- Response Already Sent --}}
    <div class="mt-6 bg-[#E8F5E9] border border-[#A5D6A7] px-4 sm:px-7 rounded-2xl lg:px-9 py-7">

        <h1 class="text-base sm:text-lg font-semibold text-[#1B5E20] mb-3">
            Respon Admin
        </h1>

        <p class="text-[#2E7D32]">
            {{ $complaint['response_text'] ?? 'Belum ada respon' }}
        </p>

        <p class="text-sm text-[#558B2F] mt-3">
            Dijawab pada: {{ $complaint['response_date'] ? \Carbon\Carbon::parse($complaint['response_date'])->format('d-m-Y, H:i') : '-' }}
        </p>
    </div>
@endif

</div>
@endsection
