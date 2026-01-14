@extends('layouts.admin')
@section('title', 'Beranda Teller | e-Form Bank Lampung')
@section('content')

<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

<nav aria-label="breadcrumb" class="mb-6">
  <ol class="flex w-full flex-wrap items-center rounded-md">
    <li class="flex cursor-pointer items-center text-xs font-normal text-[#607D8B] transition-colors duration-300 hover:text-slate-800">
      <a href="#">Beranda</a>
      <span class="pointer-events-none mx-2 text-[#607D8B]">
        /
      </span>
    </li>
  </ol>
</nav>

<div>
    <h1 class="text-xl font-medium text-black">Beranda</h1>
    <h1 class="text-base font-normal text-[#607D8B]">Selamat datang di Beranda Helpdesk, ringkasan pengajuan dan statistik</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-5">
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Total Cabang</h1>
            <h1 class="text-2xl font-semibold text-black">4</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit  text-sm">
            <span class="font-semibold">+1</span>
        </div>
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengajuan Kredit Baru</h1>
            <h1 class="text-2xl font-semibold text-black">4</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+1</span>
        </div>
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Proposal Yang Belum Terbaca</h1>
            <h1 class="text-2xl font-semibold text-black">2</h1>
        </div>
        <!-- <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+84%</span> dari total
        </div> -->
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan Baru</h1>
            <h1 class="text-2xl font-semibold text-black">1</h1>
        </div>
        <!-- <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit  text-sm">
            <span class="font-semibold">+20%</span> dari bulan lalu
        </div> -->
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Total Akun Pegawai</h1>
            <h1 class="text-2xl font-semibold text-black">20</h1>
        </div>
        <!-- <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+16%</span> dari total
        </div> -->
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Cabang Aktif</h1>
            <h1 class="text-2xl font-semibold text-black">5</h1>
        </div>
        <!-- <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+84%</span> dari total
        </div> -->
    </div>
</div>

<section class="relative flex flex-col w-full h-full text-slate-500 bg-white shadow-sm rounded-xl bg-clip-border mt-6">
  <div class="relative mx-4 mt-4 overflow-hidden text-slate-500 bg-white rounded-none bg-clip-border">
    <div class="flex items-center justify-between gap-8 mb-6">
      <div>
        <h5
          class="block text-xl antialiased font-medium leading-snug tracking-normal text-black">
          Aktivitas Terbaru
        </h5>
        <p class="block text-sm antialiased font-normal leading-relaxed text-slate-500">
          Lihat Seluruh Aktivitas
        </p>
      </div>
    </div>

    <div class="flex justify-between mb-[18px]">
            <div class="relative w-[316px]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.39961 3.19998C4.6323 3.19998 3.19961 4.63266 3.19961 6.39998C3.19961 8.16726 4.6323 9.59998 6.39961 9.59998C8.16689 9.59998 9.59961 8.16726 9.59961 6.39998C9.59961 4.63266 8.16689 3.19998 6.39961 3.19998ZM1.59961 6.39998C1.59961 3.74901 3.74864 1.59998 6.39961 1.59998C9.05057 1.59998 11.1996 3.74901 11.1996 6.39998C11.1996 7.43664 10.871 8.39654 10.3122 9.18118L14.1653 13.0343C14.4777 13.3467 14.4777 13.8533 14.1653 14.1657C13.8529 14.4781 13.3463 14.4781 13.0339 14.1657L9.18081 10.3125C8.39617 10.8713 7.43627 11.2 6.39961 11.2C3.74864 11.2 1.59961 9.05094 1.59961 6.39998Z" fill="#757575"/>
                </svg>
                <input type="text" class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded-md text-sm font-normal focus:ring-1 focus:ring-[#155DFC] focus:outline-none" placeholder="Search">
            </div>

  </div>
  <div class="overflow-x-auto">
            <table class="w-full text-xs font-normal">
                <thead>
                    <tr class="text-[#607D8B] border-b border-t border-gray-300">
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
                                    <span>Waktu</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Jenis Aktifitas</span> 
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>  
                            </div>
                        </th>
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-center w-full">
                                    <span>Peran/Nasabah</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0008 15.1417L7.35911 12.5L6.18411 13.675L10.0008 17.5L13.8258 13.675L12.6424 12.5L10.0008 15.1417ZM10.0008 4.85833L12.6424 7.5L13.8174 6.325L10.0008 2.5L6.17578 6.325L7.35911 7.5L10.0008 4.85833Z" fill="#78909C"/>
                                </svg>
                            </div>
                        </th>
                        <th class="text-center py-3 px-2 ">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @for ($i = 1; $i <= 7; $i++)
                    <tr class="border-b-gray-300 text-black text-lg font-normal">
                        <td class="text-left py-4 px-2">{{ $i }}.</td>
                        <td class="text-center py-4 px-2">BL-01</td>
                        <td class="text-center py-4 px-2">Kantor Pusat Bank Lampung</td>
                        <td class="text-center py-4 px-2">Pengajuan Kredit Baru</td>
                        <td class="text-center py-4 px-2">
                            <div class="flex items-center justify-center">
                                <div class="flex items-center justify-start w-1/2 gap-3">
                                @if ($i % 3 == 0)
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                                </svg>
                                <span>Dibekukan</span>
                                @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
                                </svg>
                                <span>{{ $i % 2 == 0 ? 'Selesai' : 'Aktif' }}</span>
                                @endif
                            </div>
                            </div>
                        </td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>

      <div class="flex items-center justify-between mt-11 mb-8 text-sm font-normal text-[#607D8B]">
            <p>Menampilkan 1 sampai 10 dari 12 data</p>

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
</section>
</div>
@endsection
