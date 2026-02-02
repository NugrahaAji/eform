@extends('layouts.app')

@section('content')
<section class="w-full bg-white py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">

        {{-- ILLUSTRATION --}}
        <img src="{{ $image }}" class="mx-auto h-56 mb-8" alt="status">

        {{-- TITLE --}}
        <h1 class="text-2xl md:text-3xl font-semibold text-gray-900 mb-2">
            {{ $title }}
        </h1>

        {{-- SUBTITLE --}}
        <p class="text-gray-500 text-sm md:text-base mb-8">
            {{ $subtitle }}
        </p>

        {{-- RESI --}}
        <div class="max-w-md mx-auto mb-10">
            <label class="block text-xs text-gray-500 mb-2">
                Nomor Resi Pengaduan
            </label>
            <div class="flex items-center gap-3 bg-white border border-[#EEE] backdrop-blur-sm rounded-lg px-4 py-2 mb-4">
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
                    class="flex items-center gap-2 text-[#155DFC] px-4 py-2 rounded-lg transition-all duration-200 hover:scale-105"
                >
                    <svg id="copyIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M8 5H6C5.46957 5 4.96086 5.21071 4.58579 5.58579C4.21071 5.96086 4 6.46957 4 7V19C4 19.5304 4.21071 20.0391 4.58579 20.4142C4.96086 20.7893 5.46957 21 6 21H16C16.5304 21 17.0391 20.7893 17.4142 20.4142C17.7893 20.0391 18 19.5304 18 19V18M8 5C8 5.53043 8.21071 6.03914 8.58579 6.41421C8.96086 6.78929 9.46957 7 10 7H12C12.5304 7 13.0391 6.78929 13.4142 6.41421C13.7893 6.03914 14 5.53043 14 5M8 5C8 4.46957 8.21071 3.96086 8.58579 3.58579C8.96086 3.21071 9.46957 3 10 3H12C12.5304 3 13.0391 3.21071 13.4142 3.58579C13.7893 3.96086 14 4.46957 14 5M14 5H16C16.5304 5 17.0391 5.21071 17.4142 5.58579C17.7893 5.96086 18 6.46957 18 7V10M20 14H10M10 14L13 11M10 14L13 17" stroke="#155DFC" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span id="copyText">Salin</span>
                </button>
            </div>
        </div>

        {{-- DETAIL CARD --}}
        <div class="border border-black/10 rounded-lg p-6 max-w-3xl mx-auto text-left">

            <h3 class="text-lg font-medium mb-6 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                    <path d="M9.37467 12.5H15.6247M9.37467 16.6667H15.6247M17.708 21.875H7.29134C6.73881 21.875 6.2089 21.6555 5.8182 21.2648C5.4275 20.8741 5.20801 20.3442 5.20801 19.7917V5.20833C5.20801 4.6558 5.4275 4.12589 5.8182 3.73519C6.2089 3.34449 6.73881 3.125 7.29134 3.125H13.1101C13.3863 3.12506 13.6512 3.23484 13.8465 3.43021L19.4861 9.06979C19.6815 9.2651 19.7913 9.53 19.7913 9.80625V19.7917C19.7913 20.3442 19.5718 20.8741 19.1811 21.2648C18.7904 21.6555 18.2605 21.875 17.708 21.875Z" stroke="url(#paint0_linear_2665_10929)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs>
                        <linearGradient id="paint0_linear_2665_10929" x1="5.20801" y1="3.125" x2="22.1253" y2="5.5426" gradientUnits="userSpaceOnUse">
                        <stop offset="0.495147" stop-color="#155DFC"/>
                        <stop offset="1" stop-color="#193CB8"/>
                        </linearGradient>
                    </defs>
                </svg>
                Informasi Pengaduan
            </h3>

            <div class="grid md:grid-cols-2 gap-6 text-sm mb-6">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M12.3573 8.19036C12.9825 7.56523 13.3337 6.71739 13.3337 5.83333C13.3337 4.94928 12.9825 4.10143 12.3573 3.47631C11.7322 2.85119 10.8844 2.5 10.0003 2.5C9.11627 2.5 8.26842 2.85119 7.6433 3.47631C7.01818 4.10143 6.66699 4.94928 6.66699 5.83333C6.66699 6.71739 7.01818 7.56523 7.6433 8.19036C8.26842 8.81548 9.11627 9.16667 10.0003 9.16667C10.8844 9.16667 11.7322 8.81548 12.3573 8.19036Z" stroke="#546E7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.87554 13.3752C6.9695 12.2812 8.45323 11.6667 10.0003 11.6667C11.5474 11.6667 13.0312 12.2812 14.1251 13.3752C15.2191 14.4692 15.8337 15.9529 15.8337 17.5H4.16699C4.16699 15.9529 4.78157 14.4692 5.87554 13.3752Z" stroke="#546E7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="text-base font-medium text-gray-600">Nama</p>
                    </div>
                    <p class="font-medium">{{ $submission->name ?? '-' }}</p>
                </div>

                <div class="flex item-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M6.66667 5.83333V2.5M13.3333 5.83333V2.5M5.83333 9.16667H14.1667M4.16667 17.5H15.8333C16.2754 17.5 16.6993 17.3244 17.0118 17.0118C17.3244 16.6993 17.5 16.2754 17.5 15.8333V5.83333C17.5 5.39131 17.3244 4.96738 17.0118 4.65482C16.6993 4.34226 16.2754 4.16667 15.8333 4.16667H4.16667C3.72464 4.16667 3.30072 4.34226 2.98816 4.65482C2.67559 4.96738 2.5 5.39131 2.5 5.83333V15.8333C2.5 16.2754 2.67559 16.6993 2.98816 17.0118C3.30072 17.3244 3.72464 17.5 4.16667 17.5Z" stroke="#757575" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <p class="text-gray-500">Tanggal & Waktu</p>
                    <p class="font-medium">
                        {{ \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Subjek</p>
                    <p class="font-medium">{{ $submission->subject ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium">{{ $submission->email ?? '-' }}</p>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-2">Status saat ini</p>

                {{-- BADGE --}}
                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                    {{ $status === 'completed'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $status === 'completed' ? 'Selesai' : 'Sedang Ditinjau' }}
                </span>

                {{-- PROGRESS BAR --}}
                <div class="w-full h-2 bg-gray-200 rounded-full mt-3 overflow-hidden">
                    <div class="h-full rounded-full
                        {{ $status === 'completed'
                            ? 'bg-green-500 w-full'
                            : 'bg-orange-500 w-2/3' }}">
                    </div>
                </div>
            </div>

            {{-- INFO BOX --}}
            <div class="mt-6 rounded-xl p-4 text-sm
                {{ $status === 'completed'
                    ? 'bg-green-50 text-green-700'
                    : 'bg-blue-50 text-blue-700' }}">    
                <svg class="w-5 h-5 mt-0.5" fill="currentColor"><!-- icon --></svg>

                <p class="text-sm">
                    @if($status === 'completed')
                        Pengaduan Anda telah selesai diproses. Terima kasih telah menggunakan layanan Bank Lampung.
                    @else
                        Simpan nomor resi ini dengan baik. Anda dapat menggunakannya untuk melacak status layanan Anda.
                    @endif
                </p>
            </div>

        </div>

        {{-- BUTTON --}}
        <div class="mt-10">
            <a href="{{ route('pengaduan.form') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl text-sm font-medium">
                Kembali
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

  // Copy to clipboard
  resiInput.select();
  resiInput.setSelectionRange(0, 99999); // For mobile devices

  navigator.clipboard.writeText(resiInput.value).then(function() {
    // Change button text and icon
    copyText.textContent = 'Tersalin!';
    copyIcon.innerHTML = `
      <path d="M16.6668 5L7.50016 14.1667L3.3335 10" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
    `;

    // Add success animation
    copyButton.classList.add('scale-95');

    // Reset after 2 seconds
    setTimeout(function() {
      copyText.textContent = 'Salin';
      copyIcon.innerHTML = `
        <path d="M4.16675 12.5003C3.39033 12.5003 3.00212 12.5003 2.69585 12.3732C2.28747 12.205 1.96159 11.8791 1.79341 11.4707C1.66675 11.1644 1.66675 10.7762 1.66675 10.0003V4.33366C1.66675 3.40024 1.66675 2.93353 1.84834 2.57701C2.00812 2.26304 2.26308 2.00807 2.57705 1.84829C2.93357 1.66699 3.40028 1.66699 4.33341 1.66699H10.0001C10.776 1.66699 11.1642 1.66699 11.4705 1.79366C11.8789 1.96184 12.2047 2.28772 12.3729 2.69609C12.5001 3.00236 12.5001 3.39057 12.5001 4.16699M10.1667 18.3337H15.6667C16.6002 18.3337 17.0669 18.3337 17.4234 18.1523C17.7374 17.9925 17.9924 17.7376 18.1521 17.4236C18.3334 17.0671 18.3334 16.6004 18.3334 15.667V10.167C18.3334 9.23358 18.3334 8.76687 18.1521 8.41035C17.9924 8.09638 17.7374 7.84142 17.4234 7.68164C17.0669 7.50033 16.6002 7.50033 15.6667 7.50033H10.1667C9.23333 7.50033 8.76662 7.50033 8.4101 7.68164C8.09613 7.84142 7.84117 8.09638 7.68139 8.41035C7.50008 8.76687 7.50008 9.23358 7.50008 10.167V15.667C7.50008 16.6004 7.50008 17.0671 7.68139 17.4236C7.84117 17.7376 8.09613 17.9925 8.4101 18.1523C8.76662 18.3337 9.23333 18.3337 10.1667 18.3337Z" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
      `;
      copyButton.classList.remove('scale-95');
    }, 2000);
  }).catch(function(err) {
    console.error('Failed to copy: ', err);
    alert('Gagal menyalin nomor resi');
  });
}
</script>
@endsection
