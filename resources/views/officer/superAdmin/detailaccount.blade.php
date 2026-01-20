@extends('layouts.admin')
@section('title', 'Detail Pengaduan | e-Form Bank Lampung')
@section('content')

<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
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


    {{-- Title --}}
    <div class="mb-3">
        <h1 class="text-xl font-medium text-black">Detail Akun</h1>
        <p class="text-base font-normal text-[#607D8B]">Detail Data Akun</p>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl px-9 py-7">

        <div x-data class="flex items-start justify-between mb-[34px]">
            <h1 class="text-xl font-semibold text-[#212121]">Detail Akun</h1>
            
            <div class="flex items-center justify-center gap-2">
                <a href="{{url ('/edit-akun')}}"class="cursor-pointer bg-white hover:bg-gray-100 px-4 py-2 rounded-sm text-xs font-medium flex items-center gap-[2px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 20 20" fill="none">
                        <path d="M17.414 2.58606C17.0389 2.21112 16.5303 2.00049 16 2.00049C15.4697 2.00049 14.9611 2.21112 14.586 2.58606L7 10.1721V13.0001H9.828L17.414 5.41406C17.7889 5.03901 17.9996 4.53039 17.9996 4.00006C17.9996 3.46973 17.7889 2.96112 17.414 2.58606Z" fill="#4CAF50"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="#4CAF50"/>
                    </svg>
                    Edit
                </a>

                <button @click.prevent="window.dispatchEvent(new Event('open-modal-delete'))" class="cursor-pointer bg-red-50 text-[#E53935] px-2 py-2 rounded-sm text-xs font-medium flex items-center gap-[2px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M10 11V17M14 11V17M4 7H20M19 7L18.133 19.142C18.0971 19.6466 17.8713 20.1188 17.5011 20.4636C17.1309 20.8083 16.6439 21 16.138 21H7.862C7.35614 21 6.86907 20.8083 6.49889 20.4636C6.1287 20.1188 5.90292 19.6466 5.867 19.142L5 7H19ZM15 7V4C15 3.73478 14.8946 3.48043 14.7071 3.29289C14.5196 3.10536 14.2652 3 14 3H10C9.73478 3 9.48043 3.10536 9.29289 3.29289C9.10536 3.48043 9 3.73478 9 4V7H15Z" stroke="#E53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Hapus
                </button>
            </div>
        </div>

        {{-- Data Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-[427px] text-base">

            <div class="space-y-1">
                <div>
                    <p class="font-normal text-[#757575]">Nama Lengkap</p>
                    <p class="font-medium text-black">Budi Santoso</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Email</p>
                    <p class="font-medium text-black">budimanganteng@gmail.com</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Role</p>
                    <p class="font-medium text-black">Kepala Cabang</p>
                </div>
            </div>

            <div class="space-y-2">
                <div>
                    <p class="font-normal text-[#757575]">Username</p>
                    <p class="font-medium text-black">budi.santoso</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">Kode Cabang</p>
                    <p class="font-medium text-black">Bank Lampung Pusat</p>
                </div>
                <div>
                    <p class="font-normal text-[#757575]">NPP</p>
                    <p class="font-medium text-black">1985010001</p>
                </div>
            </div>

        </div>

        <div class="mt-8 text-base">
            <p class="mt-7 font-normal text-[#455A64] mb-2">Password</p>
            <div class="flex items-center gap-10">
                <p class="text-black font-medium">********</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2.45703 12C3.73103 7.943 7.52203 5 11.999 5C16.477 5 20.267 7.943 21.541 12C20.267 16.057 16.477 19 11.999 19C7.52203 19 3.73103 16.057 2.45703 12Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

    </div>

</div>

@push('modals')
<x-modal-delete-account />
@endpush

@endsection
