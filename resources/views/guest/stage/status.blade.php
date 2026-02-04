@extends('layouts.app')

@section('title', ($isCompleted ? $title : 'Proses Peninjauan') . ' | e-Form Bank Lampung')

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
            {{ $subTitle }}
        </p>

        {{-- RESI --}}
        <div class="max-w-md mx-auto mb-10">
            <label class="block text-xs text-gray-500 mb-2">
                Nomor Resi {{ $type === 'COMPLAINT' ? 'Pengaduan' : 'Kredit' }}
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
                Informasi {{ $type === 'COMPLAINT' ? 'Pengaduan' : 'Pengajuan Kredit' }}
            </h3>

            <div class="grid md:grid-cols-2 gap-6 text-sm mb-6">
                {{-- NAMA --}}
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

                {{-- EMAIL --}}
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M2.5 5.83333C2.5 5.39131 2.67559 4.96738 2.98816 4.65482C3.30072 4.34226 3.72464 4.16667 4.16667 4.16667H15.8333C16.2754 4.16667 16.6993 4.34226 17.0118 4.65482C17.3244 4.96738 17.5 5.39131 17.5 5.83333V14.1667C17.5 14.6087 17.3244 15.0326 17.0118 15.3452C16.6993 15.6577 16.2754 15.8333 15.8333 15.8333H4.16667C3.72464 15.8333 3.30072 15.6577 2.98816 15.3452C2.67559 15.0326 2.5 14.6087 2.5 14.1667V5.83333Z" stroke="#546E7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2.5 5.83333L10 11.25L17.5 5.83333" stroke="#546E7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="text-base font-medium text-gray-600">Email</p>
                    </div>
                    <p class="font-medium break-all">{{ $submission->email ?? '-' }}</p>
                </div>

                {{-- TANGGAL PENGAJUAN --}}
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M6.66667 5.83333V2.5M13.3333 5.83333V2.5M5.83333 9.16667H14.1667M4.16667 17.5H15.8333C16.2754 17.5 16.6993 17.3244 17.0118 17.0118C17.3244 16.6993 17.5 16.2754 17.5 15.8333V5.83333C17.5 5.39131 17.3244 4.96738 17.0118 4.65482C16.6993 4.34226 16.2754 4.16667 15.8333 4.16667H4.16667C3.72464 4.16667 3.30072 4.34226 2.98816 4.65482C2.67559 4.96738 2.5 5.39131 2.5 5.83333V15.8333C2.5 16.2754 2.67559 16.6993 2.98816 17.0118C3.30072 17.3244 3.72464 17.5 4.16667 17.5Z" stroke="#757575" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="text-base font-medium text-gray-600">Tanggal Pengajuan</p>
                    </div>
                    <p class="font-medium">
                        {{ \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>

                {{-- NOMOR TELEPON --}}
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M17.5 14.1667V16.6667C17.5008 16.8873 17.4567 17.1059 17.3703 17.3084C17.2838 17.511 17.1569 17.6932 16.9974 17.8434C16.8379 17.9936 16.6495 18.1084 16.4437 18.181C16.2379 18.2537 16.0192 18.2826 15.8017 18.2658C13.2529 17.988 10.8038 17.1117 8.64083 15.7084C6.61468 14.4289 4.88562 12.6998 3.60583 10.6742C2.19833 8.50417 1.32149 6.04583 1.04833 3.48917C1.03163 3.27231 1.06029 3.05429 1.13248 2.84898C1.20467 2.64367 1.31887 2.45554 1.46831 2.29599C1.61775 2.13645 1.79907 2.00914 2.00082 1.92207C2.20257 1.835 2.42052 1.79023 2.64083 1.79C5.14083 1.79 7.54083 2.79 9.34083 4.59C11.1408 6.39 12.1408 8.79 12.1408 11.29" stroke="#546E7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="text-base font-medium text-gray-600">No. Telepon</p>
                    </div>
                    <p class="font-medium">{{ $submission->phone ?? '-' }}</p>
                </div>

                {{-- SUBJEK / TUJUAN KREDIT --}}
                <div class="flex flex-col gap-1 md:col-span-2">
                    <p class="text-gray-500">
                        {{ $type === 'COMPLAINT' ? 'Subjek Pengaduan' : 'Tujuan Kredit' }}
                    </p>
                    <p class="font-medium">{{ $submission->subject ?? $submission->credit_type ?? '-' }}</p>
                </div>

                {{-- INFO TAMBAHAN UNTUK KREDIT --}}
                @if($type === 'CREDIT')
                    <div class="flex flex-col gap-1">
                        <p class="text-gray-500">Jumlah Pengajuan</p>
                        <p class="font-medium text-blue-600">Rp {{ number_format($submission->credit_amount ?? 0, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <p class="text-gray-500">Jangka Waktu</p>
                        <p class="font-medium">{{ $submission->credit_term ?? '-' }} Bulan</p>
                    </div>
                @endif
            </div>

            {{-- STATUS --}}
            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-2">Status saat ini</p>

                {{-- BADGE --}}
                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                    @if($status === 'success')
                        bg-green-100 text-green-700
                    @elseif($status === 'rejected')
                        bg-red-100 text-red-700
                    @elseif($status === 'completed')
                        bg-green-100 text-green-700
                    @else
                        bg-yellow-100 text-yellow-700
                    @endif">
                    @if($status === 'success')
                        Disetujui
                    @elseif($status === 'rejected')
                        Ditolak
                    @elseif($status === 'completed')
                        Selesai
                    @else
                        Sedang Ditinjau
                    @endif
                </span>

                {{-- PROGRESS BAR --}}
                <div class="w-full h-2 bg-gray-200 rounded-full mt-3 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500
                        @if($status === 'success')
                            bg-green-500 w-full
                        @elseif($status === 'rejected')
                            bg-red-500 w-full
                        @elseif($status === 'completed')
                            bg-green-500 w-full
                        @else
                            bg-orange-500 w-2/3
                        @endif">
                    </div>
                </div>
            </div>

            {{-- INFO BOX --}}
            <div class="mt-6 rounded-xl p-4 text-sm flex gap-3
                @if($status === 'success')
                    bg-green-50 text-green-700
                @elseif($status === 'rejected')
                    bg-red-50 text-red-700
                @elseif($status === 'completed')
                    bg-green-50 text-green-700
                @else
                    bg-blue-50 text-blue-700
                @endif">

                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($status === 'success')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @elseif($status === 'rejected')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @endif
                </svg>

                <div class="flex-1">
                    @if($status === 'success')
                        {{-- SUCCESS: Arahan ke kantor cabang --}}
                        <p class="font-medium mb-1">{{ $title }}</p>
                        <p class="text-sm opacity-90 mb-3">{{ $subTitle }}</p>
                        @if(isset($message))
                            <div class="mt-3 p-3 bg-white/50 rounded-lg border border-green-200">
                                <p class="text-sm font-medium flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    Langkah Selanjutnya:
                                </p>
                                <p class="text-sm mt-2">{{ $message }}</p>
                                @if(isset($office_code))
                                    <p class="text-xs mt-2 opacity-75">Kode Kantor: {{ $office_code }}</p>
                                @endif
                            </div>
                        @endif

                    @elseif($status === 'rejected')
                        {{-- REJECTED: Dengan alasan --}}
                        <p class="font-medium mb-1">{{ $title }}</p>
                        <p class="text-sm opacity-90">{{ $subTitle }}</p>
                        @if(isset($response_text))
                            <div class="mt-3 p-3 bg-white/50 rounded-lg border border-red-200">
                                <p class="text-xs text-red-600 mb-1">Alasan Penolakan:</p>
                                <p class="text-sm">{{ $response_text }}</p>
                                @if(isset($responder))
                                    <p class="text-xs text-red-600 mt-2">- {{ $responder }}</p>
                                @endif
                            </div>
                        @endif

                    @elseif($status === 'completed')
                        {{-- COMPLETED (untuk COMPLAINT) --}}
                        <p class="font-medium mb-1">{{ $title }}</p>
                        <p class="text-sm opacity-90">{{ $subTitle }}</p>
                        @if(isset($response_text))
                            <div class="mt-3 p-3 bg-white/50 rounded-lg border border-green-200">
                                <p class="text-xs text-green-600 mb-1">Tanggapan:</p>
                                <p class="text-sm">{{ $response_text }}</p>
                                @if(isset($responder))
                                    <p class="text-xs text-green-600 mt-2">- {{ $responder }}</p>
                                @endif
                            </div>
                        @endif

                    @else
                        {{-- PENDING --}}
                        <p class="text-sm">
                            Simpan nomor resi ini dengan baik. Anda dapat menggunakannya untuk melacak status {{ $type === 'COMPLAINT' ? 'pengaduan' : 'pengajuan kredit' }} Anda.
                        </p>
                        @if(isset($message))
                            <p class="text-sm mt-2 opacity-90">{{ $message }}</p>
                        @endif
                    @endif
                </div>
            </div>

        </div>

        {{-- BUTTON --}}
        <div class="mt-10 flex gap-3 justify-center flex-wrap">
            <a href="{{ route('stage.check') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl text-sm font-medium transition-colors">
                Cek Resi Lain
            </a>

            @if($type === 'COMPLAINT')
                @if(Route::has('pengaduan.form'))
                    <a href="{{ route('pengaduan.form') }}"
                       class="inline-flex items-center gap-2 border border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-xl text-sm font-medium transition-colors">
                        Buat Pengaduan Baru
                    </a>
                @endif
            @else
                @if(Route::has('kredit.form'))
                    <a href="{{ route('kredit.form') }}"
                       class="inline-flex items-center gap-2 border border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-xl text-sm font-medium transition-colors">
                        Ajukan Kredit Baru
                    </a>
                @endif
            @endif

            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-2 border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-3 rounded-xl text-sm font-medium transition-colors">
                Kembali ke Beranda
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
      copyIcon.innerHTML = `<path d="M8 5H6C5.46957 5 4.96086 5.21071 4.58579 5.58579C4.21071 5.96086 4 6.46957 4 7V19C4 19.5304 4.21071 20.0391 4.58579 20.4142C4.96086 20.7893 5.46957 21 6 21H16C16.5304 21 17.0391 20.7893 17.4142 20.4142C17.7893 20.0391 18 19.5304 18 19V18M8 5C8 5.53043 8.21071 6.03914 8.58579 6.41421C8.96086 6.78929 9.46957 7 10 7H12C12.5304 7 13.0391 6.78929 13.4142 6.41421C13.7893 6.03914 14 5.53043 14 5M8 5C8 4.46957 8.21071 3.96086 8.58579 3.58579C8.96086 3.21071 9.46957 3 10 3H12C12.5304 3 13.0391 3.21071 13.4142 3.58579C13.7893 3.96086 14 4.46957 14 5M14 5H16C16.5304 5 17.0391 5.21071 17.4142 5.58579C17.7893 5.96086 18 6.46957 18 7V10M20 14H10M10 14L13 11M10 14L13 17" stroke="#155DFC" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>`;
      copyButton.classList.remove('scale-95');
    }, 2000);
  }).catch(function(err) {
    console.error('Failed to copy: ', err);
    alert('Gagal menyalin nomor resi');
  });
}
</script>

@endsection
