    @extends('layouts.app')

    @section('title', '$title')

    @section('content')

    {{-- HERO SECTION --}}
    <section class="w-full min-h-[calc(100svh-106px)] py-16 md:py-0 text-white bg-gradient-to-br from-[#155DFC] to-[#193CB8] relative overflow-hidden flex items-center">

    <div class="relative max-w-360 mx-auto px-4 md:px-6 ">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-8 md:gap-16">

        {{-- TEXT CONTENT --}}
        <div class="text-white space-y-4">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold leading-tight">
            {{ $heroTitle }}
            </h1>

            <h2 class="text-2xl md:text-[42px] font-semibold">
            <span class="text-[#FF6900]">e-Form</span> Bank Lampung
            </h2>

            <p class="text-base sm:text-lg md:text-[28px] text-blue-100 leading-relaxed">
            {{ $subHeroTitle }}
            </p>

            <a href="#pelajari" class="inline-flex items-center border border-white/40 bg-white/10 shadow-md text-white font-medium text-xl px-8 py-4 rounded-[10px] transition-all duration-300 hover:bg-white/20">
            Pelajari lebih lanjut
            </a>

        </div>

        {{-- IMAGE WITH BADGES --}}
        <div class="relative flex justify-center md:justify-end">
            <div class="relative w-full">
            <img
                    src="{{ asset('assets/images/Container.png') }}"
                    alt="Kredit Aneka Usaha Bank Lampung"
                    class="w-full h-auto object-cover max-w-[52-px] md:max-w-none mx-auto md:mx-0"
                >
            </div>
        </div>

        </div>
    </div>
    </section>
    
    {{-- PRODUK & LAYANAN SECTION --}}
    <section id="pelajari" class="scroll-mt-30 fade-section py-20 md:py-24 min-h-[calc(100svh-106px)] growth">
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
        <div class="mt-16 grid grid-cols-1 md:grid-cols-2 max-w-[1440px] gap-6 md:gap-[45.5px]">

        {{-- Card 1: Pengaduan Online --}}
        <div class="bg-white rounded-2xl shadow-md p-5 sm:p-6 lg:p-8 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <svg xmlns="http://www.w3.org/2000/svg" width="95" height="91" viewBox="0 0 95 91" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M85.5 13.6491C85.4996 12.8739 85.2923 12.1115 84.898 11.4345C84.5036 10.7575 83.9352 10.1882 83.2466 9.78075C82.5581 9.37326 81.7723 9.14105 80.9637 9.10617C80.1552 9.07129 79.3507 9.23488 78.6267 9.58143L41.6242 27.2991H23.75C19.9707 27.2991 16.3461 28.7373 13.6737 31.2971C11.0013 33.857 9.5 37.3289 9.5 40.9491C9.5 44.5693 11.0013 48.0413 13.6737 50.6011C16.3461 53.161 19.9707 54.5991 23.75 54.5991H25.08L33.4923 78.7869C33.8074 79.6933 34.4124 80.4817 35.2215 81.0403C36.0306 81.5989 37.0027 81.8994 38 81.8991H42.75C44.0098 81.8991 45.218 81.4198 46.1088 80.5665C46.9996 79.7132 47.5 78.5559 47.5 77.3491V57.411L78.6267 72.3168C79.3507 72.6634 80.1552 72.827 80.9637 72.7921C81.7723 72.7572 82.5581 72.525 83.2466 72.1175C83.9352 71.71 84.5036 71.1408 84.898 70.4637C85.2923 69.7867 85.4996 69.0244 85.5 68.2491V13.6491Z" fill="#FF383C"/>
            </svg>
            <h3 class="mt-4 font-semibold text-2xl sm:text-3xl lg:text-4xl">
            Pengaduan Online
            </h3>

            <p class="mt-4 text-[#546E7A] text-xl font-normal leading-relaxed flex-grow">
            Sampaikan keluhan Anda dengan mudah, klik untuk informasi lengkapnya.
            </p>
            
            <ul class="mt-4 space-y-3">
                <li class="flex items-center gap-3 text-lg font-normal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12L11 14L15 10M21 12C21 13.1819 20.7672 14.3522 20.3149 15.4442C19.8626 16.5361 19.1997 17.5282 18.364 18.364C17.5282 19.1997 16.5361 19.8626 15.4442 20.3149C14.3522 20.7672 13.1819 21 12 21C10.8181 21 9.64778 20.7672 8.55585 20.3149C7.46392 19.8626 6.47177 19.1997 5.63604 18.364C4.80031 17.5282 4.13738 16.5361 3.68508 15.4442C3.23279 14.3522 3 13.1819 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12Z" stroke="#424242" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Respon cepat
                </li>
                <li class="flex items-center gap-3 text-lg font-normal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12L11 14L15 10M21 12C21 13.1819 20.7672 14.3522 20.3149 15.4442C19.8626 16.5361 19.1997 17.5282 18.364 18.364C17.5282 19.1997 16.5361 19.8626 15.4442 20.3149C14.3522 20.7672 13.1819 21 12 21C10.8181 21 9.64778 20.7672 8.55585 20.3149C7.46392 19.8626 6.47177 19.1997 5.63604 18.364C4.80031 17.5282 4.13738 16.5361 3.68508 15.4442C3.23279 14.3522 3 13.1819 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12Z" stroke="#424242" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Jawaban Terpercaya
                </li>
                <li class="flex items-center gap-3 text-lg font-normal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12L11 14L15 10M21 12C21 13.1819 20.7672 14.3522 20.3149 15.4442C19.8626 16.5361 19.1997 17.5282 18.364 18.364C17.5282 19.1997 16.5361 19.8626 15.4442 20.3149C14.3522 20.7672 13.1819 21 12 21C10.8181 21 9.64778 20.7672 8.55585 20.3149C7.46392 19.8626 6.47177 19.1997 5.63604 18.364C4.80031 17.5282 4.13738 16.5361 3.68508 15.4442C3.23279 14.3522 3 13.1819 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12Z" stroke="#424242" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Layanan Setiap Saat
                </li>
            </ul>

            <a href="{{ route ('pengaduan.form')}}" class="my-4 inline-flex items-center justify-center w-full sm:w-fit gap-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] hover:bg-[#155DFC] text-white font-medium text-base sm:text-xl px-8 py-4 rounded-[10px] transition-all duration-300 shadow-md hover:shadow-xl">
            Berikan Pengaduan Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M4.1665 10H15.8332" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 4.16675L15.8333 10.0001L10 15.8334" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            </a>
        </div>

        {{-- Card 2: Kredit Aneka Usaha --}}
        <div class="bg-white rounded-2xl shadow-md p-5 sm:p-6 lg:p-8 text-left hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <svg xmlns="http://www.w3.org/2000/svg" width="91" height="91" viewBox="0 0 91 91" fill="none">
                <path d="M49.2917 26.541H79.625M79.625 26.541V56.8743M79.625 26.541L49.2917 56.8743L34.125 41.7077L11.375 64.4577" stroke="url(#paint0_linear_2619_10319)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="paint0_linear_2619_10319" x1="45.5" y1="26.541" x2="45.5" y2="64.4577" gradientUnits="userSpaceOnUse">
                    <stop offset="0.196352" stop-color="#3F83F8"/>
                    <stop offset="1" stop-color="#1A56DB"/>
                    </linearGradient>
                </defs>
            </svg>
            <h3 class="mt-4 font-semibold text-2xl sm:text-3xl lg:text-4xl">
            Kredit Pegawai
            </h3>
            <p class="mt-4 text-[#546E7A] text-xl font-normal leading-relaxed flex-grow">
            Ajukan kredit pegawai, klik untuk informasi lengkapnya.
            </p>
            <ul class="mt-4 space-y-3">
                <li class="flex items-center gap-3 text-lg font-normal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12L11 14L15 10M21 12C21 13.1819 20.7672 14.3522 20.3149 15.4442C19.8626 16.5361 19.1997 17.5282 18.364 18.364C17.5282 19.1997 16.5361 19.8626 15.4442 20.3149C14.3522 20.7672 13.1819 21 12 21C10.8181 21 9.64778 20.7672 8.55585 20.3149C7.46392 19.8626 6.47177 19.1997 5.63604 18.364C4.80031 17.5282 4.13738 16.5361 3.68508 15.4442C3.23279 14.3522 3 13.1819 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12Z" stroke="#424242" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Proses cepat
                </li>
                <li class="flex items-center gap-3 text-lg font-normal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12L11 14L15 10M21 12C21 13.1819 20.7672 14.3522 20.3149 15.4442C19.8626 16.5361 19.1997 17.5282 18.364 18.364C17.5282 19.1997 16.5361 19.8626 15.4442 20.3149C14.3522 20.7672 13.1819 21 12 21C10.8181 21 9.64778 20.7672 8.55585 20.3149C7.46392 19.8626 6.47177 19.1997 5.63604 18.364C4.80031 17.5282 4.13738 16.5361 3.68508 15.4442C3.23279 14.3522 3 13.1819 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12Z" stroke="#424242" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Aman dan terpercaya
                </li>
                <li class="flex items-center gap-3 text-lg font-normal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12L11 14L15 10M21 12C21 13.1819 20.7672 14.3522 20.3149 15.4442C19.8626 16.5361 19.1997 17.5282 18.364 18.364C17.5282 19.1997 16.5361 19.8626 15.4442 20.3149C14.3522 20.7672 13.1819 21 12 21C10.8181 21 9.64778 20.7672 8.55585 20.3149C7.46392 19.8626 6.47177 19.1997 5.63604 18.364C4.80031 17.5282 4.13738 16.5361 3.68508 15.4442C3.23279 14.3522 3 13.1819 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12Z" stroke="#424242" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Suku bunga kompetitif
                </li>
            </ul>
            <a href="{{ route ('kredit')}}" class="my-4 inline-flex items-center justify-center w-full sm:w-fit gap-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] hover:bg-[#155DFC] text-white font-medium text-base sm:text-xl px-8 py-4 rounded-[10px] transition-all duration-300 shadow-md hover:shadow-xl">
            Ajukan Kredit Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M4.1665 10H15.8332" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 4.16675L15.8333 10.0001L10 15.8334" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            </a>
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-9 mx-auto item-center justify-items-center">

        {{-- Benefit 1 --}}
        <img src="{{ asset('assets/images/AdminFree.png') }}" alt="Gratis Admin">

        {{-- Benefit 2 --}}
        <img src="{{ asset('assets/images/InterestRate.png') }}" alt="Suku Bunga">

        {{-- Benefit 3 --}}
        <img src="{{ asset('assets/images/Tenor.png') }}" alt="Tenor Bulan">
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
