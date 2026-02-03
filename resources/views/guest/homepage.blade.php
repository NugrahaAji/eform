    @extends('layouts.app')

    @section('title', '$title')

    @section('content')

    {{-- HERO SECTION --}}
    <section class="w-full min-h-[calc(100svh-106px)] text-white bg-gradient-to-br from-[#155DFC] to-[#193CB8] relative overflow-hidden flex items-center">

    <div class="relative max-w-360 mx-auto px-4 md:px-6 ">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-1 md:gap-16">

        {{-- TEXT CONTENT --}}
        <div class="text-white space-y-4">
            <h1 class="text-4xl md:text-5xl lg:text-5xl font-semibold leading-tight">
            {{ $heroTitle }}
            </h1>

            <h2 class="text-2xl md:text-[42px] font-semibold">
            <span class="text-[#FF6900]">e-Form</span> Bank Lampung
            </h2>

            <p class="text-lg md:text-[28px] text-blue-100 leading-relaxed">
            {{ $subHeroTitle }}
            </p>

        </div>

        {{-- IMAGE WITH BADGES --}}
        <div class="relative flex justify-center md:justify-end">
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
        <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 max-w-[1440px] gap-[45.5px]">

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
            <a href="{{ route ('pengaduan.form')}}"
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
            <a href="{{ route ('kredit')}}"
            class="mb-[6px] inline-flex items-center gap-2 text-[#08F] text-sm font-semibold uppercase hover:gap-3 transition-all">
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

    function isInViewport(el, threshold = 0.3) {
    const rect = el.getBoundingClientRect();
    const vh = window.innerHeight || document.documentElement.clientHeight;
    return rect.top <= vh * threshold && rect.bottom >= 0;
    }
    function animateGrowth() {
    document.querySelectorAll('.growth').forEach(function(el) {
        if (isInViewport(el, 0.8)) {
        el.classList.add('opacity-100', 'scale-100', 'translate-y-0');
        el.classList.remove('opacity-0', 'scale-95', 'translate-y-8');
        }
    });
    }
    document.querySelectorAll('.growth').forEach(function(el) {
    el.classList.add('opacity-0', 'scale-95', 'translate-y-8', 'transition-all', 'duration-1000', 'ease-in-out');
    el.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
    });
    window.addEventListener('scroll', animateGrowth);
    window.addEventListener('DOMContentLoaded', animateGrowth);
    window.addEventListener('resize', animateGrowth);
    </script>
    @endpush
