@extends('layouts.admin')
@section('title', 'Dashboard Teller | e-Form Bank Lampung')
@section('content')

<nav aria-label="breadcrumb" class="w-max pt-4">
  <ol class="flex w-full flex-wrap items-center rounded-md py-2">
    <li class="flex cursor-pointer items-center text-xs text-slate-500 transition-colors duration-300 hover:text-slate-800">
      <a href="#">Beranda</a>
      <span class="pointer-events-none mx-2 text-slate-500">
        /
      </span>
    </li>
  </ol>
</nav>

<div>
    <h1 class="text-xl font-medium text-black">Beranda</h1>
    <h1 class="text-base font-normal text-slate-500">Selamat datang di Beranda Helpdesk, ringkasan pengajuan dan statistik</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-5">
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan</h1>
            <h1 class="text-2xl font-semibold text-black">240</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit  text-sm">
            <span class="font-semibold">+20%</span> dari bulan lalu
        </div>
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan terselesaikan</h1>
            <h1 class="text-2xl font-semibold text-black">40</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+16%</span> dari total
        </div>
    </div>
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengaduan belum terselesaikan</h1>
            <h1 class="text-2xl font-semibold text-black">200</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
            <span class="font-semibold">+84%</span> dari total
        </div>
    </div>
</div>

<section class="relative flex flex-col w-full h-full text-slate-500 bg-white shadow-sm rounded-xl bg-clip-border mt-6">
  <div class="relative mx-4 mt-4 overflow-hidden text-slate-500 bg-white rounded-none bg-clip-border">
    <div class="flex items-center justify-between gap-8">
      <div>
        <h5
          class="block text-xl antialiased font-medium leading-snug tracking-normal text-black">
          Tabel Pengaduan
        </h5>
        <p class="block mt-1 text-sm antialiased font-normal leading-relaxed text-slate-500">
          Daftar seluruh pengaduan
        </p>
      </div>
    </div>
<div class="w-fit rounded mt-14 ">
  <div class="relative">
    <select
        class="w-full bg-transparent placeholder:text-black  border border-[#eee] rounded pl-3 py-1 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 focus:shadow-md  cursor-pointer">
        <option value="10">10</option>
        <option value="25">25</option>
        <option value="50">50</option>
        <option value="100">100</option>
    </select>
  </div>
</div>

  </div>
  <div class="p-6 px-0">
    <table class="w-full mt-4 text-left table-auto min-w-max">
      <thead>
        <tr>
          <th
            class="p-4 transition-colors cursor-pointer border-y border-[#eee]">
            <p
              class="flex items-center justify-between gap-2 text-sm antialiased font-normal leading-none text-slate-500">
              No
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
              </svg>
            </p>
          </th>
          <th
            class="p-4 transition-colors cursor-pointer border-y border-[#eee]">
            <p
              class="flex items-center justify-between gap-2 text-sm antialiased font-normal leading-none text-slate-500">
              Nama Customer
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
              </svg>
            </p>
          </th>
          <th
            class="p-4 transition-colors cursor-pointer border-y border-[#eee]">
            <p
              class="flex items-center justify-between gap-2 text-sm antialiased font-normal leading-none text-slate-500">
              Tanggal
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
              </svg>
            </p>
          </th>
          <th
            class="p-4 transition-colors cursor-pointer border-y border-[#eee]">
            <p
              class="flex items-center justify-between gap-2 text-sm antialiased font-normal leading-none text-slate-500">
              Subjek Pengaduan
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
              </svg>
            </p>
          </th>
          <th
            class="p-4 transition-colors cursor-pointer border-y border-[#eee]">
            <p
              class="flex items-center justify-between gap-2 text-sm antialiased font-normal leading-none text-slate-500">
              Status
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
              </svg>
            </p>
          </th>
          <th
            class="p-4 transition-colors cursor-pointer border-y border-[#eee]">
            <p
              class="flex items-center justify-between gap-2 text-sm antialiased font-normal leading-none text-slate-500">
              Aksi
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
              </svg>
            </p>
          </th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="p-4 border-b border-[#eee]">
              <p class="block text-Base antialiased font-normal leading-normal text-black">
                1
              </p>
          </td>
          <td class="p-4 border-b border-[#eee]">
            <div class="flex items-center gap-3">
              <div class="flex flex-col">
                <p class="block text-sm antialiased font-normal leading-normal text-black">
                  John Michael
                </p>
                <p
                  class="block text-Base antialiased font-normal leading-normal text-slate-500">
                  john@creative-tim.com
                </p>
              </div>
            </div>
          </td>
          <td class="p-4 border-b border-[#eee]">
            <p class="block text-sm antialiased font-normal leading-normal text-black">
              23/04/18
            </p>
          </td>
          <td class="p-4 border-b border-[#eee]">
              <p class="block text-sm antialiased font-normal leading-normal text-black">
                ATM tidak mengeluarkan uang
              </p>
          </td>
          <td class="p-4 border-b border-[#eee]">
            <div class="w-max">
              <div
                class="relative items-center px-2 py-1 text-xs font-normal text-black rounded-md select-none whitespace-nowrap flex gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
                </svg>
                <span class="">Selesai</span>
              </div>
            </div>
          </td>
          <td class="p-4 border-b border-[#eee]">
            <button
              class="relative h-10 max-h-[40px] w-10 max-w-[40px] select-none rounded-lg text-center align-middle text-xs font-medium uppercase text-gray-900 transition-all hover:bg-gray-900/10 active:bg-gray-900/20 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
              type="button">
              <span class="absolute transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M11.7678 11.7678C12.2366 11.2989 12.5 10.663 12.5 10C12.5 9.33696 12.2366 8.70107 11.7678 8.23223C11.2989 7.76339 10.663 7.5 10 7.5C9.33696 7.5 8.70107 7.76339 8.23223 8.23223C7.76339 8.70107 7.5 9.33696 7.5 10C7.5 10.663 7.76339 11.2989 8.23223 11.7678C8.70107 12.2366 9.33696 12.5 10 12.5C10.663 12.5 11.2989 12.2366 11.7678 11.7678Z" stroke="#1E88E5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2.04834 10.0003C3.11001 6.61949 6.26917 4.16699 10 4.16699C13.7317 4.16699 16.89 6.61949 17.9517 10.0003C16.89 13.3812 13.7317 15.8337 10 15.8337C6.26917 15.8337 3.11001 13.3812 2.04834 10.0003Z" stroke="#1E88E5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </button>
            <button
              class="relative h-10 max-h-[40px] w-10 max-w-[40px] select-none rounded-lg text-center align-middle text-xs font-medium uppercase text-gray-900 transition-all hover:bg-gray-900/10 active:bg-gray-900/20 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
              type="button">
              <span class="absolute transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M17.414 2.58557C17.0389 2.21063 16.5303 2 16 2C15.4697 2 14.9611 2.21063 14.586 2.58557L7 10.1716V12.9996H9.828L17.414 5.41357C17.7889 5.03852 17.9996 4.5299 17.9996 3.99957C17.9996 3.46924 17.7889 2.96063 17.414 2.58557Z" fill="#4CAF50"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="#4CAF50"/>
                </svg>
              </span>
            </button>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
  <div class="flex items-center justify-between p-4 border-t border-[#eee]">
    <p class="block text-sm antialiased font-normal leading-normal text-black">
      menampilkan 1 dari 1 data
    </p>
    <div class="flex space-x-1">
    <button class="rounded-full border border-slate-300 py-2 px-3 text-center text-sm transition-all text-slate-500 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 ml-2 flex items-center justify-center min-w-9">
    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">
        <path d="M4.94971 0.353516L0.707066 4.59616L4.94971 8.8388" stroke="#607D8B"/>
    </svg>
    </button>
    <button class="min-w-9 rounded-full bg-gradient-to-br from-[#155DFC] to-[#193CB8]  py-2 px-3.5 border text-center text-sm text-white transition-al focus:bg-slate-700 focus:shadow-none active:bg-slate-700 hover:bg-slate-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 ml-2">
        1
    </button>
    <button class="min-w-9 rounded-full border border-slate-300 py-2 px-3.5 text-center text-sm transition-all text-slate-500 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 ml-2">
        2
    </button>
    <button class="min-w-9 rounded-full border border-slate-300 py-2 px-3.5 text-center text-sm transition-all text-slate-500 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 ml-2">
        3
    </button>
    <button class="rounded-full border border-slate-300 py-2 px-3 text-center text-sm transition-all text-slate-500 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 ml-2 flex items-center justify-center min-w-9">
    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none"  class="text-slate-500 hover:white active:texttwhite">
        <path d="M0.353516 8.83887L4.59616 4.59623L0.353517 0.353586"/>
    </svg>
    </button>
    </div>
  </div>
</section>
@endsection
