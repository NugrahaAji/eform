@extends('layouts.admin')
@section('title', 'Kelola Pengaduan | e-Form Bank Lampung')
@section('content')

<div class="px-4 lg:px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md text-xs font-normal text-[#607D8B]">
            <li class="flex items-center">
                <a href="#">Beranda</a>
                <span class="mx-2">/</span>
                <a href="#">Pengaduan</a>
                <span class="mx-2">/</span>
                <span class="text-black font-medium">Kelola</span>
            </li>
        </ol>
    </nav>

    {{-- Title --}}
    <div class="mb-3">
        <h1 class="text-xl font-medium text-black">Kelola Pengaduan</h1>
        <p class="text-base font-normal text-[#607D8B]">
            Daftar pengaduan yang perlu ditangani
        </p>
    </div>

    {{-- Card --}}
    <div class="bg-white border border-[#EEE] shadow-sm rounded-xl">

        {{-- Header Card --}}
        <div class="px-6 lg:px-8 py-4 break-all">
            <h1 class="text-xl font-medium text-black">Tabel Pengaduan</h1>
            <p class="text-sm font-normal text-[#607D8B] mb-6">
                Mengelola seluruh pengaduan
            </p>

            {{-- Search --}}
            <div class="relative w-full sm:w-[300px]">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2"
                    viewBox="0 0 16 16" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.39961 3.19998C4.6323 3.19998 3.19961 4.63266 3.19961 6.39998C3.19961 8.16726 4.6323 9.59998 6.39961 9.59998C8.16689 9.59998 9.59961 8.16726 9.59961 6.39998C9.59961 4.63266 8.16689 3.19998 6.39961 3.19998ZM1.59961 6.39998C1.59961 3.74901 3.74864 1.59998 6.39961 1.59998C9.05057 1.59998 11.1996 3.74901 11.1996 6.39998C11.1996 7.43664 10.871 8.39654 10.3122 9.18118L14.1653 13.0343C14.4777 13.3467 14.4777 13.8533 14.1653 14.1657C13.8529 14.4781 13.3463 14.4781 13.0339 14.1657L9.18081 10.3125C8.39617 10.8713 7.43627 11.2 6.39961 11.2C3.74864 11.2 1.59961 9.05094 1.59961 6.39998Z"
                        fill="#757575"/>
                </svg>

                <input type="text"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md text-sm font-normal focus:ring-1 focus:ring-[#155DFC] focus:outline-none"
                    placeholder="Cari nama,email atau NPP">
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs font-semibold text-[#607D8B] border-b border-[#ECEFF1]">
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
                                    <span>Subjek Pengaduan</span> 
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
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center gap-2 justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>No. Telepon</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Status</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Aksi</span> 
                                </div>
                            </div>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @php
                        $data = [
                            ['Budi Santoso','ATM Tertelan','budi@banklampung.co.id','0812-3456-7890'],
                            ['Siti Nurhaliza','Pelayanan Cabang','siti@banklampung.co.id','0812-3456-7890'],
                            ['Ahmad Fauzi','Gangguan Sistem','fauzi@banklampung.co.id','0812-3456-7890'],
                            ['Dewi Lestari','Layanan Tidak Aktif','dewi@banklampung.co.id','0812-3456-7890'],
                            ['Rudi Hartono','Kesalahan Data Nasabah','rudi@banklampung.co.id','0812-3456-7890'],
                        ];
                    @endphp

                    @foreach($data as $i => $row)
                    <tr class="border-b-gray-300 text-black text-lg font-normal">
                        <td class="text-left py-4 px-4">{{ $i+1 }}.</td>
                        <td class="text-center py-4 px-4">{{ $row[0] }}</td>
                        <td class="text-center py-4 px-4">{{ $row[1] }}</td>
                        <td class="text-center py-4 px-4">{{ $row[2] }}</td>
                        <td class="text-center py-4 px-4">{{ $row[3] }}</td>
                        <td class="text-center py-4 px-4">
                            <div class="flex items-center justify-center gap-3">
                                @if ($i % 3 == 0)
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                                </svg>
                                <span>Belum Selesai </span>
                                @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
                                </svg>
                                <span>Selesai</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center py-4 px-4">
                            <div x-data class="flex items-center justify-center gap-6 lg:gap-8">

                                {{-- Delete --}}
                                <button @click.prevent="window.dispatchEvent(new Event('open-modal-delete'))" class="cursor-pointer text-red-600 hover:text-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M8.33203 9.16667V14.1667M11.6654 9.16667V14.1667M3.33203 5.83333H16.6654M15.832 5.83333L15.1095 15.9517C15.0796 16.3722 14.8914 16.7657 14.583 17.053C14.2745 17.3403 13.8686 17.5 13.447 17.5H6.55036C6.12881 17.5 5.72292 17.3403 5.41444 17.053C5.10595 16.7657 4.91779 16.3722 4.88786 15.9517L4.16536 5.83333H15.832ZM12.4987 5.83333V3.33333C12.4987 3.11232 12.4109 2.90036 12.2546 2.74408C12.0983 2.5878 11.8864 2.5 11.6654 2.5H8.33203C8.11102 2.5 7.89906 2.5878 7.74278 2.74408C7.5865 2.90036 7.4987 3.11232 7.4987 3.33333V5.83333H12.4987Z" stroke="#E53935" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                {{-- Edit --}}
                                <a href="{{url ('/detail-pengaduan')}}" class="text-green-500 hover:text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M17.414 2.58606C17.0389 2.21112 16.5303 2.00049 16 2.00049C15.4697 2.00049 14.9611 2.21112 14.586 2.58606L7 10.1721V13.0001H9.828L17.414 5.41406C17.7889 5.03901 17.9996 4.53039 17.9996 4.00006C17.9996 3.46973 17.7889 2.96112 17.414 2.58606Z" fill="#4CAF50"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="#4CAF50"/>
                                    </svg>
                                </a>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-6 lg:px-8 py-5 text-sm font-normal text-[#607D8B]">
            <p>Menampilkan 1 sampai 5 dari 10 data</p>

            <div class="flex items-center gap-3">
                <button class="cursor-pointer p-2 border border-[#ECEFF1] rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.7068 5.29279C12.8943 5.48031 12.9996 5.73462 12.9996 5.99979C12.9996 6.26495 12.8943 6.51926 12.7068 6.70679L9.41379 9.99979L12.7068 13.2928C12.8889 13.4814 12.9897 13.734 12.9875 13.9962C12.9852 14.2584 12.88 14.5092 12.6946 14.6946C12.5092 14.88 12.2584 14.9852 11.9962 14.9875C11.734 14.9897 11.4814 14.8889 11.2928 14.7068L7.29279 10.7068C7.10532 10.5193 7 10.265 7 9.99979C7 9.73462 7.10532 9.48031 7.29279 9.29279L11.2928 5.29279C11.4803 5.10532 11.7346 5 11.9998 5C12.265 5 12.5193 5.10532 12.7068 5.29279Z" fill="#607D8B"/>
                    </svg>
                </button>
                <span>Page 1 of 2</span>
                <button class="cursor-pointer p-2 border border-[#ECEFF1] rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.29279 14.7069C7.10532 14.5194 7 14.2651 7 13.9999C7 13.7348 7.10532 13.4804 7.29279 13.2929L10.5858 9.99992L7.29279 6.70692C7.11063 6.51832 7.00983 6.26571 7.01211 6.00352C7.01439 5.74132 7.11956 5.49051 7.30497 5.3051C7.49038 5.11969 7.74119 5.01452 8.00339 5.01224C8.26558 5.00997 8.51818 5.11076 8.70679 5.29292L12.7068 9.29292C12.8943 9.48045 12.9996 9.73475 12.9996 9.99992C12.9996 10.2651 12.8943 10.5194 12.7068 10.7069L8.70679 14.7069C8.51926 14.8944 8.26495 14.9997 7.99979 14.9997C7.73462 14.9997 7.48031 14.8944 7.29279 14.7069Z" fill="#263238"/>
                    </svg>
                </button>
            </div>
        </div>

    </div>

</div>

@push('modals')
<x-modal-delete-account />
@endpush

@endsection
