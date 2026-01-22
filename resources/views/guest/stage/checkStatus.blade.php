@extends('layouts.app')

@section('content')
<section class="min-h-[calc(100svh-106px)] py-16 bg-white">
  <div class="max-w-[1440px] mx-auto">

    <!-- HEADER -->
    <div class="text-center mb-[7px]">
      <h2 class="text-4xl md:text-5xl font-medium text-[#101828] leading-tight md:w-1/2 mx-auto">
        {{ $heading}}
      </h2>
      <p class="text-xl md:text-2xl font-normal text-[#627084] mb-8 md:w-1/2 mx-auto">
        {{ $subheading }}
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

    <!-- FORM CEK RESI -->
    <div class="max-w-2xl mx-auto px-4">
      <div class="bg-white border border-[#EEE] rounded-2xl p-10 shadow-md">

        <h3 class="flex items-center gap-3 text-2xl font-medium text-[#101828] mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
            <path d="M31.5 16.5V10.5C31.5 9.70435 31.1839 8.94129 30.6213 8.37868C30.0587 7.81607 29.2956 7.5 28.5 7.5H7.5C6.70435 7.5 5.94129 7.81607 5.37868 8.37868C4.81607 8.94129 4.5 9.70435 4.5 10.5V25.5C4.5 26.2956 4.81607 27.0587 5.37868 27.6213C5.94129 28.1839 6.70435 28.5 7.5 28.5H16.5" stroke="#155DFC" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M4.5 13.5H31.5M21 22.5L24 25.5L31.5 18" stroke="#155DFC" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Cek Nomor Resi
        </h3>

        <form action="{{route('stage.check')}}" method="POST" class="space-y-6">
          @csrf

          <!-- NOMOR RESI -->
          <div>
            <label class="block text-base font-normal mb-2">
              Nomor Resi <span class="text-[#E53935]">*</span>
            </label>
            <input type="text" name="resi"placeholder="Masukkan nomor resi (contoh: BL123456789)"
              class="w-full rounded-[10px] border border-[#D1D5DC] px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('resi') border-red-500 @enderror">
            @error('resi')
              <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
          </div>

          <!-- INFO BOX -->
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
              Nomor resi dapat ditemukan pada email konfirmasi yang Anda terima.
            </p>
          </div>

          <!-- ACTION BUTTON -->
          <div class="flex justify-end gap-4 pt-4">
            <a href="{{ url()->previous() }}"
              class="px-3 py-4 rounded-[10px] text-base text-[#000] font-normal hover:bg-gray-50 transition">
              Kembali
            </a>

            <button type="submit"
              class="pl-4 pr-3 py-4 rounded-[10px] text-base bg-gradient-to-br from-[#FF6900] to-[#F54900] text-white font-normal hover:bg-[#F54900] hover:shadow-md transition flex items-center gap-2">
              Cek Resi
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
