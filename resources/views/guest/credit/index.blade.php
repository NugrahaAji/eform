@extends('layouts.app')

@section('title', 'Kredit Aneka Usaha - e-Form Bank Lampung')

@section('content')

{{-- HERO SECTION --}}
<section class="w-full min-h-[calc(100svh-106px)] bg-white relative overflow-hidden fade-section">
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

        <div class="flex flex-col sm:flex-row gap-[16px] pt-3">
          <a
            href="{{route('kredit.form')}}"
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
      <div class="flex justify-center md:justify-end">
        <img src="{{ asset('assets/images/Credit.png') }}" alt="Kredit Aneka Usaha">
      </div>

    </div>
  </div>
</section>

{{-- KEUNTUNGAN SECTION --}}
<section class="min-h-[calc(100svh-106px)] py-20 md:py-24 bg-white fade-section">
  <div class="max-w-[1440px] mx-auto px-4 md:px-6">

    <div class="text-center mb-16">
      <span class="h-9 inline-block px-4 py-2 rounded-full bg-[#DBEAFE] text-[#1C398E] text-sm font-normal tracking-wide">
        Keuntungan
      </span>
      <h2 class="mt-7 text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
        Keuntungan Pakai Kredit Aneka Usaha
      </h2>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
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
<section id="persyaratan" class="scroll-mt-10 min-h-[calc(100svh-106px)] py-20 md:py-24 bg-white fade-section">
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


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 rounded-2xl z-2 mt-12">

      <div class="rounded-2xl shadow-lg px-6 py-8 space-y-3.5">
          <svg xmlns="http://www.w3.org/2000/svg" width="55" height="81" viewBox="0 0 55 81" fill="none">
            <path d="M0.5 80.5V0.5H41L54.5 16.6616V80.5H0.5Z" fill="white"/>
            <path d="M41 0.5H0.5V80.5H54.5V16.6616M41 0.5V16.6616H54.5M41 0.5L54.5 16.6616" stroke="black"/>
            <path d="M8 28.7832H47" stroke="black"/>
            <path d="M8 40.0957H47" stroke="black"/>
            <path d="M8 51.4092H47" stroke="black"/>
            <path d="M8 17.4697H26" stroke="black"/>
            <path d="M8 62.7227H26" stroke="black"/>
            <rect x="34" y="58.374" width="15.5" height="16.7778" fill="white"/>
            <rect x="34" y="58.374" width="15.5" height="16.7778" fill="#165DF5"/>
            <rect x="34" y="58.374" width="15.5" height="16.7778" stroke="black"/>
          </svg>
        <h3 class="text-4xl font-medium text-black">
          KTP & Kartu Keluarga
        </h3>
        <p class="text-[#627084] text-lg font-normal">
          Unggah KTP dan Kartu Keluarga yang masih berlaku.
        </p>
      </div>

      <div class="rounded-2xl shadow-lg px-6 py-8 space-y-3.5">
        <svg xmlns="http://www.w3.org/2000/svg" width="70" height="81" viewBox="0 0 70 81" fill="none">
          <path d="M51.9681 48.5966C69 48.5966 69 42.8547 69 42.8547V37.6783C69 37.6783 69 35.8485 65.0794 34.4316L35.6459 35.9038C34.345 36.8655 34.2266 37.6783 34.2266 37.6783V39.266C34.2266 39.266 35.8421 40.1823 36.3555 40.7015C36.869 41.2208 37.7749 42.137 37.7749 42.8547V46.3079C40.2992 47.5251 44.6108 48.5966 51.9681 48.5966Z" fill="white"/>
          <path d="M51.9681 55.7739C69 55.7739 69 50.0321 69 50.0321V42.8547C69 42.8547 69 48.5966 51.9681 48.5966C44.6108 48.5966 40.2992 47.5251 37.7749 46.3079V53.4853C40.2992 54.7025 44.6108 55.7739 51.9681 55.7739Z" fill="white"/>
          <path d="M69 50.0321C69 50.0321 69 55.7739 51.9681 55.7739C44.6108 55.7739 40.2992 54.7025 37.7749 53.4853L37.7922 62.1064C40.3189 63.3202 44.6276 64.3867 51.9681 64.3867C69 64.3867 69 58.6449 69 58.6449V50.0321Z" fill="white"/>
          <path d="M69 58.6449C69 58.6449 69 64.3867 51.9681 64.3867C44.6276 64.3867 40.3189 63.3202 37.7922 62.1064L37.8103 71.0721C40.3395 72.0989 44.6451 72.9995 51.9681 72.9995C69 72.9995 69 68.1276 69 68.1276V58.6449Z" fill="white"/>
          <path d="M69 50.0321C69 50.0321 69 55.7739 51.9681 55.7739C44.6108 55.7739 40.2992 54.7025 37.7749 53.4853M69 50.0321V42.8547M69 50.0321V58.6449M69 58.6449C69 58.6449 69 64.3867 51.9681 64.3867C44.6276 64.3867 40.3189 63.3202 37.7922 62.1064M69 58.6449V68.1276M69 42.8547C69 42.8547 69 48.5966 51.9681 48.5966C44.6108 48.5966 40.2992 47.5251 37.7749 46.3079M69 42.8547V37.6783M69 68.1276C69 68.1276 69 72.9995 51.9681 72.9995C44.6451 72.9995 40.3395 72.0989 37.8103 71.0721L37.7922 62.1064M69 68.1276V37.6783M69 37.6783C69 37.6783 69 35.8485 65.0794 34.4316L35.6459 35.9038C34.345 36.8655 34.2266 37.6783 34.2266 37.6783V39.266C34.2266 39.266 35.8421 40.1823 36.3555 40.7015C36.869 41.2208 37.7749 42.137 37.7749 42.8547M37.7749 46.3079V53.4853M37.7749 46.3079C37.7749 46.3079 37.7749 43.5724 37.7749 42.8547M37.7749 46.3079V42.8547M37.7749 53.4853L37.7922 62.1064" stroke="#165DF5"/>
          <path d="M4 43.8018C4 43.8018 4.69624 48.9729 21.4061 48.9729C38.1159 48.9729 38.1159 43.8018 38.1159 43.8018V42.509C38.1159 42.509 38.1159 37.3379 21.4061 37.3379C4.69624 37.3379 4 42.509 4 42.509V43.8018Z" fill="white"/>
          <path d="M4 51.5585C4 51.5585 4.69624 56.7296 21.4061 56.7296C38.1159 56.7296 38.1159 51.5585 38.1159 51.5585V43.8018C38.1159 43.8018 38.1159 48.9729 21.4061 48.9729C4.69624 48.9729 4 43.8018 4 43.8018V51.5585Z" fill="white"/>
          <path d="M21.4061 56.7296C4.69624 56.7296 4 51.5585 4 51.5585V59.3152C4 59.3152 4.69624 64.4863 21.4061 64.4863C38.1159 64.4863 38.1159 59.3152 38.1159 59.3152V51.5585C38.1159 51.5585 38.1159 56.7296 21.4061 56.7296Z" fill="white"/>
          <path d="M21.4061 64.4863C4.69624 64.4863 4 59.3152 4 59.3152V67.0719C4 67.0719 4.69624 72.243 21.4061 72.243C38.1159 72.243 38.1159 67.0719 38.1159 67.0719V59.3152C38.1159 59.3152 38.1159 64.4863 21.4061 64.4863Z" fill="white"/>
          <path d="M21.4061 72.243C4.69624 72.243 4 67.0719 4 67.0719V74.8286C4 74.8286 4.69624 79.9998 21.4061 79.9998C38.1159 79.9998 38.1159 74.8286 38.1159 74.8286V67.0719C38.1159 67.0719 38.1159 72.243 21.4061 72.243Z" fill="white"/>
          <path d="M4 51.5585C4 51.5585 4.69624 56.7296 21.4061 56.7296C38.1159 56.7296 38.1159 51.5585 38.1159 51.5585M4 51.5585V43.8018M4 51.5585V59.3152M38.1159 51.5585V43.8018M38.1159 51.5585V59.3152M4 59.3152C4 59.3152 4.69624 64.4863 21.4061 64.4863C38.1159 64.4863 38.1159 59.3152 38.1159 59.3152M4 59.3152V67.0719M38.1159 59.3152V67.0719M4 67.0719C4 67.0719 4.69624 72.2431 21.4061 72.2431C38.1159 72.2431 38.1159 67.0719 38.1159 67.0719M4 67.0719V74.8286M38.1159 67.0719V74.8286M4 43.8018C4 43.8018 4.69624 48.9729 21.4061 48.9729C38.1159 48.9729 38.1159 43.8018 38.1159 43.8018M4 43.8018V42.509M38.1159 43.8018V42.509M4 74.8286C4 74.8286 4.69624 79.9998 21.4061 79.9998C38.1159 79.9998 38.1159 74.8286 38.1159 74.8286M4 74.8286V42.509M38.1159 74.8286V42.509M38.1159 42.509C38.1159 42.509 38.1159 37.3379 21.4061 37.3379C4.69624 37.3379 4 42.509 4 42.509" stroke="#165DF5"/>
          <path d="M49.2803 0.5C59.9004 0.500249 68.5 9.01202 68.5 19.5C68.5 29.988 59.9004 38.4998 49.2803 38.5C38.6599 38.5 30.0596 29.9881 30.0596 19.5C30.0596 9.01187 38.6599 0.5 49.2803 0.5Z" fill="white" stroke="#165DF5"/>
          <path d="M54.9146 28.8914C53.4915 30.0003 51.7997 30.6431 49.9845 30.6431C44.9279 30.6431 40.8287 25.6543 40.8287 19.5003C40.8287 13.3462 44.9279 8.35742 49.9845 8.35742C51.7997 8.35742 53.4915 9.00027 54.9146 10.1091" stroke="#165DF5"/>
          <path d="M52.0972 18.1074H38.0113" stroke="#165DF5"/>
          <path d="M51.3926 22.9824H38.011" stroke="#165DF5"/>
        </svg>
        <h3 class="text-4xl font-medium text-black">
          Dokumen Penghasilan
        </h3>
        <p class="text-[#627084] text-lg font-normal">
          Ajukan kredit pegawai, klik untuk informasi lengkapnya.
        </p>
      </div>

      <div class="rounded-2xl shadow-lg px-6 py-8 space-y-3.5">
        <svg xmlns="http://www.w3.org/2000/svg" width="78" height="82" viewBox="0 0 78 82" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.16052 36.6481V80.6885H19.2518V47.5572H34.3887V80.6885H67.5008V36.6481L38.4883 9.57736L9.16052 36.6481ZM42.2726 47.5572H51.2601H60.2477V57.0521V66.5471H51.2601H42.2726V57.0521V47.5572Z" fill="white"/>
          <path d="M38.4883 9.57736L67.5008 36.6481L73.1771 41.4966L76.646 36.6481L38.4883 0.688477L22.09 16.271L13.2601 24.6615L0.645996 36.6481L3.79952 41.4966L9.16052 36.6481L38.4883 9.57736Z" fill="#165DF5"/>
          <path d="M19.2518 47.5572V80.6885H34.3887V47.5572H19.2518Z" fill="#165DF5"/>
          <path d="M51.2601 66.5471H60.2477V57.0521H51.2601V66.5471Z" fill="#165DF5"/>
          <path d="M60.2477 47.5572H51.2601V57.0521H60.2477V47.5572Z" fill="#165DF5"/>
          <path d="M51.2601 47.5572H42.2726V57.0521H51.2601V47.5572Z" fill="#165DF5"/>
          <path d="M42.2726 66.5471H51.2601V57.0521H42.2726V66.5471Z" fill="#165DF5"/>
          <path d="M13.2601 9.57736V24.6615L22.09 16.271V9.57736H13.2601Z" fill="#165DF5"/>
          <path d="M11.0526 9.57736H13.2601H22.09H24.2974V3.51676H11.0526V9.57736Z" fill="#165DF5"/>
          <path d="M9.16052 36.6481V80.6885H19.2518M9.16052 36.6481L38.4883 9.57736L67.5008 36.6481M9.16052 36.6481L3.79952 41.4966L0.645996 36.6481L13.2601 24.6615M19.2518 80.6885V47.5572H34.3887V80.6885M19.2518 80.6885H34.3887M34.3887 80.6885H67.5008V36.6481M67.5008 36.6481L73.1771 41.4966L76.646 36.6481L38.4883 0.688477L22.09 16.271M13.2601 24.6615V9.57736M13.2601 24.6615L22.09 16.271M13.2601 9.57736H11.0526V3.51676H24.2974V9.57736H22.09M13.2601 9.57736H22.09M22.09 9.57736V16.271M51.2601 47.5572H42.2726V57.0521M51.2601 47.5572H60.2477V57.0521M51.2601 47.5572V57.0521M51.2601 66.5471H60.2477V57.0521M51.2601 66.5471H42.2726V57.0521M51.2601 66.5471V57.0521M51.2601 57.0521H60.2477M51.2601 57.0521H42.2726" stroke="black"/>
        </svg>
        <h3 class="text-4xl font-medium text-black">
          Informasi Keluarga
        </h3>
        <p class="text-[#627084] text-lg font-normal">
          Sampaikan keluhan Anda, klik untuk informasi selengkapnya.
        </p>
      </div>

      <div class="rounded-2xl shadow-lg px-6 py-8 space-y-3.5">
        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="82" viewBox="0 0 64 82" fill="none">
          <g filter="url(#filter0_d_2333_10560)">
            <path d="M5 8.02999C5 4.14744 8.55307 1 12.936 1H51.064C55.4469 1 59 4.14743 59 8.02998V73.97C59 77.8526 55.4469 81 51.064 81H12.936C8.55308 81 5 77.8526 5 73.97V8.02999Z" fill="#356DF0"/>
            <path d="M8.61241 8.67369C8.61241 6.20297 10.8735 4.20006 13.6626 4.20006H50.5236C53.3127 4.20006 55.5738 6.20298 55.5738 8.67369V70.1264C55.5738 72.5971 53.3127 74.6 50.5236 74.6H13.6626C10.8735 74.6 8.61241 72.5971 8.61241 70.1264V8.67369Z" fill="white"/>
            <path d="M30.8028 57.4095L30.8028 24.5983H32.9048L32.9048 57.4095H30.8028ZM37.8777 34.4417C37.7239 33.1429 37.1001 32.1346 36.0064 31.4169C34.9127 30.6991 33.5712 30.3403 31.9819 30.3403C30.8199 30.3403 29.8031 30.5282 28.9315 30.9042C28.0685 31.2802 27.3935 31.7971 26.9065 32.4551C26.428 33.113 26.1887 33.8606 26.1887 34.698C26.1887 35.3987 26.3553 36.001 26.6886 36.5052C27.0304 37.0008 27.4661 37.4152 27.9959 37.7484C28.5257 38.0731 29.0811 38.3423 29.6621 38.5559C30.2431 38.761 30.7772 38.9276 31.2642 39.0557L33.9301 39.7735C34.6137 39.9529 35.3741 40.2007 36.2115 40.5169C37.0574 40.833 37.8649 41.2645 38.6339 41.8114C39.4115 42.3497 40.0523 43.0418 40.5564 43.8877C41.0606 44.7336 41.3126 45.7718 41.3126 47.0022C41.3126 48.4206 40.9409 49.7023 40.1976 50.8473C39.4627 51.9922 38.3861 52.9022 36.9677 53.5773C35.5579 54.2523 33.8447 54.5898 31.8281 54.5898C29.9483 54.5898 28.3206 54.2865 26.9449 53.6798C25.5778 53.0731 24.5012 52.2272 23.7151 51.142C22.9375 50.0569 22.4975 48.7966 22.3949 47.3611H25.676C25.7615 48.3522 26.0947 49.1725 26.6758 49.8219C27.2653 50.4628 28.0087 50.9412 28.9059 51.2574C29.8116 51.565 30.7857 51.7188 31.8281 51.7188C33.0415 51.7188 34.1309 51.5223 35.0964 51.1292C36.062 50.7276 36.8267 50.1722 37.3907 49.463C37.9546 48.7453 38.2366 47.9079 38.2366 46.9509C38.2366 46.0794 37.9931 45.3702 37.506 44.8233C37.019 44.2765 36.3781 43.8322 35.5835 43.4904C34.7888 43.1486 33.9301 42.8495 33.0073 42.5932L29.7774 41.6704C27.7267 41.0808 26.1033 40.2392 24.907 39.1455C23.7108 38.0517 23.1127 36.6205 23.1127 34.8518C23.1127 33.3821 23.51 32.1005 24.3046 31.0067C25.1078 29.9045 26.1845 29.05 27.5345 28.4434C28.8931 27.8282 30.4097 27.5206 32.0845 27.5206C33.7763 27.5206 35.2802 27.8239 36.596 28.4306C37.9119 29.0287 38.9543 29.849 39.7233 30.8914C40.5009 31.9338 40.911 33.1173 40.9538 34.4417H37.8777Z" fill="#356DF0"/>
            <path d="M51.0645 0.5C55.6646 0.500224 59.5 3.81647 59.5 8.03027V73.9697C59.5 78.1835 55.6646 81.4998 51.0645 81.5H12.9355C8.33537 81.4998 4.5 78.1835 4.5 73.9697V8.03027C4.5 3.81647 8.33537 0.50022 12.9355 0.5H51.0645Z" stroke="black"/>
          </g>
          <defs>
            <filter id="filter0_d_2333_10560" x="0" y="0" width="64" height="90" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix"/>
              <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
              <feOffset dy="4"/>
              <feGaussianBlur stdDeviation="2"/>
              <feComposite in2="hardAlpha" operator="out"/>
              <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.26 0"/>
              <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2333_10560"/>
              <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2333_10560" result="shape"/>
            </filter>
          </defs>
        </svg>
        <h3 class="text-4xl font-medium text-black">
          Data Pinjaman
        </h3>
        <p class="text-[#627084] text-lg font-normal">
          Detail pengajuan kredit yang diajukan.
        </p>
      </div>

    </div>

  </div>
</section>

{{-- CTA SECTION --}}
<section class="min-h-[calc(100svh-106px)] py-20 md:py-24 overflow-hidden
         bg-[url('/assets/images/BackgroundApply.png')]
         bg-cover bg-center
         flex items-center justify-center fade-section">

  <div class="max-w-[1440px] mx-auto px-4 md:px-6 text-center">

    <h2 class="text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828] mb-8">
      Tertarik Dengan Layanan Kami?
    </h2>
    <a href="{{route('kredit.form')}}" class="inline-flex items-center gap-3 bg-gradient-to-br from-[#FF6900] to-[#F54900] hover:bg-[#F54900] text-white font-medium text-xl px-8 py-4 rounded-[10px] transition-all duration-300 hover:shadow-xl">
      Ajukan Kredit Sekarang
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
        <path d="M4.1665 10H15.8332" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M10 4.16675L15.8333 10.0001L10 15.8334" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    </a>
  </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Opsi untuk Intersection Observer
    const observerOptions = {
        root: null, // viewport
        threshold: 0.3, // Animasi berjalan ketika 10% elemen terlihat
        rootMargin: "0px"
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;

                // Hapus state awal (tersembunyi)
                el.classList.remove('opacity-0', 'translate-y-20');

                // Tambahkan state akhir (muncul)
                el.classList.add('opacity-100', 'translate-y-0');

                // Hentikan observasi setelah animasi selesai agar tidak berulang
                observer.unobserve(el);
            }
        });
    }, observerOptions);

    // Targetkan elemen dengan class 'fade-section' sesuai HTML Anda
    const fadeElements = document.querySelectorAll('.fade-section');

    fadeElements.forEach(el => {
        // Setup class transisi Tailwind (Initial State)
        el.classList.add(
            'transition-all',
            'duration-1000',
            'ease-out',
            'transform',
            'opacity-0',
            'translate-y-20' // Jarak geser ke bawah
        );

        // Mulai observe
        observer.observe(el);
    });
});
</script>
@endpush
