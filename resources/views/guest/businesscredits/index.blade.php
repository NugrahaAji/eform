@extends('layouts.app')

@section('title', 'Kredit Aneka Usaha - e-Form Bank Lampung')

@section('content')

{{-- HERO SECTION --}}
<section class="w-full min-h-[calc(100svh-106px)] bg-white relative overflow-hidden">
  <div class="relative max-w-[1440px] mx-auto px-4 md:px-6 py-20 md:py-28">
    <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12 md:gap-16">

      {{-- TEXT CONTENT --}}
      <div class="space-y-5">
        <span class="h-9 inline-block px-4 py-2 rounded-full bg-[#DBEAFE] text-[#1C398E] text-sm font-normal tracking-wide">
          Layanan Kredit
        </span>

        <h1 class="text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828] leading-tight">
          {{ $heroTitle }}
        </h1>

        <p class="text-lg md:text-xl lg:text-2xl text-[#4A5565] font-normal leading-relaxed">
            {{ $subHeroTitle }}
        </p>

        <div x-data class="flex flex-col sm:flex-row gap-[16px] pt-3">
          <a
            href="#" @click.prevent="window.dispatchEvent(new Event('open-modal'))"
            class="inline-flex items-center justify-center gap-y-36 bg-gradient-to-br from-[#FF6900] to-[#F54900] hover:bg-[#F54900] text-white font-medium text-xl px-8 py-4 rounded-lg transition-all duration-300 hover:shadow-lg"
          >
            Ajukan Kredit Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M4.16675 10H15.8334" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 4.16666L15.8333 9.99999L10 15.8333" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>

          <a
            href="#persyaratan"
            class="inline-flex items-center justify-center gap-2 bg-white text-[#101828] font-normal hover:font-medium text-xl px-8 py-4 rounded-lg transition-all duration-300">
            Pelajari lebih lanjut
          </a>
        </div>
      </div>

      {{-- ILLUSTRATION --}}
      <div class="relative flex justify-center md:justify-end">
        <img src="{{ asset('assets/images/Credit.png') }}" alt="Kredit Aneka Usaha">
      </div>

    </div>
  </div>
</section>

{{-- KEUNTUNGAN SECTION --}}
<section class="min-h-[calc(100svh-106px)] py-20 md:py-24 bg-white">
  <div class="max-w-[1440px] mx-auto px-4 md:px-6">

    <div class="text-center mb-16">
      <span class="h-9 inline-block px-4 py-2 rounded-full bg-[#DBEAFE] text-[#1C398E] text-sm font-normal tracking-wide">
        Keuntungan
      </span>
      <h2 class="mt-7 text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
        Keuntungan Pakai Kredit Aneka Usaha
      </h2>
    </div>

<div class="grid grid-cols-3 gap-6">
    <div
    class="bg-gradient-to-br from-[#155DFC] to-[#193CB8] rounded-2xl shadow-md py-4 px-10 flex flex-col justify-center text-white max-w-[567px]">
    <h3 class="font-regular text-[24px] ">
      Suku bunga Bersaing
    </h3>
    <h1 class="font-medium text-[180px] leading-none tracking-[-20px]">
      3.5%
    </h1>

  </div>



  <div class="flex flex-col gap-6 ">

    {{-- CARD ATAS --}}
    <div
      class="bg-white rounded-2xl border border-[#EEE] shadow-md px-10 py-6  flex flex-col gap-[3px]">
      <div class="flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
          <path d="M10.9322 12.4032C10.5708 12.162 10.1506 12.0235 9.71664 12.0025C9.28264 11.9814 8.85107 12.0785 8.46796 12.2835C8.08485 12.4885 7.76457 12.7936 7.5413 13.1664C7.31802 13.5391 7.20013 13.9655 7.2002 14.4V33.6C7.20013 34.0345 7.31802 34.4609 7.5413 34.8336C7.76457 35.2064 8.08485 35.5115 8.46796 35.7165C8.85107 35.9215 9.28264 36.0186 9.71664 35.9975C10.1506 35.9764 10.5708 35.8379 10.9322 35.5968L24.0002 26.8848V33.6C24.0001 34.0345 24.118 34.4609 24.3413 34.8336C24.5646 35.2064 24.8848 35.5115 25.268 35.7165C25.6511 35.9215 26.0826 36.0186 26.5166 35.9975C26.9506 35.9764 27.3708 35.8379 27.7322 35.5968L42.1322 25.9968C42.4609 25.7776 42.7304 25.4807 42.9168 25.1324C43.1032 24.784 43.2007 24.3951 43.2007 24C43.2007 23.6049 43.1032 23.216 42.9168 22.8676C42.7304 22.5193 42.4609 22.2224 42.1322 22.0032L27.7322 12.4032C27.3708 12.162 26.9506 12.0235 26.5166 12.0025C26.0826 11.9814 25.6511 12.0785 25.268 12.2835C24.8848 12.4885 24.5646 12.7936 24.3413 13.1664C24.118 13.5391 24.0001 13.9655 24.0002 14.4V21.1152L10.9322 12.4032Z" fill="#34C759"/>
        </svg>
      </div>
      <h3 class="font-normal text-[24px] text-[#000]">
        Proses Kredit Cepat
      </h3>
    </div>

    {{-- CARD BAWAH --}}
    <div
      class="bg-white rounded-2xl border border-[#EEE] shadow-md px-10 py-6 flex flex-col gap-[3px]">
      <div class="flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.5998 4.80005C8.32677 4.80005 7.10587 5.30576 6.20569 6.20594C5.30552 7.10611 4.7998 8.32701 4.7998 9.60005V36C4.7998 37.9096 5.55837 39.741 6.90864 41.0912C8.2589 42.4415 10.0902 43.2001 11.9998 43.2001C13.9094 43.2001 15.7407 42.4415 17.091 41.0912C18.4412 39.741 19.1998 37.9096 19.1998 36V9.60005C19.1998 8.32701 18.6941 7.10611 17.7939 6.20594C16.8937 5.30576 15.6728 4.80005 14.3998 4.80005H9.5998ZM11.9998 38.4001C12.6363 38.4001 13.2468 38.1472 13.6969 37.6971C14.1469 37.247 14.3998 36.6366 14.3998 36C14.3998 35.3635 14.1469 34.7531 13.6969 34.303C13.2468 33.8529 12.6363 33.6 11.9998 33.6C11.3633 33.6 10.7528 33.8529 10.3027 34.303C9.85266 34.7531 9.5998 35.3635 9.5998 36C9.5998 36.6366 9.85266 37.247 10.3027 37.6971C10.7528 38.1472 11.3633 38.4001 11.9998 38.4001ZM23.9998 34.1833L35.7598 22.4233C36.6597 21.5231 37.1652 20.3024 37.1652 19.0296C37.1652 17.7569 36.6597 16.5362 35.7598 15.636L32.3638 12.24C31.4637 11.3402 30.243 10.8347 28.9702 10.8347C27.6974 10.8347 26.4767 11.3402 25.5766 12.24L23.9998 13.8168V34.1833ZM38.3998 43.2001H21.7702L36.1702 28.8H38.3998C39.6728 28.8 40.8937 29.3058 41.7939 30.2059C42.6941 31.1061 43.1998 32.327 43.1998 33.6V38.4001C43.1998 39.6731 42.6941 40.894 41.7939 41.7942C40.8937 42.6943 39.6728 43.2001 38.3998 43.2001Z" fill="#CB30E0"/>
        </svg>
      </div>
      <h3 class="font-normal text-[24px] text-[#000]">
        Persyaratan Ringan
      </h3>
    </div>

  </div>

  <div
    class="bg-white rounded-2xl border border-[#EEE] shadow-md h-full flex flex-col items-center justify-center text-center gap-3 py-6 px-9 ">
        <div class="flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 160 160" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M96 12.688L64 44.688V147.312L96 115.312V12.688ZM29.656 26.344C28.5372 25.2255 27.1119 24.4639 25.5603 24.1553C24.0086 23.8468 22.4004 24.0052 20.9388 24.6106C19.4772 25.2159 18.2279 26.241 17.3488 27.5563C16.4697 28.8716 16.0003 30.418 16 32V112C16.0005 114.122 16.8436 116.156 18.344 117.656L48 147.312V44.688L29.656 26.344ZM141.656 42.344L112 12.688V115.312L130.344 133.656C131.463 134.774 132.888 135.536 134.44 135.845C135.991 136.153 137.6 135.995 139.061 135.389C140.523 134.784 141.772 133.759 142.651 132.444C143.53 131.128 144 129.582 144 128V48C144 45.8784 143.156 43.8439 141.656 42.344Z" fill="#00C8B3"/>
            </svg>
        </div>

        <h3 class="font-normal text-[24px] text-[#000] -leading-1">
            Diberikan pendampingan pengelolaan manajemen keuangan bagi usaha mikro
        </h3>
    </div>

</div>


  </div>
</section>

{{-- PERSYARATAN SECTION --}}
<section class="min-h-[calc(100svh-106px)] py-20 md:py-24 bg-white ">
  <div class="max-w-[1440px] mx-auto px-4 md:px-6">

    <div class="text-center -z-1">
      <span class="h-9 inline-block px-4 py-2 rounded-full bg-[#DBEAFE] text-[#1C398E] text-sm font-normal tracking-wide">
        Syarat
      </span>
      <h2 class="mt-6 mb-5 text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
        Syarat Mendaftar Kredit Aneka Usaha
      </h2>

      <img src="{{ asset('assets/images/Regulation.png') }}" alt="Persyaratan">
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 rounded-2xl bg-gradient-to-br from-[#155DFC] to-[#193CB8] z-2 -mt-4">
    <!-- KIRI : PER-ORANGAN -->
    <div class="bg-white py-10 px-[100px] shadow-md border border-[#EEEEEE] rounded-2xl">

        <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 rounded-[14px] bg-[#DBEAFE] flex items-center justify-center">
            <span class="material-icons text-[#1C398E]">person</span>
        </div>
        <h3 class="text-[28px] font-medium text-[#000] border-b-2 border-[#DBEAFE] pb-2">
            Per-orangan
        </h3>
        </div>

        <ul class="space-y-4 text-[#4A5565] text-xl font-normal leading-relaxed">
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            Fotokopi KTP
        </li>
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            Fotokopi KK
        </li>
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            Buku nikah / Surat Keterangan Status
        </li>
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            Surat Keterangan Usaha (SKU)
        </li>
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            SPT PBB tahun terakhir dari jaminan
        </li>
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            Fotokopi jaminan yang diagunkan
        </li>
        <li class="flex gap-4">
            <span class="w-2 h-2 bg-[#155DFC] rounded-full mt-2"></span>
            NPWP
        </li>
        </ul>
    </div>

  <!-- KANAN : KELOMPOK -->
  <div class=" py-10 px-[100px] text-white">

    <div class="flex items-center gap-4 mb-8">
      <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
        <span class="material-icons text-white">groups</span>
      </div>
      <h3 class="text-[28px] font-medium border-b-2 border-white/40 pb-2">
        Kelompok
      </h3>
    </div>

    <ul class="space-y-4 text-white/90 text-xl font-normal leading-relaxed">
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Anggota melakukan kegiatan produktif
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Terdaftar pada Dinas Teknis setempat
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Memiliki organisasi dengan pengurus aktif
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Surat Keterangan Usaha (SKU)
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Identitas pengurus & anggota (KTP, KK, dll)
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        RAB (Rencana Anggaran Belanja)
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Fotokopi NPWP (pinjaman &gt; Rp100 jt)
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Rekening tabungan/giro Bank Lampung
      </li>
      <li class="flex gap-3">
        <span class="w-2 h-2 bg-white rounded-full mt-2"></span>
        Bukti kepemilikan agunan
      </li>
    </ul>

  </div>

</div>

  </div>
</section>

{{-- CTA SECTION --}}
<section class="min-h-[calc(100svh-106px)] relative py-20 md:py-24 overflow-hidden
         bg-[url('/assets/images/BackgroundApply.png')]
         bg-cover bg-center
         flex items-center justify-center">

  <div x-data class="max-w-[1440px] mx-auto px-4 md:px-6 text-center">

    <h2 class="text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828] mb-8">
      Tertarik Dengan Layanan Kami?
    </h2>
    <a href="#" @click.prevent="window.dispatchEvent(new Event('open-modal'))" class="inline-flex items-center gap-3 bg-gradient-to-br from-[#FF6900] to-[#F54900] hover:bg-[#F54900] text-white font-medium text-xl px-8 py-4 rounded-[10px] transition-all duration-300 hover:shadow-xl">
      Ajukan Kredit Sekarang
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
        <path d="M4.1665 10H15.8332" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M10 4.16675L15.8333 10.0001L10 15.8334" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    </a>
  </div>
</section>

@push('modals')
<x-modal-choose-category />
@endpush

@endsection
