@extends('layouts.app')

@section('title', 'Formulir Perorangan - e-Form Bank Lampung')

@section('content')
<div class="min-h-[calc(100svh-106px)] pt-12 pb-28">
  <div class="max-w-7xl mx-auto px-4">

    <!-- HEADER -->
    <div class="flex items-center gap-4 mb-8">
      <div class="flex h-[64px] w-[64px] items-center justify-center rounded-[14px] bg-[#DBEAFE]">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
          <path d="M8 29.3333V5.33333C8 4.62609 8.28095 3.94781 8.78105 3.44772C9.28115 2.94762 9.95942 2.66667 10.6667 2.66667H21.3333C22.0406 2.66667 22.7189 2.94762 23.219 3.44772C23.719 3.94781 24 4.62609 24 5.33333V29.3333H8Z" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M7.99984 16H5.33317C4.62593 16 3.94765 16.281 3.44755 16.781C2.94746 17.2811 2.6665 17.9594 2.6665 18.6667V26.6667C2.6665 27.3739 2.94746 28.0522 3.44755 28.5523C3.94765 29.0524 4.62593 29.3333 5.33317 29.3333H7.99984" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M24 12H26.6667C27.3739 12 28.0522 12.281 28.5523 12.781C29.0524 13.2811 29.3333 13.9594 29.3333 14.6667V26.6667C29.3333 27.3739 29.0524 28.0522 28.5523 28.5523C28.0522 29.0524 27.3739 29.3333 26.6667 29.3333H24" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M13.3335 8H18.6668" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M13.3335 13.3333H18.6668" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M13.3335 18.6667H18.6668" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M13.3335 24H18.6668" stroke="#1C398E" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div>
        <h1 class="text-5xl font-medium text-[#101828]">
          Kredit Aneka Usaha
        </h1>
        <p class="text-base font-normal text-[#4A5565 ]">
          Bank Lampung - Solusi Pembiayaan Usaha Anda
        </p>
      </div>
    </div>

    <!-- STEPPER -->
    <div class="mb-[26px] rounded-2xl border border-[#EEE] p-4 shadow-md">
      <div class="flex items-center justify-center gap-[21px]">

        <!-- STEP 1 -->
        <div class="flex flex-col items-center">
          <div class="flex h-8 w-8 p-2 items-center justify-center rounded-sm bg-gradient-to-br from-[#3F83F8] to-[#1A56DB]">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.0002 8.1C9.71628 8.1 10.403 7.81553 10.9094 7.30919C11.4157 6.80284 11.7002 6.11608 11.7002 5.4C11.7002 4.68391 11.4157 3.99716 10.9094 3.49081C10.403 2.98446 9.71628 2.7 9.0002 2.7C8.28411 2.7 7.59736 2.98446 7.09101 3.49081C6.58466 3.99716 6.3002 4.68391 6.3002 5.4C6.3002 6.11608 6.58466 6.80284 7.09101 7.30919C7.59736 7.81553 8.28411 8.1 9.0002 8.1ZM2.7002 16.2C2.7002 15.3727 2.86315 14.5534 3.17975 13.7891C3.49636 13.0247 3.96041 12.3302 4.54542 11.7452C5.13043 11.1602 5.82494 10.6962 6.58929 10.3796C7.35364 10.063 8.17287 9.9 9.0002 9.9C9.82752 9.9 10.6468 10.063 11.4111 10.3796C12.1755 10.6962 12.87 11.1602 13.455 11.7452C14.04 12.3302 14.504 13.0247 14.8206 13.7891C15.1372 14.5534 15.3002 15.3727 15.3002 16.2H2.7002Z" fill="white"/>
            </svg>
          </div>
          <span class="mt-3 text-lg font-semibold text-[#1A56DB]">Langkah 1</span>
          <span class="text-base font-normal text-[#1A56DB]">Data pribadi</span>
        </div>

        <div class="h-1 w-[122px] bg-[#263238] rounded-xl"></div>

        <!-- STEP 2 -->
        <div class="flex flex-col items-center">
          <div class="flex h-8 w-8 p-2 items-center justify-center rounded-sm bg-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M3.6001 3.6C3.6001 3.12261 3.78974 2.66478 4.12731 2.32721C4.46487 1.98965 4.92271 1.8 5.4001 1.8H9.5275C10.0048 1.8001 10.4626 1.98981 10.8001 2.3274L13.8727 5.4C14.2103 5.73749 14.4 6.19525 14.4001 6.6726V14.4C14.4001 14.8774 14.2105 15.3352 13.8729 15.6728C13.5353 16.0104 13.0775 16.2 12.6001 16.2H5.4001C4.92271 16.2 4.46487 16.0104 4.12731 15.6728C3.78974 15.3352 3.6001 14.8774 3.6001 14.4V3.6ZM5.4001 9C5.4001 8.76131 5.49492 8.53239 5.6637 8.36361C5.83248 8.19482 6.0614 8.1 6.3001 8.1H11.7001C11.9388 8.1 12.1677 8.19482 12.3365 8.36361C12.5053 8.53239 12.6001 8.76131 12.6001 9C12.6001 9.2387 12.5053 9.46762 12.3365 9.6364C12.1677 9.80518 11.9388 9.9 11.7001 9.9H6.3001C6.0614 9.9 5.83248 9.80518 5.6637 9.6364C5.49492 9.46762 5.4001 9.2387 5.4001 9ZM6.3001 11.7C6.0614 11.7 5.83248 11.7948 5.6637 11.9636C5.49492 12.1324 5.4001 12.3613 5.4001 12.6C5.4001 12.8387 5.49492 13.0676 5.6637 13.2364C5.83248 13.4052 6.0614 13.5 6.3001 13.5H11.7001C11.9388 13.5 12.1677 13.4052 12.3365 13.2364C12.5053 13.0676 12.6001 12.8387 12.6001 12.6C12.6001 12.3613 12.5053 12.1324 12.3365 11.9636C12.1677 11.7948 11.9388 11.7 11.7001 11.7H6.3001Z" fill="white"/>
            </svg>
          </div>
          <span class="mt-3 text-lg font-semibold text-gray-400">Langkah 2</span>
          <span class="text-base font-normal text-gray-400">Data Usaha</span>
        </div>

      </div>
    </div>

    <!-- FORM CARD -->
    <div class="rounded-2xl border border-[#EEE] bg-white p-8 shadow-md">

      <!-- TITLE -->
      <div class="mb-14 flex items-center gap-3 border-b border-[#EEE] pb-[22px]">
        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M30 27C32.3869 27 34.6761 26.0518 36.364 24.364C38.0518 22.6761 39 20.3869 39 18C39 15.6131 38.0518 13.3239 36.364 11.636C34.6761 9.94821 32.3869 9 30 9C27.6131 9 25.3239 9.94821 23.636 11.636C21.9482 13.3239 21 15.6131 21 18C21 20.3869 21.9482 22.6761 23.636 24.364C25.3239 26.0518 27.6131 27 30 27ZM9 54C9 51.2422 9.54318 48.5115 10.5985 45.9636C11.6539 43.4158 13.2007 41.1008 15.1508 39.1508C17.1008 37.2007 19.4158 35.6539 21.9636 34.5985C24.5115 33.5432 27.2422 33 30 33C32.7578 33 35.4885 33.5432 38.0364 34.5985C40.5842 35.6539 42.8992 37.2007 44.8492 39.1508C46.7993 41.1008 48.3461 43.4158 49.4015 45.9636C50.4568 48.5115 51 51.2422 51 54H9Z" fill="#212121"/>
        </svg>
        <div>
          <h2 class="text-[28px] font-normal text-[#101828]">
            Data Pribadi
          </h2>
          <p class="text-xl font-normal text-[#4A5565]">
            Mohon lengkapi informasi pribadi Anda
          </p>
        </div>
      </div>

      <!-- INPUT GRID -->
      <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        <!-- Nama -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            Nama Lengkap Sesuai KTP <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            placeholder="Nama Lengkap"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

        <!-- NIK -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            NIK <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            placeholder="Nomor Induk Kependudukan"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

        <!-- Tanggal Lahir -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            Tanggal Lahir <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            placeholder="HH/BB/TTTT"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

        <!-- Tempat Lahir -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            Tempat Lahir <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            placeholder="Contoh : Bandar Lampung"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

        <!-- NPWP -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            NPWP <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            placeholder="19xxxxxxxxxxxx"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

        <!-- Jenis Kelamin -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            Jenis Kelamin <span class="text-red-600">*</span>
          </label>
          <select
            class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
            <option>Pilih Jenis Kelamin</option>
            <option>Laki-laki</option>
            <option>Perempuan</option>
          </select>
        </div>

        <!-- Telp -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            No. Telp <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            placeholder="08xxxxxxxxxx"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

        <!-- Email -->
        <div>
          <label class="mb-2 block text-xs font-normal text-gray-900">
            Email <span class="text-red-600">*</span>
          </label>
          <input
            type="email"
            placeholder="Email"
            class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                   focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
        </div>

      </div>

      <!-- ALAMAT -->
      <div class="mt-8">
        <label class="mb-3 flex items-center gap-2 text-sm font-medium text-gray-800">
          <input type="radio" checked class="text-blue-600 focus:ring-blue-500">
          Alamat Tempat Tinggal
        </label>

        <textarea
          rows="3"
          placeholder="Jalan, RT/RW, Kelurahan"
          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
                 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        ></textarea>
      </div>

      <!-- GRID ALAMAT DETAIL -->
<div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-4">

  <!-- Provinsi -->
  <div>
    <label class="mb-2 block text-sm font-medium text-gray-700">
      Provinsi <span class="text-red-500">*</span>
    </label>
    <select
      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm
             focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
    >
      <option>Pilih Provinsi</option>
    </select>
  </div>

  <!-- Kecamatan -->
  <div>
    <label class="mb-2 block text-sm font-medium text-gray-700">
      Kecamatan <span class="text-red-500">*</span>
    </label>
    <select
      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm
             focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
    >
      <option>Pilih Kecamatan</option>
    </select>
  </div>

  <!-- Kabupaten / Kota -->
  <div>
    <label class="mb-2 block text-sm font-medium text-gray-700">
      Kabupaten/Kota <span class="text-red-500">*</span>
    </label>
    <select
      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm
             focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
    >
      <option>Pilih Kabupaten/kota</option>
    </select>
  </div>

  <!-- Kode Pos -->
  <div>
    <label class="mb-2 block text-sm font-medium text-gray-700">
      Kode Pos <span class="text-red-500">*</span>
    </label>
    <input
      type="text"
      placeholder="Kode Pos"
      class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
             focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
    >
  </div>

</div>

<hr class="my-8">

<div class="flex items-center justify-between">
  
  <!-- Kembali -->
  <button
    type="button"
    class="flex items-center gap-2 rounded-lg bg-gray-100 px-6 py-3 text-sm
           font-medium text-gray-700 hover:bg-gray-200"
  >
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
      viewBox="0 0 24 24">
      <path d="M15 18l-6-6 6-6"/>
    </svg>
    Kembali
  </button>

  <!-- Selanjutnya -->
  <button
    type="submit"
    class="flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm
           font-medium text-white hover:bg-blue-700 focus:outline-none
           focus:ring-2 focus:ring-blue-500/30"
  >
    Selanjutnya
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
      viewBox="0 0 24 24">
      <path d="M9 6l6 6-6 6"/>
    </svg>
  </button>

</div>


    </div>
  </div>
</div>
@endsection
