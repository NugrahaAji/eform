@extends('layouts.app')

@section('title', 'Formulir Kredit - e-Form Bank Lampung')

@section('content')
<div class="min-h-[calc(100svh-106px)] pt-20 lg:pt-12 pb-28">
  <div class="max-w-7xl mx-auto px-4">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-8">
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
        <h1 class="text-3xl md:text-5xl font-medium text-[#101828] mb-2">
          Kredit Pegawai 
        </h1>
        <p class="text-sm md:text-base font-normal text-[#4A5565 ]">
          Bank Lampung - Solusi Pembiayaan Usaha Anda
        </p>
      </div>
    </div>

    <!-- STEPPER -->
    <form action="{{ route('kredit.store') }}" method="POST" x-ref="formWizard" x-data="{ step: 1,
    nextStep(target){
     if (this.$refs.formWizard.checkValidity()) {
        this.step = target
        window.scrollTo({ top: 0, behavior: 'smooth' })
     } else {
        this.$refs.formWizard.reportValidity()
     }
   },
    // STEP 1
    nama: '',
    nik: '',
    tempat_lahir: '',
    tanggal_lahir: '',
    jenis_kelamin: '',
    status_perkawinan: '',
    telp: '',
    email: '',
    agama: '',
    alamat: '',
    kecamatan: '',
    kabupaten: '',
    provinsi: '',
    kode_pos: '',
    
    // STEP 2
    nama_instansi: '',
    unit_kerja: '',
    jabatan: '',
    status_pekerjaan: '',
    lama_bekerja: '',
    npwp: '',
    alamat_tempat_kerja: '',
    kecamatan2: '',
    kabupaten2: '',
    provinsi2: '',
    kode_pos2: '',

    // STEP 3
    nama_ayah: '',
    nama_ibu: '',
    alamat_keluarga: '',
    kecamatan3: '',
    kabupaten3: '',
    provinsi3: '',
    kode_pos3: '',
    nama_kontak_darurat: '',
    nasabah: '',
    telepon_kontak_darurat: '',

    // STEP 4
    jumlah_pinjaman: '',
    tenor_pinjaman: '',
    penghasilan_bulanan: '',
    penghasilan_tambahan: '',
    tujuan_pinjaman: '',
    
    // FILE
    file_ktp: '',
    file_kk: '',
    file_gaji: ''}" 
    x-effect="step; window.scrollTo({ top: 0, behavior: 'smooth' })">

    @csrf

      <div class="overflow-x-auto mb-[26px] rounded-2xl border border-[#EEE] p-4 shadow-md">
        <div class="flex items-center gap-6 min-w-[640px] md:min-w-0 md:justify-center">

          <!-- STEP 1 -->
          <div class="flex flex-col items-center min-w-[80px]">
            <div :class="step > 1 
              ? 'bg-green-600' 
              : step === 1 
                ? 'bg-gradient-to-br from-[#3F83F8] to-[#1A56DB]' 
                : 'bg-white'"
                class="flex h-8 w-8 p-2 items-center justify-center rounded-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.0002 8.1C9.71628 8.1 10.403 7.81553 10.9094 7.30919C11.4157 6.80284 11.7002 6.11608 11.7002 5.4C11.7002 4.68391 11.4157 3.99716 10.9094 3.49081C10.403 2.98446 9.71628 2.7 9.0002 2.7C8.28411 2.7 7.59736 2.98446 7.09101 3.49081C6.58466 3.99716 6.3002 4.68391 6.3002 5.4C6.3002 6.11608 6.58466 6.80284 7.09101 7.30919C7.59736 7.81553 8.28411 8.1 9.0002 8.1ZM2.7002 16.2C2.7002 15.3727 2.86315 14.5534 3.17975 13.7891C3.49636 13.0247 3.96041 12.3302 4.54542 11.7452C5.13043 11.1602 5.82494 10.6962 6.58929 10.3796C7.35364 10.063 8.17287 9.9 9.0002 9.9C9.82752 9.9 10.6468 10.063 11.4111 10.3796C12.1755 10.6962 12.87 11.1602 13.455 11.7452C14.04 12.3302 14.504 13.0247 14.8206 13.7891C15.1372 14.5534 15.3002 15.3727 15.3002 16.2H2.7002Z" fill="white"/>
              </svg>
            </div>
            <span :class="step > 1 
              ?'text-green-600'
              : step === 1 
                ? 'text-[#1A56DB]' 
                : 'text-gray-400'" 
                class="mt-3 text-lg font-semibold">Langkah 1
            </span>
            <span :class="step > 1 
              ?'text-green-600'
              : step === 1 
                ? 'text-[#1A56DB]' 
                : 'text-gray-400'" 
                class="text-base font-normal">Data pribadi
            </span>
          </div>

          <div class="w-12 md:w-20 h-[3px] bg-[#263238] rounded-full"></div>

          <!-- STEP 2 -->
          <div class="flex flex-col items-center min-w-[80px]">
            <div :class="step > 2 
              ? 'bg-green-600' 
              : step === 2 
                ? 'bg-gradient-to-br from-[#3F83F8] to-[#1A56DB]' 
                : 'bg-black'"
                class="flex h-8 w-8 p-2 items-center justify-center rounded-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.6001 3.6C3.6001 3.12261 3.78974 2.66478 4.12731 2.32721C4.46487 1.98965 4.92271 1.8 5.4001 1.8H9.5275C10.0048 1.8001 10.4626 1.98981 10.8001 2.3274L13.8727 5.4C14.2103 5.73749 14.4 6.19525 14.4001 6.6726V14.4C14.4001 14.8774 14.2105 15.3352 13.8729 15.6728C13.5353 16.0104 13.0775 16.2 12.6001 16.2H5.4001C4.92271 16.2 4.46487 16.0104 4.12731 15.6728C3.78974 15.3352 3.6001 14.8774 3.6001 14.4V3.6ZM5.4001 9C5.4001 8.76131 5.49492 8.53239 5.6637 8.36361C5.83248 8.19482 6.0614 8.1 6.3001 8.1H11.7001C11.9388 8.1 12.1677 8.19482 12.3365 8.36361C12.5053 8.53239 12.6001 8.76131 12.6001 9C12.6001 9.2387 12.5053 9.46762 12.3365 9.6364C12.1677 9.80518 11.9388 9.9 11.7001 9.9H6.3001C6.0614 9.9 5.83248 9.80518 5.6637 9.6364C5.49492 9.46762 5.4001 9.2387 5.4001 9ZM6.3001 11.7C6.0614 11.7 5.83248 11.7948 5.6637 11.9636C5.49492 12.1324 5.4001 12.3613 5.4001 12.6C5.4001 12.8387 5.49492 13.0676 5.6637 13.2364C5.83248 13.4052 6.0614 13.5 6.3001 13.5H11.7001C11.9388 13.5 12.1677 13.4052 12.3365 13.2364C12.5053 13.0676 12.6001 12.8387 12.6001 12.6C12.6001 12.3613 12.5053 12.1324 12.3365 11.9636C12.1677 11.7948 11.9388 11.7 11.7001 11.7H6.3001Z" fill="white"/>
              </svg>
            </div>
            <span :class="step > 2 
              ?'text-green-600'
              : step === 2 
                ? 'text-[#1A56DB]' 
                : 'text-black'" 
                class="mt-3 text-lg font-semibold">Langkah 2
            </span>
            <span :class="step > 2 
              ?'text-green-600'
              : step === 2 
                ? 'text-[#1A56DB]' 
                : 'text-black'" 
                class="text-base font-normal">Data Pekerjaan
            </span>
          </div>

          <div class="w-12 md:w-20 h-[3px] bg-[#263238] rounded-full"></div>

          <!-- STEP 3 -->
          <div class="flex flex-col items-center min-w-[80px]">
            <div :class="step > 3
              ? 'bg-green-600' 
              : step === 3 
                ? 'bg-gradient-to-br from-[#3F83F8] to-[#1A56DB]' 
                : 'bg-black'"
              class="flex h-8 w-8 p-2 items-center justify-center rounded-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.0002 8.1C9.71628 8.1 10.403 7.81553 10.9094 7.30919C11.4157 6.80284 11.7002 6.11608 11.7002 5.4C11.7002 4.68391 11.4157 3.99716 10.9094 3.49081C10.403 2.98446 9.71628 2.7 9.0002 2.7C8.28411 2.7 7.59736 2.98446 7.09101 3.49081C6.58466 3.99716 6.3002 4.68391 6.3002 5.4C6.3002 6.11608 6.58466 6.80284 7.09101 7.30919C7.59736 7.81553 8.28411 8.1 9.0002 8.1ZM2.7002 16.2C2.7002 15.3727 2.86315 14.5534 3.17975 13.7891C3.49636 13.0247 3.96041 12.3302 4.54542 11.7452C5.13043 11.1602 5.82494 10.6962 6.58929 10.3796C7.35364 10.063 8.17287 9.9 9.0002 9.9C9.82752 9.9 10.6468 10.063 11.4111 10.3796C12.1755 10.6962 12.87 11.1602 13.455 11.7452C14.04 12.3302 14.504 13.0247 14.8206 13.7891C15.1372 14.5534 15.3002 15.3727 15.3002 16.2H2.7002Z" fill="white"/>
              </svg>
            </div>
            <span :class="step > 3 
              ?'text-green-600'
              : step === 3 
                ? 'text-[#1A56DB]' 
                : 'text-black'" 
                class="mt-3 text-lg font-semibold">Langkah 3
            </span>
            <span :class="step > 3 
              ?'text-green-600'
              : step === 3 
                ? 'text-[#1A56DB]' 
                : 'text-black'" 
                class="text-base font-normal">Data Keluarga
            </span>
          </div>

          <div class="w-12 md:w-20 h-[3px] bg-[#263238] rounded-full"></div>

          <!-- STEP 4 -->
          <div class="flex flex-col items-center min-w-[80px]">
            <div  :class="step > 4
              ? 'bg-green-600'
              : step === 4 
                ? 'bg-gradient-to-br from-[#3F83F8] to-[#1A56DB]' 
                : 'bg-black'"
              class="flex h-8 w-8 p-2 items-center justify-center rounded-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.0002 8.1C9.71628 8.1 10.403 7.81553 10.9094 7.30919C11.4157 6.80284 11.7002 6.11608 11.7002 5.4C11.7002 4.68391 11.4157 3.99716 10.9094 3.49081C10.403 2.98446 9.71628 2.7 9.0002 2.7C8.28411 2.7 7.59736 2.98446 7.09101 3.49081C6.58466 3.99716 6.3002 4.68391 6.3002 5.4C6.3002 6.11608 6.58466 6.80284 7.09101 7.30919C7.59736 7.81553 8.28411 8.1 9.0002 8.1ZM2.7002 16.2C2.7002 15.3727 2.86315 14.5534 3.17975 13.7891C3.49636 13.0247 3.96041 12.3302 4.54542 11.7452C5.13043 11.1602 5.82494 10.6962 6.58929 10.3796C7.35364 10.063 8.17287 9.9 9.0002 9.9C9.82752 9.9 10.6468 10.063 11.4111 10.3796C12.1755 10.6962 12.87 11.1602 13.455 11.7452C14.04 12.3302 14.504 13.0247 14.8206 13.7891C15.1372 14.5534 15.3002 15.3727 15.3002 16.2H2.7002Z" fill="white"/>
              </svg>
            </div>
            <span :class="step > 4 
              ?'text-green-600'
              : step === 4 
                ? 'text-[#1A56DB]' 
                : 'text-black'" 
              class="mt-3 text-lg font-semibold">Langkah 4
            </span>
            <span :class="step > 4 
              ?'text-green-600'
              : step === 4 
                ? 'text-[#1A56DB]' 
                : 'text-black'"
              class="text-base font-normal">Data Pinjaman
            </span>
          </div>

          <div class="w-12 md:w-20 h-[3px] bg-[#263238] rounded-full"></div>

          <!-- STEP 5 -->
          <div class="flex flex-col items-center min-w-[80px]">
            <div  :class="step > 5
              ? 'bg-green-600'
              : step === 5 
                ? 'bg-gradient-to-br from-[#3F83F8] to-[#1A56DB]' 
                : 'bg-black'"
              class="flex h-8 w-8 p-2 items-center justify-center rounded-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.0002 8.1C9.71628 8.1 10.403 7.81553 10.9094 7.30919C11.4157 6.80284 11.7002 6.11608 11.7002 5.4C11.7002 4.68391 11.4157 3.99716 10.9094 3.49081C10.403 2.98446 9.71628 2.7 9.0002 2.7C8.28411 2.7 7.59736 2.98446 7.09101 3.49081C6.58466 3.99716 6.3002 4.68391 6.3002 5.4C6.3002 6.11608 6.58466 6.80284 7.09101 7.30919C7.59736 7.81553 8.28411 8.1 9.0002 8.1ZM2.7002 16.2C2.7002 15.3727 2.86315 14.5534 3.17975 13.7891C3.49636 13.0247 3.96041 12.3302 4.54542 11.7452C5.13043 11.1602 5.82494 10.6962 6.58929 10.3796C7.35364 10.063 8.17287 9.9 9.0002 9.9C9.82752 9.9 10.6468 10.063 11.4111 10.3796C12.1755 10.6962 12.87 11.1602 13.455 11.7452C14.04 12.3302 14.504 13.0247 14.8206 13.7891C15.1372 14.5534 15.3002 15.3727 15.3002 16.2H2.7002Z" fill="white"/>
              </svg>
            </div>
            <span :class="step > 5
              ?'text-green-600'
              : step === 5 
                ? 'text-[#1A56DB]' 
                : 'text-black'" 
              class="mt-3 text-lg font-semibold">Langkah 5
            </span>
            <span :class="step > 5 
              ?'text-green-600'
              : step === 5 
                ? 'text-[#1A56DB]' 
                : 'text-black'"
              class="text-base font-normal">Peninjauan Data
            </span>
          </div>
        </div>
      </div>
      
      <!-- FORM CARD -->
    <fieldset :disabled="step !== 1">
      <div x-show="step === 1" class="rounded-2xl border border-[#EEE] bg-white p-5 md:p-8 shadow-md">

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
            <input x-model="nama" type="text" placeholder="Masukkan Nama Lengkap" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20" required>
          </div>

          <!-- NIK -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              NIK <span class="text-red-600">*</span>
            </label>
            <input x-model="nik" required
              type="text"
              name="nik"
              maxlength="16"
              inputmode="numeric"
              pattern="[0-9]*"
              placeholder="Masukkan NIK"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'').slice(0,16)"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Tempat Lahir -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Tempat Lahir <span class="text-red-600">*</span>
            </label>
            <input x-model="tempat_lahir"
              type="text" required
              placeholder="Masukkan Tempat Lahir"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Tanggal Lahir -->
          <div x-data="{ filled: false }">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Tanggal Lahir <span class="text-red-600">*</span>
            </label>
            <input x-model="tanggal_lahir" required
              type="date" max="{{ date('Y-m-d') }}"
              @change="filled = $event.target.value !== ''" :class="filled ? 'text-gray-900' : 'text-gray-500'"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
          
          <!-- Jenis Kelamin -->
          <div x-data="{ open:false, selected:'Pilih Jenis Kelamin', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Jenis Kelamin <span class="text-red-600">*</span>
            </label>
            <input type="text" name="jenis_kelamin" x-model="jenis_kelamin"  class="hidden">
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Jenis Kelamin' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>

            <!-- Options -->
            <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
              <div @click="selected='Laki-laki'; value='Laki-laki'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Laki-Laki
              </div>

              <div @click="selected='Perempuan'; value='Perempuan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Perempuan
              </div>
            </div>
          </div>

          <!-- Status Perkawinan -->
          <div x-data="{ open:false, selected:'Pilih Status Perkawinan', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Status Perkawinan <span class="text-red-600">*</span>
            </label>
            <input type="text" name="status_perkawinan" x-model="status_perkawinan"  class="hidden">
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Status Perkawinan' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>

            <!-- Options -->
            <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
              <div @click="selected='Lajang'; value='Lajang'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Lajang
              </div>

              <div @click="selected='Menikah'; value='Menikah'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Menikah
              </div>

              <div @click="selected='Duda/Janda'; value='Duda/Janda'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Duda/Janda
              </div>
            </div>
          </div>

          <!-- Telp -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Nomor Telepon / HP <span class="text-red-600">*</span>
            </label>
            <input x-model="telp" required
              type="text"
              placeholder="08xxxxxxxxxx"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'')"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Email -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Email Aktif <span class="text-red-600">*</span>
            </label>
            <input x-model="email" required
              type="email"
              placeholder="xxxx@gmail.com"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
          
          <!-- Agama -->
          <div x-data="{ open:false, selected:'Pilih Agama', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Agama <span class="text-red-600">*</span>
            </label>
            <input type="text" name="agama" x-model="agama"  class="hidden">
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Agama' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>

            <!-- Options -->
            <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
              <div @click="selected='Islam'; value='Islam'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Islam
              </div>

              <div @click="selected='Kristen'; value='Kristen'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Kristen
              </div>

              <div @click="selected='Katholik'; value='Katholik'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Katholik
              </div>

              <div @click="selected='Hindu'; value='Hindu'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Hindu
              </div>

              <div @click="selected='Budha'; value='Budha'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Budha
              </div>
            </div>
          </div>
        </div>

        <!-- ALAMAT -->
        <div class="mt-8">
          <label class="mb-3 flex items-center gap-2 text-sm font-medium text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M16.6663 8.33268C16.6663 12.4935 12.0505 16.8268 10.5005 18.1652C10.3561 18.2738 10.1803 18.3325 9.99967 18.3325C9.81901 18.3325 9.64324 18.2738 9.49884 18.1652C7.94884 16.8268 3.33301 12.4935 3.33301 8.33268C3.33301 6.56457 4.03539 4.86888 5.28563 3.61864C6.53587 2.36839 8.23156 1.66602 9.99967 1.66602C11.7678 1.66602 13.4635 2.36839 14.7137 3.61864C15.964 4.86888 16.6663 6.56457 16.6663 8.33268Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 10.834C11.3807 10.834 12.5 9.7147 12.5 8.33398C12.5 6.95327 11.3807 5.83398 10 5.83398C8.61929 5.83398 7.5 6.95327 7.5 8.33398C7.5 9.7147 8.61929 10.834 10 10.834Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Alamat Lengkap
          </label>
          
          <label class="mb-2 block text-xs font-normal text-gray-900">
              Alamat <span class="text-red-600">*</span>
          </label>

          <textarea x-model="alamat" required
            rows="3"
            placeholder="Jalan, RT/RW, Kelurahan"
            class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                  focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20 min-h-36.5"
          ></textarea>
        </div>

        <!-- GRID ALAMAT DETAIL -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

          <!-- Kecamatan -->
          <div x-data="{ open:false, selected:'Pilih Kecamatan', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kecamatan <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="kecamatan" x-model="kecamatan" >
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Kecamatan' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Kabupaten / Kota -->
          <div x-data="{ open:false, selected:'Pilih Kabupaten/Kota', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kabupaten/Kota <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="kabupaten" x-model="kabupaten" >
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Kabupaten/Kota' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Provinsi -->
          <div x-data="{ open:false, selected:'Pilih Provinsi', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Provinsi <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="provinsi" x-model="provinsi" >
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Provinsi' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Kode Pos -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kode Pos <span class="text-red-600">*</span>
            </label>
            <input x-model="kode_pos" required
              type="text"
              placeholder="Kode Pos"
              class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
        </div>

            <!-- UPLOAD -->
            <div class="mt-12" x-data="{
              fileName: '',
              fileUrl: '',
              fileChosen: false,

              handleFile(e) {
                const file = e.target.files[0];
                if (!file) return;

                // batas 1 MB = 1 * 1024 * 1024 byte
                const maxSize = 1 * 1024 * 1024;

                if (file.size > maxSize) {
                    alert('Ukuran file maksimal 1 MB');
                    this.$refs.fileInput.value = null;
                    return;
                }

                this.fileName = file.name;
                this.$root.file_ktp = file.name;
                this.fileChosen = true;

                if (file.type.startsWith('image/')) {
                    this.fileUrl = URL.createObjectURL(file);
                } else {
                    this.fileUrl = '';
                    }
                },
                    removeFile() {
                        this.fileName = '';
                        this.$root.file_ktp = '';
                        this.fileUrl = '';
                        this.fileChosen = false;
                        $refs.fileInput.value = null;
                    }
                }">
                
                <input x-model="file1" type="file"  x-ref="fileInput" @change="handleFile" class="hidden" accept=".jpg,.jpeg,.png,.pdf,.mp4" >
                
                <div x-show="!fileChosen" @click="$refs.fileInput.click()" class="mt-2 border-2 border-dashed border-[#CFD8DC] rounded-3xl p-8 flex flex-col items-center justify-center text-center cursor-pointer">
                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                      <path d="M8.75168 20.0004C7.52045 20.0018 6.332 19.5488 5.41402 18.7283C4.49603 17.9078 3.91307 16.7774 3.77682 15.5537C3.64056 14.3301 3.96059 13.0991 4.6756 12.0968C5.3906 11.0944 6.4503 10.3911 7.65168 10.1217C7.30408 8.50052 7.61471 6.80769 8.51524 5.41559C9.41576 4.02348 10.8324 3.04612 12.4536 2.69853C14.0747 2.35093 15.7675 2.66156 17.1596 3.56208C18.5517 4.46261 19.5291 5.87926 19.8767 7.5004H20.0017C21.5516 7.49884 23.0468 8.07325 24.1971 9.11212C25.3473 10.151 26.0706 11.5802 26.2263 13.1223C26.3821 14.6644 25.9593 16.2093 25.04 17.4572C24.1208 18.7051 22.7706 19.567 21.2517 19.8754M18.7517 16.2504L15.0017 12.5004M15.0017 12.5004L11.2517 16.2504M15.0017 12.5004V27.5004" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>

                  <p class="mt-6 text-base font-normal text-[#292D32]">
                      Pilih file KTP (Kartu Tanda Penduduk) atau seret dan lepaskan di sini
                  </p>
                  <p class="text-base font-normal text-[#A9ACB4] mt-4">
                        Format JPG, PNG, atau, PDF • Maksimal 1 MB
                  </p>
                </div>

                <div x-show="fileChosen" class="rounded-3xl p-6 flex flex-col ">

                  <!-- PREVIEW -->
                  <div class="flex flex-col items-start text-center">
                    
                    <!-- Gambar preview -->
                    <template x-if="fileUrl">
                      <img :src="fileUrl" 
                          class="w-64 h-auto rounded-lg border shadow-sm object-contain">
                    </template>

                    <!-- Jika bukan gambar -->
                    <template x-if="!fileUrl">
                      <div class="w-20 h-20 flex items-center justify-center bg-white rounded-lg border text-sm text-gray-500">
                        File
                      </div>
                    </template>

                    <!-- Nama file -->
                    <p class="mt-3 text-sm font-medium text-gray-800 text-center justify-center" x-text="fileName"></p>
                  </div>

                  <!-- INFO BAWAH -->
                  <div class="mt-4 flex items-center gap-6">
                    <p class="text-sm text-green-600 font-medium">
                      File berhasil diupload
                    </p>

                    <button type="button" @click="removeFile()" class="cursor-pointer text-sm text-red-500 font-medium hover:underline">
                      Hapus file
                    </button>
                  </div>
                </div>
            </div>


        <div class="mt-14 p-4 md:p-6 border-t border-[#CFD8DC] flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
  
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
            type="button" @click="nextStep(2)"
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
    </fieldset>
 

      <!-- FORM CARD STEP 2 -->
      <fieldset :disabled="step !== 2">
      <div x-show="step === 2" class="rounded-2xl border border-[#EEE] bg-white p-5 md:p-8 shadow-md">

        <!-- TITLE -->
        <div class="mb-14 flex items-center gap-3 border-b border-[#EEE] pb-[22px]">
          <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M30 27C32.3869 27 34.6761 26.0518 36.364 24.364C38.0518 22.6761 39 20.3869 39 18C39 15.6131 38.0518 13.3239 36.364 11.636C34.6761 9.94821 32.3869 9 30 9C27.6131 9 25.3239 9.94821 23.636 11.636C21.9482 13.3239 21 15.6131 21 18C21 20.3869 21.9482 22.6761 23.636 24.364C25.3239 26.0518 27.6131 27 30 27ZM9 54C9 51.2422 9.54318 48.5115 10.5985 45.9636C11.6539 43.4158 13.2007 41.1008 15.1508 39.1508C17.1008 37.2007 19.4158 35.6539 21.9636 34.5985C24.5115 33.5432 27.2422 33 30 33C32.7578 33 35.4885 33.5432 38.0364 34.5985C40.5842 35.6539 42.8992 37.2007 44.8492 39.1508C46.7993 41.1008 48.3461 43.4158 49.4015 45.9636C50.4568 48.5115 51 51.2422 51 54H9Z" fill="#212121"/>
          </svg>
          <div>
            <h2 class="text-[28px] font-normal text-[#101828]">
              Data Pekerjaan
            </h2>
            <p class="text-xl font-normal text-[#4A5565]">
              Mohon lengkapi informasi pekerjaan Anda
            </p>
          </div>
        </div>

        <!-- INPUT GRID -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

          <!-- Nama Instansi -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Nama Instansi / Tempat Kerja <span class="text-red-600">*</span>
            </label>
            <input x-model="nama_instansi" required
              type="text"
              placeholder="Masukkan Nama Instansi / Tempat Kerja"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Unit Kerja / Bagian -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Unit Kerja / Bagian <span class="text-red-600">*</span>
            </label>
            <input x-model="unit_kerja" required
              type="text"
              placeholder="Contoh: Bagian Keuangan"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Jabatan / Posisi -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Jabatan / Posisi <span class="text-red-600">*</span>
            </label>
            <input x-model="jabatan" required
              type="text"
              placeholder="Contoh: Kepala Cabang"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Status Pekerjaan -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Status Pekerjaan <span class="text-red-600">*</span>
            </label>
            <input x-model="status_pekerjaan" required
              type="text"
              placeholder="Contoh : Pegawai Tetap"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Lama Bekerja -->
          <div x-data="{ open:false, selected:'Pilih Lama Bekerja', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Lama Bekerja <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="lama_bekerja" x-model="lama_bekerja" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Lama Bekerja' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
            <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
              <div @click="selected='< 1 Tahun'; value='< 1 Tahun'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                < 1 Tahun
              </div>
              <div @click="selected='1 - 2 Tahun'; value='1 - 2 Tahun'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                1 - 2 Tahun
              </div>
              <div @click="selected='3 - 5 Tahun'; value='3 - 5 Tahun'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                3 - 5 Tahun
              </div>
              <div @click="selected='6 - 10 Tahun'; value='6 - 10 Tahun'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                6 - 10 Tahun
              </div>
              <div @click="selected='> 10 Tahun'; value='> 10 Tahun'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                > 10 Tahun
              </div>
            </div>
          </div>

          <!-- NPWP -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              NPWP <span class="text-red-600">*</span>
            </label>
            <input x-model="npwp" required
              type="text"
              maxlength="16"
              placeholder="Masukkan NPWP"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'').slice(0,16)"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
        </div>

        <!-- ALAMAT -->
        <div class="mt-8">
          <label class="mb-3 flex items-center gap-2 text-sm font-medium text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M16.6663 8.33268C16.6663 12.4935 12.0505 16.8268 10.5005 18.1652C10.3561 18.2738 10.1803 18.3325 9.99967 18.3325C9.81901 18.3325 9.64324 18.2738 9.49884 18.1652C7.94884 16.8268 3.33301 12.4935 3.33301 8.33268C3.33301 6.56457 4.03539 4.86888 5.28563 3.61864C6.53587 2.36839 8.23156 1.66602 9.99967 1.66602C11.7678 1.66602 13.4635 2.36839 14.7137 3.61864C15.964 4.86888 16.6663 6.56457 16.6663 8.33268Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 10.834C11.3807 10.834 12.5 9.7147 12.5 8.33398C12.5 6.95327 11.3807 5.83398 10 5.83398C8.61929 5.83398 7.5 6.95327 7.5 8.33398C7.5 9.7147 8.61929 10.834 10 10.834Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Alamat Tempat Kerja
          </label>
          
          <label class="mb-2 block text-xs font-normal text-gray-900">
              Alamat <span class="text-red-600">*</span>
          </label>

          <textarea x-model="alamat_tempat_kerja" required
            rows="3"
            placeholder="Jalan, RT/RW, Kelurahan"
            class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                  focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20 min-h-36.5"
          ></textarea>
        </div>

        <!-- GRID ALAMAT DETAIL -->
        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-4">

          <!-- Kecamatan -->
          <div x-data="{ open:false, selected:'Pilih Kecamatan', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kecamatan <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="kecamatan" x-model="kecamatan2" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Kecamatan' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Kabupaten / Kota -->
          <div x-data="{ open:false, selected:'Pilih Kabupaten/Kota', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kabupaten/Kota <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="kabupaten" x-model="kabupaten2" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Kabupaten/Kota' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Provinsi -->
          <div x-data="{ open:false, selected:'Pilih Provinsi', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Provinsi <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="provinsi" x-model="provinsi2" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Provinsi' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Kode Pos -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kode Pos <span class="text-red-600">*</span>
            </label>
            <input x-model="kode_pos2" required
              type="text"
              placeholder="Kode Pos"
              class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
        </div>

        <div class="mt-14 p-4 md:p-6 border-t border-[#CFD8DC] flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
  
          <!-- Kembali -->
          <button
            type="button" @click="step = 1"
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
            type="button" @click="nextStep(3)"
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
    </fieldset>

      <!-- FORM CARD STEP 3 -->
      <fieldset :disabled="step !== 3">
      <div x-show="step === 3" class="rounded-2xl border border-[#EEE] bg-white p-5 md:p-8 shadow-md">

        <!-- TITLE -->
        <div class="mb-14 flex items-center gap-3 border-b border-[#EEE] pb-[22px]">
          <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M30 27C32.3869 27 34.6761 26.0518 36.364 24.364C38.0518 22.6761 39 20.3869 39 18C39 15.6131 38.0518 13.3239 36.364 11.636C34.6761 9.94821 32.3869 9 30 9C27.6131 9 25.3239 9.94821 23.636 11.636C21.9482 13.3239 21 15.6131 21 18C21 20.3869 21.9482 22.6761 23.636 24.364C25.3239 26.0518 27.6131 27 30 27ZM9 54C9 51.2422 9.54318 48.5115 10.5985 45.9636C11.6539 43.4158 13.2007 41.1008 15.1508 39.1508C17.1008 37.2007 19.4158 35.6539 21.9636 34.5985C24.5115 33.5432 27.2422 33 30 33C32.7578 33 35.4885 33.5432 38.0364 34.5985C40.5842 35.6539 42.8992 37.2007 44.8492 39.1508C46.7993 41.1008 48.3461 43.4158 49.4015 45.9636C50.4568 48.5115 51 51.2422 51 54H9Z" fill="#212121"/>
          </svg>
          <div>
            <h2 class="text-[28px] font-normal text-[#101828]">
              Data Keluarga
            </h2>
            <p class="text-xl font-normal text-[#4A5565]">
              Mohon lengkapi informasi Keluarga Anda
            </p>
          </div>
        </div>

        <!-- INPUT GRID -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

          <!-- Nama Ayah Kandung -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Nama Ayah Kandung <span class="text-red-600">*</span>
            </label>
            <input x-model="nama_ayah" type="text" placeholder="Nama Lengkap Ayah Kandung" name="name" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20" required>
          </div>

          <!-- Nama Ibu Kandung -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Nama Ibu Kandung <span class="text-red-600">*</span>
            </label>
            <input x-model="nama_ibu" required
              type="text"
              placeholder="Nama Lengkap Ibu Kandung"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- NIK Ayah -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              NIK Ayah <span class="text-red-600">*</span>
            </label>
            <input x-model="nik_ayah" required
              type="text"
              name="nik"
              maxlength="16"
              inputmode="numeric"
              pattern="[0-9]*"
              placeholder="Masukkan NIK Ayah"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'').slice(0,16)"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- NIK Ibu -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              NIK Ibu <span class="text-red-600">*</span>
            </label>
            <input x-model="nik_ibu" required
              type="text"
              name="nik"
              maxlength="16"
              inputmode="numeric"
              pattern="[0-9]*"
              placeholder="Masukkan NIK Ibu"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'').slice(0,16)"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
        </div>

        <!-- ALAMAT -->
        <div class="mt-8">
          
          <label class="mb-2 block text-xs font-normal text-gray-900">
            Alamat <span class="text-red-600">*</span>
          </label>

          <textarea x-model="alamat_keluarga" required
            rows="3"
            placeholder="Jalan, RT/RW, Kelurahan"
            class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-smfocus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20 min-h-36.5"
          ></textarea>
        </div>

        <!-- GRID ALAMAT DETAIL -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

          <!-- Kecamatan -->
          <div x-data="{ open:false, selected:'Pilih Kecamatan', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kecamatan <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="kecamatan" x-model="kecamatan3" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Kecamatan' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Kabupaten / Kota -->
          <div x-data="{ open:false, selected:'Pilih Kabupaten/Kota', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kabupaten/Kota <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="kabupaten" x-model="kabupaten3" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Kabupaten/Kota' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Provinsi -->
          <div x-data="{ open:false, selected:'Pilih Provinsi', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Provinsi <span class="text-red-600">*</span>
            </label>
            <input type="hidden" name="provinsi" x-model="provinsi3" required>
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Provinsi' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
          </div>

          <!-- Kode Pos -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Kode Pos <span class="text-red-600">*</span>
            </label>
            <input x-model="kode_pos3" required
              type="text"
              placeholder="Kode Pos"
              class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>
        </div>


            <!-- INFORMASI KONTAK DARURAT -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
          
              <div class="mt-8">
                <label class="mb-3 flex items-center gap-2 text-sm font-medium text-gray-800">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M16.6663 8.33268C16.6663 12.4935 12.0505 16.8268 10.5005 18.1652C10.3561 18.2738 10.1803 18.3325 9.99967 18.3325C9.81901 18.3325 9.64324 18.2738 9.49884 18.1652C7.94884 16.8268 3.33301 12.4935 3.33301 8.33268C3.33301 6.56457 4.03539 4.86888 5.28563 3.61864C6.53587 2.36839 8.23156 1.66602 9.99967 1.66602C11.7678 1.66602 13.4635 2.36839 14.7137 3.61864C15.964 4.86888 16.6663 6.56457 16.6663 8.33268Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 10.834C11.3807 10.834 12.5 9.7147 12.5 8.33398C12.5 6.95327 11.3807 5.83398 10 5.83398C8.61929 5.83398 7.5 6.95327 7.5 8.33398C7.5 9.7147 8.61929 10.834 10 10.834Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  Informasi Kontak Darurat
                </label>

                <label class="mb-2 block text-xs font-normal text-gray-900">
                  Nama Lengkap Kontak Darurat <span class="text-red-600">*</span>
                </label>
                <input x-model="nama_kontak_darurat" required
                  type="text"
                  placeholder="Nama Lengkap"
                  class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                        focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              </div>

              <!-- Hubungan Nasabah -->
              <div x-data="{ open:false, selected:'Pilih Hubungan', value:'' }" class="relative mt-16">
                <label class="mb-2 block text-xs font-normal text-gray-900">
                  Hubungan dengan Nasabah <span class="text-red-600">*</span>
                </label>
                <input type="hidden" name="nasabah" x-model="nasabah" required>
                <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                  <span x-text="selected" :class="selected === 'Pilih Hubungan' ? 'text-gray-400' : 'text-black'"></span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
                  </svg>
                </div>
                <!-- Options -->
                <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden" required>
                  <div @click="selected='Kakak'; value='Kakak'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                    Kakak
                  </div>
                  <div @click="selected='Adik'; value='Adik'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                    Adik
                  </div>
                  <div @click="selected='Anak'; value='Anak'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                    Anak
                  </div>
                  <div @click="selected='Suami / Istri'; value='Suami / Istri'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                    Suami / Istri
                  </div>
                  <div @click="selected='Saudara'; value='Saudara'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                    Saudara
                  </div>
                  <div @click="selected='Kerabat Lainnya'; value='Kerabat Lainnya'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                    Kerabat Lainnya
                  </div>
                </div>
              </div>

              <div>
                <label class="mb-2 block text-xs font-normal text-gray-900">
                  Nomor Telepon Kontak Darurat <span class="text-red-600">*</span>
                </label>
                <input x-model="telepon_kontak_darurat" required
                  type="text"
                  placeholder="Nomor Telepon"
                  class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                        focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              </div>
            </div>

            <!-- UPLOAD -->
            <div class="mt-12" x-data="{
              fileName: '',
              fileUrl: '',
              fileChosen: false,

              handleFile(e) {
                const file = e.target.files[0];
                if (!file) return;

                // batas 1 MB = 1 * 1024 * 1024 byte
                const maxSize = 1 * 1024 * 1024;

                if (file.size > maxSize) {
                    alert('Ukuran file maksimal 1 MB');
                    this.$refs.fileInput.value = null;
                    return;
                }

                this.fileName = file.name;
                this.$root.file_kk = file.name;
                this.fileChosen = true;

                if (file.type.startsWith('image/')) {
                    this.fileUrl = URL.createObjectURL(file);
                } else {
                    this.fileUrl = '';
                    }
                },
                    removeFile() {
                        this.fileName = '';
                        this.$root.file_kk = '';
                        this.fileUrl = '';
                        this.fileChosen = false;
                        $refs.fileInput.value = null;
                    }
                }">
              
                <input x-model="file2" type="file" x-ref="fileInput" required @change="handleFile" class="hidden" accept=".jpg,.jpeg,.png,.pdf,.mp4" >
                
                <div x-show="!fileChosen" @click="$refs.fileInput.click()" class="mt-2 border-2 border-dashed border-[#CFD8DC] rounded-3xl p-8 flex flex-col items-center justify-center text-center cursor-pointer">
                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                      <path d="M8.75168 20.0004C7.52045 20.0018 6.332 19.5488 5.41402 18.7283C4.49603 17.9078 3.91307 16.7774 3.77682 15.5537C3.64056 14.3301 3.96059 13.0991 4.6756 12.0968C5.3906 11.0944 6.4503 10.3911 7.65168 10.1217C7.30408 8.50052 7.61471 6.80769 8.51524 5.41559C9.41576 4.02348 10.8324 3.04612 12.4536 2.69853C14.0747 2.35093 15.7675 2.66156 17.1596 3.56208C18.5517 4.46261 19.5291 5.87926 19.8767 7.5004H20.0017C21.5516 7.49884 23.0468 8.07325 24.1971 9.11212C25.3473 10.151 26.0706 11.5802 26.2263 13.1223C26.3821 14.6644 25.9593 16.2093 25.04 17.4572C24.1208 18.7051 22.7706 19.567 21.2517 19.8754M18.7517 16.2504L15.0017 12.5004M15.0017 12.5004L11.2517 16.2504M15.0017 12.5004V27.5004" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>

                  <p class="mt-6 text-base font-normal text-[#292D32]">
                      Pilih file KK (Kartu Keluarga) atau seret dan lepaskan di sini
                  </p>
                  <p class="text-base font-normal text-[#A9ACB4] mt-4">
                        Format JPG, PNG, atau PDF • Maksimal 1 MB
                  </p>
                </div>

                <div x-show="fileChosen" class="rounded-3xl p-6 flex flex-col ">

                  <!-- PREVIEW -->
                  <div class="flex flex-col items-start text-center">
                    
                    <!-- Gambar preview -->
                    <template x-if="fileUrl">
                      <img :src="fileUrl" 
                          class="w-64 h-auto rounded-lg border shadow-sm object-contain">
                    </template>

                    <!-- Jika bukan gambar -->
                    <template x-if="!fileUrl">
                      <div class="w-20 h-20 flex items-center justify-center bg-white rounded-lg border text-sm text-gray-500">
                        File
                      </div>
                    </template>

                    <!-- Nama file -->
                    <p class="mt-3 text-sm font-medium text-gray-800 text-center justify-center" x-text="fileName"></p>
                  </div>

                  <!-- INFO BAWAH -->
                  <div class="mt-4 flex items-center gap-6">
                    <p class="text-sm text-green-600 font-medium">
                      File berhasil diupload
                    </p>

                    <button type="button" @click="removeFile()" class="cursor-pointer text-sm text-red-500 font-medium hover:underline">
                      Hapus file
                    </button>
                  </div>
                </div>
            </div>


        <div class="mt-14 p-4 md:p-6 border-t border-[#CFD8DC] flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
  
          <!-- Kembali -->
          <button
            type="button" @click="step = 2"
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
            type="button" @click="nextStep(4)"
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
    </fieldset>

      <!-- FORM CARD STEP 4 -->
      <fieldset :disabled="step !== 4">
      <div x-show="step === 4" class="rounded-2xl border border-[#EEE] bg-white p-5 md:p-8 shadow-md">

        <!-- TITLE -->
        <div class="mb-14 flex items-center gap-3 border-b border-[#EEE] pb-[22px]">
          <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M30 27C32.3869 27 34.6761 26.0518 36.364 24.364C38.0518 22.6761 39 20.3869 39 18C39 15.6131 38.0518 13.3239 36.364 11.636C34.6761 9.94821 32.3869 9 30 9C27.6131 9 25.3239 9.94821 23.636 11.636C21.9482 13.3239 21 15.6131 21 18C21 20.3869 21.9482 22.6761 23.636 24.364C25.3239 26.0518 27.6131 27 30 27ZM9 54C9 51.2422 9.54318 48.5115 10.5985 45.9636C11.6539 43.4158 13.2007 41.1008 15.1508 39.1508C17.1008 37.2007 19.4158 35.6539 21.9636 34.5985C24.5115 33.5432 27.2422 33 30 33C32.7578 33 35.4885 33.5432 38.0364 34.5985C40.5842 35.6539 42.8992 37.2007 44.8492 39.1508C46.7993 41.1008 48.3461 43.4158 49.4015 45.9636C50.4568 48.5115 51 51.2422 51 54H9Z" fill="#212121"/>
          </svg>
          <div>
            <h2 class="text-[28px] font-normal text-[#101828]">
              Data Pinjaman
            </h2>
            <p class="text-xl font-normal text-[#4A5565]">
              Mohon lengkapi informasi Pinjaman Anda
            </p>
          </div>
        </div>

        <!-- INPUT GRID -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

          <!-- Jumlah Pinjaman -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Jumlah Pinjaman <span class="text-red-600">*</span>
            </label>
            <input x-model="jumlah_pinjaman" type="text" @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'')" placeholder="Masukkan Nominal Pinjaman" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20" required>
          </div>

          <!-- Tenor Pinjaman -->
          <div x-data="{ open:false, selected:'Pilih Tenor Pinjaman', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Tenor Pinjaman <span class="text-red-600">*</span>
            </label>
            <input type="text" name="tenor_pinjaman" x-model="tenor_pinjaman" required class="hidden">
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Tenor Pinjaman' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
            <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
              <div @click="selected='6 bulan'; value='6 bulan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                6 bulan
              </div>
              <div @click="selected='12 bulan'; value='12 bulan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                12 bulan
              </div>
              <div @click="selected='18 bulan'; value='18 bulan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                18 bulan
              </div>
              <div @click="selected='24 bulan'; value='24 bulan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                24 bulan
              </div>
              <div @click="selected='36 bulan'; value='36 bulan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                36 bulan
              </div>
            </div>
          </div>

          <!-- Penghasilan Bulanan -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Penghasilan Bulanan <span class="text-red-600">*</span>
            </label>
            <input x-model="penghasilan_bulanan" required
              type="text"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'')"
              placeholder="Masukkan Nominal Penghasilan Perbulan"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Penghasilan Tambahan -->
          <div>
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Penghasilan Tambahan (Opsional) <span class="text-red-600">*</span>
            </label>
            <input x-model="penghasilan_tambahan"
              type="text"
              @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'')"
              placeholder="Masukkan Nominal Penghasilan Tambahan"
              class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm
                    focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
          </div>

          <!-- Cabang Pengajuan Kredit -->
          <div x-data="{ open:false, selected:'Pilih Cabang', value:'' }" class="relative">
            <label class="mb-2 block text-xs font-normal text-gray-900">
              Cabang Pengajuan Kredit <span class="text-red-600">*</span>
            </label>
            <input type="text" name="cabang_pengajuan" x-model="cabang_pengajuan" required class="hidden">
            <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
              <span x-text="selected" :class="selected === 'Pilih Cabang' ? 'text-gray-400' : 'text-black'"></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
              </svg>
            </div>
            <!-- Options -->
            <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
              <div @click="selected='Kantor Pusat Bank Lampung'; value='Kantor Pusat Bank Lampung'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Kantor Pusat Bank Lampung
              </div>
              <div @click="selected='Cabang Lampung Utara'; value='Cabang Lampung Utara'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Cabang Lampung Utara
              </div>
              <div @click="selected='Cabang Metro'; value='Cabang Metro'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Cabang Metro
              </div>
              <div @click="selected='Cabang Pringsewu'; value='Cabang Pringsewu'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Cabang Pringsewu
              </div>
              <div @click="selected='Cabang WayKanan'; value='Cabang WayKanan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 cursor-pointer">
                Cabang WayKanan
              </div>
            </div>
          </div>
        </div>

        <!-- Tujuan Pinjaman -->
        <div class="mt-8">
          
          <label class="mb-2 block text-xs font-normal text-gray-900">
              Tujuan Pinjaman <span class="text-red-600">*</span>
          </label>

          <textarea x-model="tujuan_pinjaman"
            rows="3" required
            placeholder="Jelaskan Tujuan Penggunaan Peminjaman"
            class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm
                  focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20 min-h-36.5"
          ></textarea>
        </div>

        <!-- UPLOAD -->
        <div class="mt-12" x-data="{
            fileName: '',
            fileUrl: '',
            fileChosen: false,

            handleFile(e) {
              const file = e.target.files[0];
              if (!file) return;

              // batas 1 MB = 1 * 1024 * 1024 byte
              const maxSize = 1 * 1024 * 1024;

              if (file.size > maxSize) {
                  alert('Ukuran file maksimal 1 MB');
                  this.$refs.fileInput.value = null;
                  return;
              }

              this.fileName = file.name;
              this.$root.file_gaji = file.name;
              this.fileChosen = true;
              
              if (file.type.startsWith('image/')) {
                this.fileUrl = URL.createObjectURL(file);
                } else {
                  this.fileUrl = '';
                  }
                  },
                  removeFile() {
                    this.fileName = '';
                    this.$root.file_gaji = '';
                    this.fileUrl = '';
                      this.fileChosen = false;
                      $refs.fileInput.value = null;
                   }
              }">
              
              <input name="file_gaji" type="file" required x-ref="fileInput" @change="handleFile" class="hidden" accept=".jpg,.jpeg,.png,.pdf" >
              
              <div x-show="!fileChosen" @click="$refs.fileInput.click()" class="mt-2 border-2 border-dashed border-[#CFD8DC] rounded-3xl p-8 flex flex-col items-center justify-center text-center cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                     <path d="M8.75168 20.0004C7.52045 20.0018 6.332 19.5488 5.41402 18.7283C4.49603 17.9078 3.91307 16.7774 3.77682 15.5537C3.64056 14.3301 3.96059 13.0991 4.6756 12.0968C5.3906 11.0944 6.4503 10.3911 7.65168 10.1217C7.30408 8.50052 7.61471 6.80769 8.51524 5.41559C9.41576 4.02348 10.8324 3.04612 12.4536 2.69853C14.0747 2.35093 15.7675 2.66156 17.1596 3.56208C18.5517 4.46261 19.5291 5.87926 19.8767 7.5004H20.0017C21.5516 7.49884 23.0468 8.07325 24.1971 9.11212C25.3473 10.151 26.0706 11.5802 26.2263 13.1223C26.3821 14.6644 25.9593 16.2093 25.04 17.4572C24.1208 18.7051 22.7706 19.567 21.2517 19.8754M18.7517 16.2504L15.0017 12.5004M15.0017 12.5004L11.2517 16.2504M15.0017 12.5004V27.5004" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

                <p class="mt-6 text-base font-normal text-[#292D32]">
                     Pilih file Slip Gaji (3 Bulan Terakhir) atau seret dan lepaskan di sini
                </p>
                <p class="text-base font-normal text-[#A9ACB4] mt-4">
                      Format JPG, PNG, PDF, atau MP4 • Maksimal 50 MB
                 </p>
              </div>

              <div x-show="fileChosen" class="rounded-3xl p-6 flex flex-col ">

                <!-- PREVIEW -->
                <div class="flex flex-col items-start text-center">
                  
                  <!-- Gambar preview -->
                  <template x-if="fileUrl">
                    <img :src="fileUrl" 
                        class="w-64 h-auto rounded-lg border shadow-sm object-contain">
                  </template>

                  <!-- Jika bukan gambar -->
                  <template x-if="!fileUrl">
                    <div class="w-20 h-20 flex items-center justify-center bg-white rounded-lg border text-sm text-gray-500">
                      File
                    </div>
                  </template>

                  <!-- Nama file -->
                  <p class="mt-3 text-sm font-medium text-gray-800 text-center justify-center" x-text="fileName"></p>
                </div>

                <!-- INFO BAWAH -->
                <div class="mt-4 flex items-center gap-6">
                  <p class="text-sm text-green-600 font-medium">
                    File berhasil diupload
                  </p>

                  <button type="button" @click="removeFile()" class="cursor-pointer text-sm text-red-500 font-medium hover:underline">
                    Hapus file
                  </button>
                </div>
              </div>


              <div class="mt-14 p-4 md:p-6 border-t border-[#CFD8DC] flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
  
                <!-- Kembali -->
                <button type="button" @click="step = 3" class="flex items-center gap-2 rounded-lg bg-gray-100 px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-200">
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6"/>
                  </svg>
                  Kembali
                </button>

                <!-- Selanjutnya -->
                <button type="button" @click="nextStep(5)" class="flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                  Selanjutnya
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 6l6 6-6 6"/>
                  </svg>
                </button>
              </div>
            </div>
  
        </div>
      </fieldset>

        <!-- FORM CARD STEP 5 : PREVIEW -->
        <fieldset :disabled="step !== 5">
        <div x-show="step === 5" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Pribadi
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Lengkap</p>
                            <p class="font-medium text-black" x-text="nama"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Tempat Lahir</p>
                            <p class="font-medium text-black" x-text="tempat_lahir"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Jenis Kelamin</p>
                            <p class="font-medium text-black" x-text="jenis_kelamin"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">No. Telepon</p>
                            <p class="font-medium text-black" x-text="no_telepon"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Agama</p>
                            <p class="font-medium text-black" x-text="agama"></p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">NIK</p>
                            <p class="font-medium text-black" x-text="nik"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Tanggal Lahir</p>
                            <p class="font-medium text-black" x-text="tanggal_lahir"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Status Perkawinan</p>
                            <p class="font-medium text-black" x-text="status_perkawinan"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Email</p>
                            <p class="font-medium text-black" x-text="email"></p>
                        </div>
                    </div>

                </div>

                {{-- ALAMAT --}}
                <div class="mt-6">
                    <p class="text-[#757575] mb-2">Alamat</p>
                    <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-36.5" 
                      x-text="alamat">
                    </div>
                </div>

                {{-- GRID WILAYAH --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm sm:text-base">

                    <div>
                        <p class="text-[#757575]">Kecamatan</p>
                        <p class="font-medium text-black" x-text="kecamatan"></p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kabupaten / Kota</p>
                        <p class="font-medium text-black" x-text="kabupaten"></p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Provinsi</p>
                        <p class="font-medium text-black" x-text="provinsi"></p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kode Pos</p>
                        <p class="font-medium text-black" x-text="kode_pos"></p>
                    </div>

                </div>

            </div>

            {{-- CARD DATA PEKERJAAN --}}
            <div x-show="step === 5" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Pekerjaan
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Instansi / Tempat Kerja</p>
                            <p class="font-medium text-black" x-text="nama_instansi"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Jabatan / Posisi</p>
                            <p class="font-medium text-black" x-text="jabatan"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Lama Bekerja</p>
                            <p class="font-medium text-black" x-text="lama_bekerja"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Alamat Tempat Kerja</p>
                            <p class="font-medium text-black" x-text="alamat_tempat_kerja"></p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Unit Kerja Bagian</p>
                            <p class="font-medium text-black" x-text="unit_kerja"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Status Pekerjaan</p>
                            <p class="font-medium text-black" x-text="status_pekerjaan"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">NPWP</p>
                            <p class="font-medium text-black" x-text="npwp"></p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- CARD DATA KELUARGA --}}
            <div x-show="step === 5" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Keluarga
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Ayah Kandung</p>
                            <p class="font-medium text-black" x-text="nama_ayah"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">NIK Ayah</p>
                            <p class="font-medium text-black" x-text="nik_ayah"></p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Ibu Kandung</p>
                            <p class="font-medium text-black" x-text="nama_ibu"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">NIK Ibu</p>
                            <p class="font-medium text-black" x-text="nik_ibu"></p>
                        </div>
                    </div>

                </div>

                {{-- ALAMAT --}}
                <div class="mt-6">
                    <p class="text-[#757575] mb-2">Alamat</p>
                    <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-36.5"
                      x-text="alamat_keluarga">
                    </div>
                </div>

                {{-- GRID WILAYAH --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm sm:text-base">

                    <div>
                        <p class="text-[#757575]">Kecamatan</p>
                        <p class="font-medium text-black" x-text="kecamatan3"></p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kabupaten / Kota</p>
                        <p class="font-medium text-black" x-text="kabupaten3"></p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Provinsi</p>
                        <p class="font-medium text-black" x-text="provinsi3"></p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kode Pos</p>
                        <p class="font-medium text-black" x-text="kode_pos3"></p>
                    </div>

                </div>

            </div>

            {{-- CARD DATA KONTAK DARURAT --}}
            <div x-show="step === 5" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Kontak Darurat
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Lengkap Kontak Darurat</p>
                            <p class="font-medium text-black" x-text="nama_kontak_darurat"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Nomor Telepon Kontak Darurat</p>
                            <p class="font-medium text-black" x-text="telepon_kontak_darurat"></p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Hubungan dengan Nasabah</p>
                            <p class="font-medium text-black" x-text="nasabah"></p>
                        </div>
                    </div>

                </div>

            </div>

            {{-- CARD DATA PINJAMAN --}}
            <div x-show="step === 5" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Pinjaman
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Jumlah Pinjaman</p>
                            <p class="font-medium text-black" x-text="jumlah_pinjaman"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Penghasilan Bulanan</p>
                            <p class="font-medium text-black" x-text="penghasilan_bulanan"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Cabang Pengajuan Kredit</p>
                            <p class="font-medium text-black" x-text="cabang_pengajuan"></p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Tenor Pinjaman</p>
                            <p class="font-medium text-black" x-text="tenor_pinjaman"></p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Penghasilan Tambahan</p>
                            <p class="font-medium text-black" x-text="penghasilan_tambahan"></p>
                        </div>
                    </div>

                </div>


                <!-- Tombol -->
                <div class="mt-8 flex gap-4">
                  <button @click="step = 4"
                    class="px-6 py-2 rounded-lg border">
                    Kembali
                  </button>

                  <button type="submit"
                    class="px-6 py-2 rounded-lg bg-blue-600 text-white">
                    Submit Pengajuan
                  </button>
                </div>
            </div>
          <fieldset>
      </div>
    </form>
  </div>
</div>

@endsection
