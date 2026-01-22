    @extends('layouts.app')

    @section('title', '$title')

    @section('content')

    {{-- HERO SECTION --}}
    <section class="w-full min-h-[calc(100svh-106px)] text-white bg-gradient-to-br from-[#155DFC] to-[#193CB8] relative overflow-hidden flex items-center">

    <div class="relative max-w-360 mx-auto px-4 md:px-6 ">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-1 md:gap-16">

        {{-- TEXT CONTENT --}}
        <div class="text-white space-y-4">
            <h1 class="fade-up opacity-0 translate-y-8 text-4xl md:text-5xl lg:text-5xl font-semibold leading-tight transition-all duration-600 ease-in-out">
            {{ $heroTitle }}
            </h1>

            <h2 class="fade-up delay-75 opacity-0 translate-y-8 transition-all duration-600 ease-in-out text-2xl md:text-[42px] font-semibold">
            <span class="text-[#FF6900]">e-Form</span> Bank Lampung
            </h2>

            <p class="text-lg md:text-[28px] text-blue-100 leading-relaxed fade-up delay-100 opacity-0 translate-y-8 transition-all duration-600 ease-in-out">
            {{ $subHeroTitle }}
            </p>

        </div>

        {{-- IMAGE WITH BADGES --}}
        <div class="relative flex justify-center md:justify-end fade-up delay-100 opacity-0 translate-y-8 transition-all duration-600 ease-in-out">
            <div class="relative w-full">
            <img
                    src="{{ asset('assets/images/Container.png') }}"
                    alt="Kredit Aneka Usaha Bank Lampung"
                    class="w-full h-auto object-cover"
                >
            </div>
        </div>

        </div>
    </div>
    </section>


    {{-- KEUNTUNGAN SECTION --}}
    <section class="fade-section py-16 md:py-20 min-h-[calc(100svh-106px)] flex items-center growth">
    <div class="max-w-[1440px] mx-auto px-4 md:px-6 text-center">
        <span class="h-9 inline-block px-4 py-2 rounded-full bg-[#DBEAFE] text-[#1C398E] text-sm font-normal tracking-wide">
        Keuntungan
        </span>

        <h2 class="mt-5 text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828] mb-9">
        Keuntungan Pakai Kredit Aneka Usaha
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-9 mx-auto">

        {{-- Benefit 1 --}}
        <img src="{{ asset('assets/images/AdminFree.png') }}" alt="Gratis Admin">

        {{-- Benefit 2 --}}
        <img src="{{ asset('assets/images/InterestRate.png') }}" alt="Suku Bunga">

        {{-- Benefit 3 --}}
        <img src="{{ asset('assets/images/Tenor.png') }}" alt="Tenor Bulan">
        </div>
    </div>
    </section>

    {{-- PRODUK & LAYANAN SECTION --}}
    <section class="fade-section py-20 md:py-24 min-h-[calc(100svh-106px)] growth">
    <div class="max-w-[1440px] mx-auto px-4 md:px-6 text-center">

        {{-- Section Header --}}
        <span class="h-9 inline-block px-4 py-2 rounded-full bg-[#DBEAFE] text-[#1C398E] text-sm font-normal tracking-wide">
        Layanan Kami
        </span>

        <h2 class="mt-6 text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
        Produk & Layanan Perbankan
        </h2>

        <p class="mt-4 text-[#627084] max-w-[759px] mx-auto text-2xl font-normal leading-relaxed">
        Kami menyediakan berbagai produk dan layanan perbankan<br class="hidden md:block">
        yang disesuaikan dengan kebutuhan Anda
        </p>

        {{-- Service Cards --}}
        <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 max-w-[1440px] gap-[45.5px]">

        {{-- Card 1: Pengaduan Online --}}
        <div class="bg-white rounded-lg border border-[#EEE] shadow-md p-6 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <svg class="mb-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M43.2 7.19999C43.1998 6.79105 43.0951 6.38895 42.8958 6.03184C42.6965 5.67473 42.4093 5.37446 42.0614 5.15952C41.7135 4.94458 41.3165 4.8221 40.908 4.8037C40.4995 4.7853 40.093 4.87159 39.7272 5.05439L21.0312 14.4H12C10.0904 14.4 8.25908 15.1586 6.90882 16.5088C5.55856 17.8591 4.79999 19.6904 4.79999 21.6C4.79999 23.5095 5.55856 25.3409 6.90882 26.6912C8.25908 28.0414 10.0904 28.8 12 28.8H12.672L16.9224 41.5584C17.0816 42.0365 17.3873 42.4523 17.7961 42.747C18.2049 43.0416 18.6961 43.2001 19.2 43.2H21.6C22.2365 43.2 22.847 42.9471 23.297 42.497C23.7471 42.047 24 41.4365 24 40.8V30.2832L39.7272 38.1456C40.093 38.3284 40.4995 38.4147 40.908 38.3963C41.3165 38.3779 41.7135 38.2554 42.0614 38.0405C42.4093 37.8255 42.6965 37.5252 42.8958 37.1681C43.0951 36.811 43.1998 36.4089 43.2 36V7.19999Z" fill="#FF383C"/>
            </svg>
            <h3 class="font-medium text-2xl text-gray-900 mb-3">
            Pengaduan Online
            </h3>
            <p class="text-[#627084] text-lg font-normal leading-relaxed mb-4 flex-grow">
            Sampaikan keluhan Anda dengan mudah dan cepat melalui layanan pengaduan online kami
            </p>
            <a href="{{ url('/pengaduan') }}"
            class="mb-[6px] inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all mt-auto">
            Lihat Selengkapnya
            </a>
        </div>

        {{-- Card 2: Kredit Aneka Usaha --}}
        <div class="bg-white rounded-lg border border-[#EEE] shadow-md p-6 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <svg class="mb-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.4 0C1.76348 0 1.15303 0.252856 0.702944 0.702944C0.252856 1.15303 0 1.76348 0 2.4C0 3.03652 0.252856 3.64697 0.702944 4.09706C1.15303 4.54714 1.76348 4.8 2.4 4.8V24C2.4 25.273 2.90571 26.4939 3.80589 27.3941C4.70606 28.2943 5.92696 28.8 7.2 28.8H13.4064L10.3032 31.9032C10.074 32.1246 9.89114 32.3894 9.76536 32.6822C9.63958 32.975 9.57337 33.29 9.5706 33.6086C9.56783 33.9273 9.62855 34.2433 9.74923 34.5383C9.8699 34.8332 10.0481 35.1012 10.2735 35.3265C10.4988 35.5519 10.7668 35.7301 11.0617 35.8508C11.3567 35.9715 11.6727 36.0322 11.9914 36.0294C12.31 36.0266 12.625 35.9604 12.9178 35.8346C13.2106 35.7089 13.4754 35.526 13.6968 35.2968L19.2 29.7936L24.7032 35.2968C25.1558 35.734 25.7621 35.9759 26.3914 35.9704C27.0206 35.965 27.6226 35.7125 28.0676 35.2676C28.5125 34.8226 28.7649 34.2206 28.7704 33.5914C28.7759 32.9621 28.534 32.3558 28.0968 31.9032L24.9936 28.8H31.2C32.473 28.8 33.6939 28.2943 34.5941 27.3941C35.4943 26.4939 36 25.273 36 24V4.8C36.6365 4.8 37.247 4.54714 37.6971 4.09706C38.1471 3.64697 38.4 3.03652 38.4 2.4C38.4 1.76348 38.1471 1.15303 37.6971 0.702944C37.247 0.252856 36.6365 0 36 0H2.4ZM30.4968 11.2968C30.934 10.8442 31.1759 10.2379 31.1704 9.60864C31.1649 8.97937 30.9125 8.37742 30.4676 7.93244C30.0226 7.48746 29.4206 7.23505 28.7914 7.22958C28.1621 7.22411 27.5558 7.46602 27.1032 7.9032L19.2 15.8064L16.0968 12.7032C15.6467 12.2533 15.0364 12.0005 14.4 12.0005C13.7636 12.0005 13.1533 12.2533 12.7032 12.7032L7.9032 17.5032C7.67398 17.7246 7.49114 17.9894 7.36536 18.2822C7.23958 18.575 7.17337 18.89 7.1706 19.2086C7.16783 19.5273 7.22855 19.8433 7.34923 20.1383C7.4699 20.4332 7.64811 20.7012 7.87345 20.9265C8.09879 21.1519 8.36676 21.3301 8.66171 21.4508C8.95666 21.5714 9.27269 21.6322 9.59136 21.6294C9.91003 21.6266 10.225 21.5604 10.5178 21.4346C10.8106 21.3089 11.0754 21.126 11.2968 20.8968L14.4 17.7936L17.5032 20.8968C17.9533 21.3467 18.5636 21.5995 19.2 21.5995C19.8364 21.5995 20.4467 21.3467 20.8968 20.8968L30.4968 11.2968Z" fill="#6155F5"/>
            </svg>
            <h3 class="font-medium text-2xl text-gray-900 mb-3">
            Kredit Aneka Usaha
            </h3>
            <p class="text-[#627084] text-lg font-normal leading-relaxed mb-4 flex-grow">
            Solusi pembiayaan usaha dengan bunga kompetitif mulai dari 3.5% per tahun
            </p>
            <a href="{{ url('/kredit-usaha') }}"
            class="mb-[6px] inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all">
            Lihat Selengkapnya
            </a>
        </div>

        {{-- Card 3: Tarik Tunai --}}
        <div class="bg-white rounded-lg border border-[#EEE] shadow-md p-6 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <svg class="mb-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                <path d="M9.60005 9.6001C8.32701 9.6001 7.10611 10.1058 6.20594 11.006C5.30576 11.9062 4.80005 13.1271 4.80005 14.4001V16.8001H43.2001V14.4001C43.2001 13.1271 42.6943 11.9062 41.7942 11.006C40.894 10.1058 39.6731 9.6001 38.4001 9.6001H9.60005Z" fill="#00C0E8"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M43.2001 21.6001H4.80005V33.6001C4.80005 34.8731 5.30576 36.094 6.20594 36.9942C7.10611 37.8944 8.32701 38.4001 9.60005 38.4001H38.4001C39.6731 38.4001 40.894 37.8944 41.7942 36.9942C42.6943 36.094 43.2001 34.8731 43.2001 33.6001V21.6001ZM9.60005 31.2001C9.60005 30.5636 9.85291 29.9531 10.303 29.503C10.7531 29.053 11.3635 28.8001 12 28.8001H14.4C15.0366 28.8001 15.647 29.053 16.0971 29.503C16.5472 29.9531 16.8 30.5636 16.8 31.2001C16.8 31.8366 16.5472 32.4471 16.0971 32.8972C15.647 33.3472 15.0366 33.6001 14.4 33.6001H12C11.3635 33.6001 10.7531 33.3472 10.303 32.8972C9.85291 32.4471 9.60005 31.8366 9.60005 31.2001ZM21.6 28.8001C20.9635 28.8001 20.3531 29.053 19.903 29.503C19.4529 29.9531 19.2 30.5636 19.2 31.2001C19.2 31.8366 19.4529 32.4471 19.903 32.8972C20.3531 33.3472 20.9635 33.6001 21.6 33.6001H24C24.6366 33.6001 25.247 33.3472 25.6971 32.8972C26.1472 32.4471 26.4 31.8366 26.4 31.2001C26.4 30.5636 26.1472 29.9531 25.6971 29.503C25.247 29.053 24.6366 28.8001 24 28.8001H21.6Z" fill="#00C0E8"/>
            </svg>
            <h3 class="font-medium text-2xl text-gray-900 mb-3">
            Tarik Tunai
            </h3>
            <p class="text-[#627084] text-lg font-normal leading-relaxed mb-4 flex-grow">
            Layanan penarikan tunai cepat dan aman melalui formulir online kami
            </p>
            <a href="{{ url('/tarik-tunai') }}"
            class="mb-[6px] inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all mt-auto">
            Lihat Selengkapnya
            </a>
        </div>
        {{-- Card 4: Setor Tunai --}}
        <div class="bg-white rounded-lg border border-[#EEE] shadow-md p-6 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <svg class="mb-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                <path d="M20.2392 17.8032C20.6112 17.556 21.0696 17.3328 21.6 17.1624V21.2376C21.1193 21.0869 20.6615 20.8713 20.2392 20.5968C19.368 20.016 19.2 19.4736 19.2 19.2C19.2 18.9264 19.368 18.384 20.2392 17.8032ZM26.4 30.8376V26.7624C26.928 26.9328 27.3888 27.156 27.7608 27.4032C28.6344 27.9864 28.8 28.5264 28.8 28.8C28.8 29.0736 28.632 29.616 27.7608 30.1968C27.3384 30.4713 26.8806 30.6869 26.4 30.8376Z" fill="#34C759"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M24 43.2001C29.0922 43.2001 33.9758 41.1772 37.5765 37.5765C41.1772 33.9758 43.2001 29.0922 43.2001 24C43.2001 18.9079 41.1772 14.0243 37.5765 10.4236C33.9758 6.8229 29.0922 4.80005 24 4.80005C18.9079 4.80005 14.0243 6.8229 10.4236 10.4236C6.8229 14.0243 4.80005 18.9079 4.80005 24C4.80005 29.0922 6.8229 33.9758 10.4236 37.5765C14.0243 41.1772 18.9079 43.2001 24 43.2001ZM26.4 12C26.4 11.3635 26.1472 10.7531 25.6971 10.303C25.247 9.85291 24.6366 9.60005 24 9.60005C23.3635 9.60005 22.7531 9.85291 22.303 10.303C21.8529 10.7531 21.6 11.3635 21.6 12V12.2208C20.1665 12.476 18.7987 13.0163 17.5776 13.8096C15.8448 14.9616 14.4 16.8216 14.4 19.2C14.4 21.576 15.8448 23.4361 17.5776 24.5905C18.7296 25.3584 20.1072 25.8984 21.6 26.1792V30.8377C20.6616 30.5329 19.968 30.0769 19.5768 29.628C19.3738 29.3789 19.1228 29.1731 18.8387 29.0228C18.5546 28.8725 18.2432 28.7808 17.923 28.7531C17.6028 28.7254 17.2803 28.7623 16.9747 28.8617C16.669 28.961 16.3864 29.1207 16.1436 29.3313C15.9009 29.5419 15.7029 29.7992 15.5614 30.0877C15.4199 30.3763 15.3378 30.6904 15.3201 31.0113C15.3023 31.3322 15.3491 31.6534 15.4578 31.9559C15.5665 32.2583 15.7348 32.5359 15.9528 32.772C17.3016 34.3296 19.344 35.3545 21.6 35.7792V36C21.6 36.6366 21.8529 37.247 22.303 37.6971C22.7531 38.1472 23.3635 38.4001 24 38.4001C24.6366 38.4001 25.247 38.1472 25.6971 37.6971C26.1472 37.247 26.4 36.6366 26.4 36V35.7792C27.8336 35.524 29.2014 34.9838 30.4224 34.1905C32.1552 33.0385 33.6 31.1784 33.6 28.8C33.6 26.424 32.1552 24.564 30.4224 23.4096C29.2014 22.6163 27.8336 22.076 26.4 21.8209V17.1624C27.3384 17.4672 28.0321 17.9233 28.4233 18.3721C28.6282 18.6152 28.8794 18.8152 29.1623 18.9604C29.4452 19.1057 29.7541 19.1932 30.0711 19.218C30.3881 19.2429 30.7069 19.2044 31.009 19.105C31.311 19.0055 31.5903 18.847 31.8305 18.6387C32.0708 18.4304 32.2673 18.1765 32.4086 17.8916C32.5498 17.6067 32.6331 17.2966 32.6535 16.9792C32.6738 16.6619 32.631 16.3437 32.5273 16.043C32.4236 15.7424 32.2613 15.4654 32.0497 15.228C30.6985 13.6704 28.6584 12.6456 26.4 12.2208V12Z" fill="#34C759"/>
            </svg>
            <h3 class="font-medium text-2xl text-gray-900 mb-3">
            Setor Tunai
            </h3>
            <p class="text-[#627084] text-lg font-normal leading-relaxed mb-4 flex-grow">
            Setoran tunai mudah dan praktis langsung dari aplikasi online kami
            </p>
            <a href="{{ url('/setor-tunai') }}"
            class="mb-[6px]inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all mt-auto">
            Lihat Selengkapnya
            </a>
        </div>

        </div>
    </div>
    </section>

    @endsection

    @push('scripts')
    <script>
    function isInViewport(el, offset = 0) {
    const rect = el.getBoundingClientRect();
    return (
        rect.top <= (window.innerHeight * 0.8) &&
        rect.bottom >= 0
    );
    }
    function animateFadeUp() {
    document.querySelectorAll('.fade-up').forEach(function(el) {
        if (isInViewport(el, 0)) {
        el.classList.add('opacity-100');
        el.classList.remove('opacity-0', 'translate-y-8');
        }
    });
    }
    document.querySelectorAll('.fade-up').forEach(function(el) {
    el.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-600', 'ease-in-out');
    });
    window.addEventListener('scroll', animateFadeUp);
    window.addEventListener('DOMContentLoaded', animateFadeUp);
    window.addEventListener('resize', animateFadeUp);

    <h2 class="mt-6 text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
      Produk & Layanan Perbankan
    </h2>

    <p class="mt-4 text-[#627084] max-w-[759px] mx-auto text-2xl font-normal leading-relaxed">
      Kami menyediakan berbagai produk dan layanan perbankan<br class="hidden md:block">
      yang disesuaikan dengan kebutuhan Anda
    </p>

    {{-- Service Cards --}}
    <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 max-w-[1440px] gap-[45.5px]">

      {{-- Card 1: Pengaduan Online --}}
      <div class="bg-white rounded-2xl border border-[#EEE] shadow-md p-6 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
        <svg class="mb-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M43.2 7.19999C43.1998 6.79105 43.0951 6.38895 42.8958 6.03184C42.6965 5.67473 42.4093 5.37446 42.0614 5.15952C41.7135 4.94458 41.3165 4.8221 40.908 4.8037C40.4995 4.7853 40.093 4.87159 39.7272 5.05439L21.0312 14.4H12C10.0904 14.4 8.25908 15.1586 6.90882 16.5088C5.55856 17.8591 4.79999 19.6904 4.79999 21.6C4.79999 23.5095 5.55856 25.3409 6.90882 26.6912C8.25908 28.0414 10.0904 28.8 12 28.8H12.672L16.9224 41.5584C17.0816 42.0365 17.3873 42.4523 17.7961 42.747C18.2049 43.0416 18.6961 43.2001 19.2 43.2H21.6C22.2365 43.2 22.847 42.9471 23.297 42.497C23.7471 42.047 24 41.4365 24 40.8V30.2832L39.7272 38.1456C40.093 38.3284 40.4995 38.4147 40.908 38.3963C41.3165 38.3779 41.7135 38.2554 42.0614 38.0405C42.4093 37.8255 42.6965 37.5252 42.8958 37.1681C43.0951 36.811 43.1998 36.4089 43.2 36V7.19999Z" fill="#FF383C"/>
        </svg>
        <h3 class="font-medium text-2xl text-gray-900 mb-3">
          Pengaduan Online
        </h3>
        <p class="text-[#627084] text-lg font-normal leading-relaxed mb-4 flex-grow">
          Sampaikan keluhan Anda dengan mudah dan cepat melalui layanan pengaduan online kami
        </p>
        <a href="{{ url('/pengaduan') }}"
           class="mb-[6px] inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all mt-auto">
          Lihat Selengkapnya
        </a>
      </div>

      {{-- Card 2: Kredit Aneka Usaha --}}
      <div class="bg-white rounded-2xl border border-[#EEE] shadow-md p-6 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
        <svg class="mb-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.4 0C1.76348 0 1.15303 0.252856 0.702944 0.702944C0.252856 1.15303 0 1.76348 0 2.4C0 3.03652 0.252856 3.64697 0.702944 4.09706C1.15303 4.54714 1.76348 4.8 2.4 4.8V24C2.4 25.273 2.90571 26.4939 3.80589 27.3941C4.70606 28.2943 5.92696 28.8 7.2 28.8H13.4064L10.3032 31.9032C10.074 32.1246 9.89114 32.3894 9.76536 32.6822C9.63958 32.975 9.57337 33.29 9.5706 33.6086C9.56783 33.9273 9.62855 34.2433 9.74923 34.5383C9.8699 34.8332 10.0481 35.1012 10.2735 35.3265C10.4988 35.5519 10.7668 35.7301 11.0617 35.8508C11.3567 35.9715 11.6727 36.0322 11.9914 36.0294C12.31 36.0266 12.625 35.9604 12.9178 35.8346C13.2106 35.7089 13.4754 35.526 13.6968 35.2968L19.2 29.7936L24.7032 35.2968C25.1558 35.734 25.7621 35.9759 26.3914 35.9704C27.0206 35.965 27.6226 35.7125 28.0676 35.2676C28.5125 34.8226 28.7649 34.2206 28.7704 33.5914C28.7759 32.9621 28.534 32.3558 28.0968 31.9032L24.9936 28.8H31.2C32.473 28.8 33.6939 28.2943 34.5941 27.3941C35.4943 26.4939 36 25.273 36 24V4.8C36.6365 4.8 37.247 4.54714 37.6971 4.09706C38.1471 3.64697 38.4 3.03652 38.4 2.4C38.4 1.76348 38.1471 1.15303 37.6971 0.702944C37.247 0.252856 36.6365 0 36 0H2.4ZM30.4968 11.2968C30.934 10.8442 31.1759 10.2379 31.1704 9.60864C31.1649 8.97937 30.9125 8.37742 30.4676 7.93244C30.0226 7.48746 29.4206 7.23505 28.7914 7.22958C28.1621 7.22411 27.5558 7.46602 27.1032 7.9032L19.2 15.8064L16.0968 12.7032C15.6467 12.2533 15.0364 12.0005 14.4 12.0005C13.7636 12.0005 13.1533 12.2533 12.7032 12.7032L7.9032 17.5032C7.67398 17.7246 7.49114 17.9894 7.36536 18.2822C7.23958 18.575 7.17337 18.89 7.1706 19.2086C7.16783 19.5273 7.22855 19.8433 7.34923 20.1383C7.4699 20.4332 7.64811 20.7012 7.87345 20.9265C8.09879 21.1519 8.36676 21.3301 8.66171 21.4508C8.95666 21.5714 9.27269 21.6322 9.59136 21.6294C9.91003 21.6266 10.225 21.5604 10.5178 21.4346C10.8106 21.3089 11.0754 21.126 11.2968 20.8968L14.4 17.7936L17.5032 20.8968C17.9533 21.3467 18.5636 21.5995 19.2 21.5995C19.8364 21.5995 20.4467 21.3467 20.8968 20.8968L30.4968 11.2968Z" fill="#6155F5"/>
        </svg>
        <h3 class="font-medium text-2xl text-gray-900 mb-3">
          Kredit Aneka Usaha
        </h3>
        <p class="text-[#627084] text-lg font-normal leading-relaxed mb-4 flex-grow">
          Solusi pembiayaan usaha dengan bunga kompetitif mulai dari 3.5% per tahun
        </p>
        <a href="{{ url('/kredit-usaha') }}"
           class="mb-[6px] inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all">
          Lihat Selengkapnya
        </a>
      </div>

    </div>
  </div>
</section>

@endsection
