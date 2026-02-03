@extends('layouts.app')

@section('title', 'Proses Peninjauan | e-Form Bank Lampung')

@section('content')

<section class="min-h-[calc(100vh-106px)] flex items-center justify-center bg-white mx-auto">
  <div class="max-w-7xl text-center">

    {{-- Gambar 404 --}}
    <div class="mt-[50px] mb-[33px]">
      <img src="{{ asset('assets/images/Review.png') }}" alt="Proses Peninjauan" class=" w-auto mx-auto h-[450px]">
    </div>

    {{-- Text Content --}}
    <div class="space-y-4">
      <h1 class="text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
        Pengajuan Kreditmu Sedang Ditinjau
      </h1>

      <p class="text-lg md:text-xl lg:text-2xl text-[#627084] font-normal">
        Proses membutuhkan 1x24 jam kerja, kami akan mengirimkan <br> hasil peninjauan melalui email.
      </p>
    </div>

    {{-- Button Kembali --}}
    <div class="mt-8 mb-32">
      <a href="{{ route('homepage') }}" class="inline-flex items-center gap-2 bg-gradient-to-br from-[#155DFC] to-[#193CB8] hover:bg-[#155DFC] text-white font-normal text-base px-3 py-3 rounded-[10px] transition-all duration-300 hover:shadow-lg">
        Kembali
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M7.5 15L12.5 10L7.5 5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>

  </div>
</section>

@endsection
