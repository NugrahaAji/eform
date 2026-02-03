@extends('layouts.app')

@section('title', ($isCompleted ? $title : 'Proses Peninjauan') . ' | e-Form Bank Lampung')

@section('content')

<section class="min-h-[calc(100vh-106px)] flex items-center justify-center bg-white mx-auto">
  <div class="max-w-7xl text-center">

    {{-- Gambar --}}
    <div class="mt-[50px] mb-[33px]">
      <img src="{{ $image }}" alt="{{ $title }}" class="w-auto px-4 mx-auto max-h-[360px] overflow-y-clip">
    </div>

    {{-- Text Content --}}
    <div class="space-y-4 px-4">
      <h1 class="text-3xl md:text-4xl lg:text-5xl font-medium text-[#101828]">
        {{ $title }}
      </h1>

      <p class="text-lg md:text-xl lg:text-2xl text-[#627084] font-normal md:w-3/4 mx-auto">
        {{ $subTitle }}
      </p>

      {{-- Resi Number --}}
      <div class="max-w-md mx-auto mt-2">
        <p class="text-[#627084] text-sm font-normal mb-3">Nomor Resi {{ $type === 'COMPLAINT' ? 'Pengaduan' : 'Kredit' }}</p>

        <div class="flex items-center gap-3 bg-white border border-[#EEE] rounded-lg px-4 py-2 mb-4">
          <input
            type="text"
            id="resiNumber"
            value="{{ $resi }}"
            readonly
            class="flex-1 bg-transparent text-black text-xl font-medium focus:outline-none cursor-text select-all"
          >
          <button
            onclick="copyResi()"
            id="copyButton"
            class="flex items-center gap-2 bg-[#F9FAFB] hover:bg-black/10 text-[#627084] px-4 py-2 rounded-lg transition-all duration-200 hover:scale-105"
          >
            <svg id="copyIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M4.16675 12.5003C3.39033 12.5003 3.00212 12.5003 2.69585 12.3732C2.28747 12.205 1.96159 11.8791 1.79341 11.4707C1.66675 11.1644 1.66675 10.7762 1.66675 10.0003V4.33366C1.66675 3.40024 1.66675 2.93353 1.84834 2.57701C2.00812 2.26304 2.26308 2.00807 2.57705 1.84829C2.93357 1.66699 3.40028 1.66699 4.33341 1.66699H10.0001C10.776 1.66699 11.1642 1.66699 11.4705 1.79366C11.8789 1.96184 12.2047 2.28772 12.3729 2.69609C12.5001 3.00236 12.5001 3.39057 12.5001 4.16699M10.1667 18.3337H15.6667C16.6002 18.3337 17.0669 18.3337 17.4234 18.1523C17.7374 17.9925 17.9924 17.7376 18.1521 17.4236C18.3334 17.0671 18.3334 16.6004 18.3334 15.667V10.167C18.3334 9.23358 18.3334 8.76687 18.1521 8.41035C17.9924 8.09638 17.7374 7.84142 17.4234 7.68164C17.0669 7.50033 16.6002 7.50033 15.6667 7.50033H10.1667C9.23333 7.50033 8.76662 7.50033 8.4101 7.68164C8.09613 7.84142 7.84117 8.09638 7.68139 8.41035C7.50008 8.76687 7.50008 9.23358 7.50008 10.167V15.667C7.50008 16.6004 7.50008 17.0671 7.68139 17.4236C7.84117 17.7376 8.09613 17.9925 8.4101 18.1523C8.76662 18.3337 9.23333 18.3337 10.1667 18.3337Z" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span id="copyText">Salin</span>
          </button>
        </div>
      </div>

      {{-- Completed: Responder & Response --}}
      @if($isCompleted)
        <div class="max-w-2xl mx-auto mt-4">
          <div class="rounded-[10px] border border-[#E2E8F0] bg-[#F8FAFC] px-[17px] py-[15px]">
            <p class="text-xs font-medium text-[#627084] uppercase tracking-wide mb-1">Ditanggapi oleh</p>
            <p class="text-sm font-semibold text-[#101828]">{{ $responder }}</p>
          </div>

          <div class="rounded-[10px] border border-[#E2E8F0] bg-[#F8FAFC] px-[17px] py-[15px] mt-3">
            <p class="text-xs font-medium text-[#627084] uppercase tracking-wide mb-1">Keterangan</p>
            <p class="text-sm text-[#364153] leading-relaxed text-left">{{ $response_text }}</p>
          </div>

          <p class="text-xs text-[#627084] mt-3 text-left">
            Tanggal respons: {{ $response_date->format('d F Y, H:i') }}
          </p>
        </div>
      @endif

      {{-- Info box --}}
      <div class="flex gap-3 rounded-[10px] border border-[#BEDBFF] bg-[#EFF6FF] px-[17px] py-[15px] max-w-2xl mx-auto mt-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="flex-shrink-0 mt-0.5">
          <g clip-path="url(#clip0_info)">
            <path d="M10.0001 18.3337C14.6025 18.3337 18.3334 14.6027 18.3334 10.0003C18.3334 5.39795 14.6025 1.66699 10.0001 1.66699C5.39771 1.66699 1.66675 5.39795 1.66675 10.0003C1.66675 14.6027 5.39771 18.3337 10.0001 18.3337Z" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 6.66699V10.0003" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 13.333H10.0083" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
          </g>
          <defs>
            <clipPath id="clip0_info">
              <rect width="20" height="20" fill="white"/>
            </clipPath>
          </defs>
        </svg>
        <p class="text-sm font-normal text-[#364153] leading-relaxed text-left">
          @if($isCompleted)
            Layanan Anda telah selesai. Hubungi kami kembali jika Anda membutuhkan bantuan lebih lanjut.
          @else
            Simpan nomor resi ini dengan baik. Anda dapat menggunakannya untuk melacak status layanan Anda.
          @endif
        </p>
      </div>
    </div>

    {{-- Button Kembali --}}
    <div class="mt-8 mb-32">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-gradient-to-br from-[#155DFC] to-[#193CB8] hover:opacity-90 text-white font-normal text-base px-4 py-3 rounded-[10px] transition-all duration-300 hover:shadow-lg">
        Kembali
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
          <path d="M7.5 15L12.5 10L7.5 5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>

  </div>
</section>

<script>
function copyResi() {
  const resiInput = document.getElementById('resiNumber');
  const copyButton = document.getElementById('copyButton');
  const copyText = document.getElementById('copyText');
  const copyIcon = document.getElementById('copyIcon');

  resiInput.select();
  resiInput.setSelectionRange(0, 99999);

  navigator.clipboard.writeText(resiInput.value).then(function() {
    copyText.textContent = 'Tersalin!';
    copyIcon.innerHTML = `<path d="M16.6668 5L7.50016 14.1667L3.3335 10" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>`;
    copyButton.classList.add('scale-95');

    setTimeout(function() {
      copyText.textContent = 'Salin';
      copyIcon.innerHTML = `<path d="M4.16675 12.5003C3.39033 12.5003 3.00212 12.5003 2.69585 12.3732C2.28747 12.205 1.96159 11.8791 1.79341 11.4707C1.66675 11.1644 1.66675 10.7762 1.66675 10.0003V4.33366C1.66675 3.40024 1.66675 2.93353 1.84834 2.57701C2.00812 2.26304 2.26308 2.00807 2.57705 1.84829C2.93357 1.66699 3.40028 1.66699 4.33341 1.66699H10.0001C10.776 1.66699 11.1642 1.66699 11.4705 1.79366C11.8789 1.96184 12.2047 2.28772 12.3729 2.69609C12.5001 3.00236 12.5001 3.39057 12.5001 4.16699M10.1667 18.3337H15.6667C16.6002 18.3337 17.0669 18.3337 17.4234 18.1523C17.7374 17.9925 17.9924 17.7376 18.1521 17.4236C18.3334 17.0671 18.3334 16.6004 18.3334 15.667V10.167C18.3334 9.23358 18.3334 8.76687 18.1521 8.41035C17.9924 8.09638 17.7374 7.84142 17.4234 7.68164C17.0669 7.50033 16.6002 7.50033 15.6667 7.50033H10.1667C9.23333 7.50033 8.76662 7.50033 8.4101 7.68164C8.09613 7.84142 7.84117 8.09638 7.68139 8.41035C7.50008 8.76687 7.50008 9.23358 7.50008 10.167V15.667C7.50008 16.6004 7.50008 17.0671 7.68139 17.4236C7.84117 17.7376 8.09613 17.9925 8.4101 18.1523C8.76662 18.3337 9.23333 18.3337 10.1667 18.3337Z" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>`;
      copyButton.classList.remove('scale-95');
    }, 2000);
  }).catch(function(err) {
    console.error('Failed to copy: ', err);
    alert('Gagal menyalin nomor resi');
  });
}
</script>

@endsection