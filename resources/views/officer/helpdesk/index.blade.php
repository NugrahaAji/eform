@extends('layouts.admin')
@section('title', 'Pengaduan | e-Form Bank Lampung')

@section('content')
<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

<nav aria-label="breadcrumb" class="mb-6">
    <ol class="flex w-full flex-wrap items-center rounded-md">
        <li class="flex items-center text-xs font-normal text-[#607D8B]">
            <a href="#">Beranda</a>
            <span class="mx-2">/</span>
        </li>
    </ol>
</nav>

<h1 class="text-xl font-medium text-[#000]">
    Pengaduan
</h1>
<p class="text-base font-normal text-[#607D8B] mb-3">
    Selamat datang di Beranda Helpdesk Ringkasan Pengaduan Bank Lampung
</p>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-5 mb-5">
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan</h1>
            <h1 class="text-2xl font-semibold text-black">{{ $complaintTotals }}</h1>
        </div>
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan Selesai</h1>
            <h1 class="text-2xl font-semibold text-black">{{ $complaintCompleteds }}</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+ {{ $complaintTodayCompleteds }}</span> dari kemarin
        </div>
        <!-- <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+1</span>
        </div> -->
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan Masuk</h1>
            <h1 class="text-2xl font-semibold text-black">{{ $complaintSubmittedes }}</h1>
        </div>
        <div class="bg-amber-100/70 text-amber-500 py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+ {{ $complaintTodaySubmittedes }}</span> dari kemarin
        </div>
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

<div class="mb-4">
    <div class="relative w-[316px] bg-white">
        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2"
            viewBox="0 0 16 16" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.39961 3.2C4.6323 3.2 3.19961 4.63269 3.19961 6.4C3.19961 8.16728 4.6323 9.6 6.39961 9.6C8.16689 9.6 9.59961 8.16728 9.59961 6.4C9.59961 4.63269 8.16689 3.2 6.39961 3.2ZM1.59961 6.4C1.59961 3.74903 3.74864 1.6 6.39961 1.6C9.05057 1.6 11.1996 3.74903 11.1996 6.4C11.1996 7.43666 10.871 8.39656 10.3122 9.1812L14.1653 13.0343C14.4777 13.3467 14.4777 13.8533 14.1653 14.1657C13.8529 14.4781 13.3463 14.4781 13.0339 14.1657L9.18081 10.3126C8.39617 10.8714 7.43627 11.2 6.39961 11.2C3.74864 11.2 1.59961 9.05096 1.59961 6.4Z" fill="#757575"/>
        </svg>
        <input type="text"
            class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded-lg text-sm font-normal focus:ring-1 focus:ring-[#155DFC] focus:outline-none"
            placeholder="Cari nama, email atau subjek...">
    </div>
</div>



<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

@for ($i = 1; $i <= 8; $i++)
<div class="bg-white border border-[#E0E0E0] rounded-lg p-5 flex justify-between">
    <div class="space-y-2 ">
        <h3 class="text-base font-bold text-[#212121]">
            {{ $i % 2 == 0 ? 'Mahmud' : 'Budiman' }}
        </h3>
        <p class="text-base font-normal text-[#757575] mb-4">
            {{ $i % 2 == 0 ? 'mahmud981@gmail.com' : 'budimanganteng@gmail.com' }}
        </p>

        <p class="text-base font-medium ">
            <span class="text-[#757575]">Nomor Telepon:</span>
            <span class="font-medium text-[#212121  ]">
                {{ $i % 2 == 0 ? '081976534511' : '081912378412' }}
            </span>
        </p>

        <p class="text-base font-medium flex items-start">
            <span class="text-[#757575] inline-block">Subjek Pengaduan:</span>
            <span class="font-medium text-[#212121] inline-block">
                {{ $i % 2 == 0 ? 'Lupa PIN Kartu ATM' : 'Kartu ATM Tertelan' }}
            </span>
        </p>

        <p class="text-xs font-normal text-[#757575]">
            08-01-2026 10:23
        </p>
    </div>

    <div class="flex flex-col items-end justify-between">
        {{-- STATUS --}}
        @if ($i % 2 == 0)
        <span class="flex items-center gap-2 text-base font-normal text-[#000]">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
            </svg>
            Belum selesai
        </span>
        @else
        <span class="flex items-center gap-2 text-base font-normal text-[#000]">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
            </svg>
            Selesai
        </span>
        @endif

        {{-- BUTTON --}}
        <button class="flex items-center gap-1 px-2 py-1.5 bg-[#FFEBEE] text-[#E53935] rounded-md text-xs font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M10 11V17M14 11V17M4 7H20M19 7L18.133 19.142C18.0971 19.6466 17.8713 20.1188 17.5011 20.4636C17.1309 20.8083 16.6439 21 16.138 21H7.862C7.35614 21 6.86907 20.8083 6.49889 20.4636C6.1287 20.1188 5.90292 19.6466 5.867 19.142L5 7H19ZM15 7V4C15 3.73478 14.8946 3.48043 14.7071 3.29289C14.5196 3.10536 14.2652 3 14 3H10C9.73478 3 9.48043 3.10536 9.29289 3.29289C9.10536 3.48043 9 3.73478 9 4V7H15Z" stroke="#E53935" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Hapus
        </button>
    </div>
</div>
@endfor
</div> {{-- end grid --}}

<div class="flex justify-end gap-4 p-3">
                <button type="submit"
                    class="p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-lg text-base font-normal hover:bg-blue-700 transition">
                    Lihat Seluruh Pengaduan
                </button>
            </div>

</div> {{-- end card --}}
</div>
</div>
@endsection
