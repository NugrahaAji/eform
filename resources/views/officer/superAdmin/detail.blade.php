@extends('layouts.admin')
@section('title', 'Detail Cabang | e-Form Bank Lampung')

@section('content')
<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex cursor-pointer items-center text-xs font-normal text-[#607D8B] transition-colors duration-300 hover:text-slate-800">
            <a href="#">Manajemen Cabang</a>
            <span class="pointer-events-none mx-2 text-[#607D8B]">
                / Detail Cabang
            </span>
            </li>
        </ol>
    </nav>


    {{-- Page Title --}}
    <h1 class="text-xl font-medium text-[#000]">
        Manajemen Cabang
    </h1>
    <p class="text-base font-normal text-[#607D8B] mb-[27px]">
        Mengelola Data Seluruh Cabang Bank Lampung
    </p>

    {{-- Card Detail Cabang --}}
    <div class="bg-white border border-[#E0E0E0] w-full rounded-2xl p-6 shadow-sm mb-4">

        {{-- Header --}}
        <div x-data class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-base font-bold text-[#212121]">
                    Kantor Pusat Bank Lampung
                </h2>
                <p class="text-sm font-normal text-[#757575]">
                    Kode Cabang : BL-001
                </p>
            </div>

            <button @click.prevent="window.dispatchEvent(new Event('open-modal-detail'))" class="cursor-pointer flex items-center gap-2 text-base font-medium text-[#757575] hover:text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M17.414 2.58606C17.0389 2.21112 16.5303 2.00049 16 2.00049C15.4697 2.00049 14.9611 2.21112 14.586 2.58606L7 10.1721V13.0001H9.828L17.414 5.41406C17.7889 5.03901 17.9996 4.53039 17.9996 4.00006C17.9996 3.46973 17.7889 2.96112 17.414 2.58606Z" fill="#4CAF50"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="#4CAF50"/>
                </svg>
                Edit
            </button>
        </div>

        {{-- Info --}}
        <div class="space-y-[6px] text-sm font-normal text-[#263238] mb-[18px]">
            <p><span class="font-medium">Alamat :</span> Jl. Wolter Monginsidi No.182</p>
            <p><span class="font-medium">Kota :</span> Bandar Lampung</p>
        </div>

        {{-- Bekukan --}}
        <button
            class="flex items-center gap-2 px-2 py-1 text-base font-medium text-[#E53935] bg-red-50 rounded-sm hover:bg-red-100 transition">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M12 15V17M6 21H18C18.5304 21 19.0391 20.7893 19.4142 20.4142C19.7893 20.0391 20 19.5304 20 19V13C20 12.4696 19.7893 11.9609 19.4142 11.5858C19.0391 11.2107 18.5304 11 18 11H6C5.46957 11 4.96086 11.2107 4.58579 11.5858C4.21071 11.9609 4 12.4696 4 13V19C4 19.5304 4.21071 20.0391 4.58579 20.4142C4.96086 20.7893 5.46957 21 6 21ZM16 11V7C16 5.93913 15.5786 4.92172 14.8284 4.17157C14.0783 3.42143 13.0609 3 12 3C10.9391 3 9.92172 3.42143 9.17157 4.17157C8.42143 4.92172 8 5.93913 8 7V11H16Z" stroke="#E53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Bekukan Cabang
        </button>
    </div>

    {{-- Card Daftar Pegawai --}}
    <div class="bg-white border border-[#E0E0E0] w-full rounded-2xl p-6 shadow-sm">

        {{-- Header --}}
        <div class="mb-9">
            <h2 class="text-base font-bold text-[#212121]">
                Daftar Pegawai
            </h2>
            <p class="text-sm font-normal text-[#757575]">
                5 Pegawai
            </p>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-xs font-normal">
                <thead>
                    <tr class="text-[#607D8B] border-b border-gray-300">
                        <th class="text-left py-3 px-2">
                            <div class="flex items-center gap-2">
                                <span>No</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Nama</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Role</span> 
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>  
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Email</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2 ">NPP</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @for ($i = 1; $i <= 5; $i++)
                    <tr class="border-b-gray-300 text-black text-lg font-normal">
                        <td class="text-left py-4 px-2">{{ $i }}.</td>
                        <td class="text-center py-4 px-2">Hasbah Ringga</td>
                        <td class="text-center py-4 px-2">Kepala Cabang</td>
                        <td class="text-center py-4 px-2">hasbahringga@gmail.com</td>
                        <td class="py-4 px-2 text-center">123456</td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-between mt-11 text-sm font-normal text-[#607D8B]">
            <p>Menampilkan 1 sampai 5 dari 5 data</p>

            <div class="flex items-center gap-4">
                <button class="p-2 flex items-center justify-center border border-[#ECEFF1] rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.7068 5.29279C12.8943 5.48031 12.9996 5.73462 12.9996 5.99979C12.9996 6.26495 12.8943 6.51926 12.7068 6.70679L9.41379 9.99979L12.7068 13.2928C12.8889 13.4814 12.9897 13.734 12.9875 13.9962C12.9852 14.2584 12.88 14.5092 12.6946 14.6946C12.5092 14.88 12.2584 14.9852 11.9962 14.9875C11.734 14.9897 11.4814 14.8889 11.2928 14.7068L7.29279 10.7068C7.10532 10.5193 7 10.265 7 9.99979C7 9.73462 7.10532 9.48031 7.29279 9.29279L11.2928 5.29279C11.4803 5.10532 11.7346 5 11.9998 5C12.265 5 12.5193 5.10532 12.7068 5.29279Z" fill="#607D8B"/>
                    </svg>
        
                </button>
                <span>Page 1 of 2</span>
                <button class="p-2 flex items-center justify-center border border-[#ECEFF1] rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.29279 14.7069C7.10532 14.5194 7 14.2651 7 13.9999C7 13.7348 7.10532 13.4804 7.29279 13.2929L10.5858 9.99992L7.29279 6.70692C7.11063 6.51832 7.00983 6.26571 7.01211 6.00352C7.01439 5.74132 7.11956 5.49051 7.30497 5.3051C7.49038 5.11969 7.74119 5.01452 8.00339 5.01224C8.26558 5.00997 8.51818 5.11076 8.70679 5.29292L12.7068 9.29292C12.8943 9.48045 12.9996 9.73475 12.9996 9.99992C12.9996 10.2651 12.8943 10.5194 12.7068 10.7069L8.70679 14.7069C8.51926 14.8944 8.26495 14.9997 7.99979 14.9997C7.73462 14.9997 7.48031 14.8944 7.29279 14.7069Z" fill="#263238"/>
                    </svg>
                </button>
            </div>
        </div>

    </div>
</div>

@push('modals')
<x-modal-detail-office />
@endpush

@endsection