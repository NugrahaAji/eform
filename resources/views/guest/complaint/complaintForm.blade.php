@extends('layouts.app')

@section('content')
<section class="min-h-[calc(100svh-106px)] py-10 sm:py-16 bg-white">
  <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-0">

    <!-- HEADER -->
    <div class="text-center mb-[7px]">
      <h2 class="text-4xl md:text-5xl font-medium text-[#101828] leading-tight md:w-1/2 mx-auto">
        {{ $title }}
      </h2>
      <p class="text-xl md:text-2xl font-normal text-[#627084] mb-8 md:w-3/4 mx-auto">
        {{ $subTitle }}
      </p>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
    <div class="max-w-[1440px] mx-auto px-4 mb-6">
      <div class="flex gap-3 rounded-[10px] border border-[#BBF7D0] bg-[#DCFCE7] px-[17px] py-[15px]">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
          <path d="M10.0001 18.3337C14.6025 18.3337 18.3334 14.6027 18.3334 10.0003C18.3334 5.39795 14.6025 1.66699 10.0001 1.66699C5.39771 1.66699 1.66675 5.39795 1.66675 10.0003C1.66675 14.6027 5.39771 18.3337 10.0001 18.3337Z" stroke="#16A34A" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M7.5 10L9.16667 11.6667L12.5 8.33333" stroke="#16A34A" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <p class="text-sm font-normal text-[#166534] leading-relaxed">
          {{ session('success') }}
        </p>
      </div>
    </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))
    <div class="max-w-[1440px] mx-auto px-4 mb-6">
      <div class="flex gap-3 rounded-[10px] border border-[#FCA5A5] bg-[#FEE2E2] px-[17px] py-[15px]">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
          <path d="M10.0001 18.3337C14.6025 18.3337 18.3334 14.6027 18.3334 10.0003C18.3334 5.39795 14.6025 1.66699 10.0001 1.66699C5.39771 1.66699 1.66675 5.39795 1.66675 10.0003C1.66675 14.6027 5.39771 18.3337 10.0001 18.3337Z" stroke="#DC2626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M12.5 7.5L7.5 12.5M7.5 7.5L12.5 12.5" stroke="#DC2626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <p class="text-sm font-normal text-[#991B1B] leading-relaxed">
          {{ session('error') }}
        </p>
      </div>
    </div>
    @endif

    <!-- GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-[360px_1fr] gap-6 items-start px-4">

      <!-- ================= KIRI ================= -->
      <div class="lg:sticky lg:top-28 h-fit space-y-6">

        <!-- HUBUNGI KAMI -->
        <div class="bg-gradient-to-br from-[#155DFC] to-[#193CB8] rounded-2xl p-6 sm:p-8 text-white shadow-md">
          <h3 class="text-xl sm:text-2xl font-normal mb-6">Hubungi Kami</h3>

          <div class="space-y-4">
            <div class="bg-white/10 rounded-[10px] p-4 flex gap-3">
              <!-- icon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                <path d="M4.78105 4.78105C4.28095 5.28115 4 5.95942 4 6.66667V8C4 19.0453 12.9547 28 24 28H25.3333C26.0406 28 26.7189 27.719 27.219 27.219C27.719 26.7189 28 26.0406 28 25.3333V20.9613C28.0001 20.6814 27.912 20.4085 27.7483 20.1814C27.5846 19.9543 27.3536 19.7845 27.088 19.696L21.0973 17.6987C20.7929 17.5975 20.4621 17.6094 20.1658 17.7324C19.8695 17.8553 19.6274 18.081 19.484 18.368L17.9773 21.3773C14.7126 19.9022 12.0978 17.2874 10.6227 14.0227L13.632 12.516C13.919 12.3726 14.1447 12.1305 14.2676 11.8342C14.3906 11.5379 14.4025 11.2071 14.3013 10.9027L12.304 4.912C12.2156 4.64661 12.046 4.41574 11.8191 4.25207C11.5923 4.0884 11.3197 4.00021 11.04 4H6.66667C5.95942 4 5.28115 4.28095 4.78105 4.78105Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <div>
                <p class="text-sm font-normal text-[#DBEAFE]">Call Center 24/7</p>
                <p class="text-base sm:text-lg font-normal">1500-575</p>
              </div>
            </div>

            <div class="bg-white/10 rounded-[10px] p-4 flex gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                <path d="M4 10.667L14.52 17.6803C14.9582 17.9727 15.4732 18.1287 16 18.1287C16.5268 18.1287 17.0418 17.9727 17.48 17.6803L28 10.667M6.66667 25.3337H25.3333C26.0406 25.3337 26.7189 25.0527 27.219 24.5526C27.719 24.0525 28 23.3742 28 22.667V9.33366C28 8.62641 27.719 7.94814 27.219 7.44804C26.7189 6.94794 26.0406 6.66699 25.3333 6.66699H6.66667C5.95942 6.66699 5.28115 6.94794 4.78105 7.44804C4.28095 7.94814 4 8.62641 4 9.33366V22.667C4 23.3742 4.28095 24.0525 4.78105 24.5526C5.28115 25.0527 5.95942 25.3337 6.66667 25.3337Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <div>
                <p class="text-sm font-normal text-[#DBEAFE]">Email</p>
                <p class="text-base sm:text-lg font-normal break-all">komunikasi@banklampung.co.id</p>
              </div>
            </div>
          </div>
        </div>

        <!-- JAM LAYANAN -->
        <div class="bg-[#F9FAFB] border border-[#E5E7EB] rounded-2xl p-6 shadow-md">
          <h4 class="font-normal text-lg text-[#101828] mb-4">Jam Operasional</h4>
          <div class="space-y-3 text-sm font-normal text-[#101828]">
            <div class="flex justify-between">
              <span>Senin - Jumat</span>
              <span>08:00 - 15:00</span>
            </div>
            <div class="flex justify-between">
              <span>Call Center</span>
              <span class="text-[#00A63E]">24/7</span>
            </div>
          </div>
        </div>

      </div>

      <!-- ================= KANAN ================= -->
      <div class="bg-white border border-[#EEE] rounded-2xl p-6 sm:p-10 shadow-md">
        <h3 class="flex items-center gap-3 text-2xl font-medium text-[#101828] mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M32.4001 5.39963C32.3999 5.09292 32.3214 4.79135 32.172 4.52351C32.0225 4.25568 31.8071 4.03048 31.5462 3.86928C31.2853 3.70807 30.9875 3.61621 30.6811 3.60241C30.3747 3.58861 30.0699 3.65333 29.7955 3.79043L15.7735 10.7996H9.0001C7.56793 10.7996 6.19442 11.3686 5.18172 12.3812C4.16902 13.3939 3.6001 14.7675 3.6001 16.1996C3.6001 17.6318 4.16902 19.0053 5.18172 20.018C6.19442 21.0307 7.56793 21.5996 9.0001 21.5996H9.5041L12.6919 31.1684C12.8113 31.527 13.0406 31.8389 13.3472 32.0599C13.6538 32.2808 14.0222 32.3997 14.4001 32.3996H16.2001C16.6775 32.3996 17.1353 32.21 17.4729 31.8724C17.8105 31.5349 18.0001 31.077 18.0001 30.5996V22.712L29.7955 28.6088C30.0699 28.7459 30.3747 28.8106 30.6811 28.7968C30.9875 28.783 31.2853 28.6912 31.5462 28.53C31.8071 28.3688 32.0225 28.1436 32.172 27.8757C32.3214 27.6079 32.3999 27.3063 32.4001 26.9996V5.39963Z" fill="#FF383C"/>
            </svg>
          {{ $cardTitle }}
        </h3>

        <form action="{{ route('pengaduan.store') }}" method="POST" class="space-y-6">
          @csrf

          <!-- ROW 1 -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-base font-normal mb-2">
                Nama Lengkap <span class="text-[#E53935]">*</span>
              </label>
              <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                class="w-full rounded-[10px] border border-[#D1D5DC] px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
              @error('name')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-base font-normal mb-2">
                Email <span class="text-[#E53935]">*</span>
              </label>
              <input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com"
                class="w-full rounded-[10px] border border-[#D1D5DC] px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
              @error('email')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <!-- ROW 2 -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-base font-normal mb-2">
                No. Telepon <span class="text-[#E53935]">*</span>
              </label>
              <input type="number" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                class="w-full rounded-[10px] border border-[#D1D5DC] px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 appearance-none @enderror">
              @error('phone')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-base font-normal mb-2">
                No. Rekening (Opsional)
              </label>
              <input type="number" name="rekening" value="{{ old('rekening') }}" placeholder="Nomor rekening Anda"
                class="w-full rounded-[10px] border border-[#D1D5DC] px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
            </div>
          </div>

          <!-- SUBJEK PENGADUAN -->
<div x-data="{
  open: false,
  selected: '{{ old('subject') ?: 'Pilih Subjek Pengaduan' }}',
  value: '{{ old('subject') }}'
}" class="relative">

  <label class="mb-2 block text-base font-normal text-gray-900">
    Subjek Pengaduan <span class="text-red-600">*</span>
  </label>

  {{-- Hidden Input - INI YANG DIKIRIM KE SERVER --}}
  <input type="hidden"
         name="subject"
         x-model="value"
         required>

  {{-- Dropdown Button --}}
  <div @click="open = !open"
       @click.outside="open = false"
       class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600 @error('subject') border-red-500 @enderror">
    <span x-text="selected"
          :class="selected === 'Pilih Subjek Pengaduan' ? 'text-gray-400' : 'text-black'">
    </span>
    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none">
      <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/>
    </svg>
  </div>

  {{-- Dropdown Options --}}
  <div x-show="open"
       x-transition
       class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">

    <div @click="selected='Layanan ATM'; value='Layanan ATM'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Layanan ATM
    </div>

    <div @click="selected='Layanan Digital'; value='Layanan Digital'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Layanan Digital
    </div>

    <div @click="selected='Transaksi Keuangan'; value='Transaksi Keuangan'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Transaksi Keuangan
    </div>

    <div @click="selected='Layanan Teller'; value='Layanan Teller'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Layanan Teller
    </div>

    <div @click="selected='Rekening dan Kartu'; value='Rekening dan Kartu'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Rekening dan Kartu
    </div>

    <div @click="selected='Keamanan dan Penipuan'; value='Keamanan dan Penipuan'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Keamanan dan Penipuan
    </div>

    <div @click="selected='Lainnya'; value='Lainnya'; open=false"
         class="px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer">
      Lainnya
    </div>
  </div>

  {{-- Error Message --}}
  @error('subject')
    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
  @enderror
</div>

          <!-- DETAIL -->
          <div>
            <label class="block text-base font-normal mb-2">
              Detail Pengaduan <span class="text-[#E53935]">*</span>
            </label>
            <textarea name="detail"
              placeholder="Jelaskan secara detail permasalahan atau keluhan Anda. Semakin detail informasi yang Anda berikan, semakin cepat kami dapat membantu menyelesaikan masalah Anda."
              class="w-full rounded-[10px] border border-[#D1D5DC] px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 min-h-36.5 @error('detail') border-red-500 @enderror">{{ old('detail') }}</textarea>
            <p class="text-sm font-normal text-[#6A7282]">Minimal 50 karakter</p>
            @error('detail')
              <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
          </div>

          <!-- WARNING / INFO BOX -->
          <div class="flex gap-3 rounded-[10px] border border-[#BEDBFF] bg-[#EFF6FF] px-[17px] py-[15px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <g clip-path="url(#clip0_394_1725)">
                <path d="M10.0001 18.3337C14.6025 18.3337 18.3334 14.6027 18.3334 10.0003C18.3334 5.39795 14.6025 1.66699 10.0001 1.66699C5.39771 1.66699 1.66675 5.39795 1.66675 10.0003C1.66675 14.6027 5.39771 18.3337 10.0001 18.3337Z" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 6.66699V10.0003" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 13.333H10.0083" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
              <defs>
                <clipPath id="clip0_394_1725">
                  <rect width="20" height="20" fill="white"/>
                </clipPath>
              </defs>
            </svg>
            <p class="text-sm font-normal text-[#364153] leading-relaxed">
              Informasi yang Anda berikan akan kami rahasiakan dan hanya digunakan untuk menindaklanjuti pengaduan Anda.
            </p>
          </div>

          <!-- ACTION BUTTON -->
          <div class="flex justify-end gap-4 pt-4">
            <button type="reset"
              class="px-3 py-4 rounded-[10px] text-base text-[#000] font-normal hover:bg-gray-50 transition">
              Reset
            </button>

            <button type="submit"
              class="pl-4 pr-3 py-4 rounded-[10px] text-base bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white font-normal hover:bg-[#155DFC] transition flex items-center gap-2">
              Kirim
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M7.5 15L12.5 10L7.5 5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>

        </form>
      </div>

    </div>
  </div>
</section>

@endsection
