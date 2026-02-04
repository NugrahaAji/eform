<footer class="bg-[#155DFC] text-white">
  <div class="max-w-[1440px] mx-auto px-4 md:px-6 min-h-[358px] py-12">

    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-[11px]">

      {{-- KOLOM KIRI - INFO PERUSAHAAN --}}
      <div class="md:max-w-md">
        <div class="flex items-center gap-3 mb-4">
          <img src="{{ asset('assets/images/EFormWhite.svg') }}"
               alt="Bank Lampung"
               class="h-16 md:h-28" />
        </div>

        <p class="text-sm font-normal leading-relaxed text-white">
          Jl. Wolter Monginsidi No.182, Teluk Betung, Kota Bandar Lampung, Lampung 35211, Indonesia
        </p>

        <p class="text-sm text-white font-normal mb-5">
          Call Center: <a href="tel:1500575" class="font-normal text-white underline">1500575</a>
        </p>
      </div>

      {{-- KOLOM KANAN - MENU NAVIGASI --}}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-40 text-base font-normal mr-20">

        {{-- Perusahaan --}}
        <div class="w-full">
          <h4 class="text-lg font-semibold text-white mb-2">Perusahaan</h4>
          <ul class="space-y-2 text-[#f0f0f0]">
            <li>
              <a href="https://www.banklampung.co.id">Bank Lampung</a>
            </li>
          </ul>
        </div>

        {{-- Layanan --}}
        <div class="w-full">
          <h4 class="text-lg font-semibold text-white mb-2">Layanan</h4>
          <ul class="space-y-2 text-[#f0f0f0]">
            <li>
              <a href="{{ route('kredit') }}">Kredit</a>
            </li>
            <li>
              <a href="{{ route('pengaduan.form') }}">Pengaduan</a>
            </li>
            <li>
              <a href="{{ route('stage.checkStatus') }}">Cek Status</a>
            </li>
          </ul>
        </div>

      </div>
    </div>

    {{-- SOCIAL MEDIA ICONS --}}
    <div class="mt-6 flex justify-center gap-6">
      <a href="https://twitter.com/banklampung"
         target="_blank"
         class="hover:text-white transition"
         aria-label="Twitter">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
          <path d="M19.9181 0H15.1993V19.0724C15.1993 21.3449 13.3844 23.2116 11.1258 23.2116C8.86722 23.2116 7.0523 21.3449 7.0523 19.0724C7.0523 16.8406 8.82689 15.0145 11.0048 14.9333V10.1449C6.20533 10.2261 2.3335 14.1623 2.3335 19.0724C2.3335 24.0232 6.286 28 11.1662 28C16.0462 28 19.9987 23.9826 19.9987 19.0724V9.29273C21.7733 10.5913 23.9512 11.3623 26.2502 11.4029V6.61449C22.701 6.49276 19.9181 3.57101 19.9181 0Z" fill="white"/>
        </svg>
      </a>
      
      <a href="https://github.com/banklampung"
         target="_blank"
         class="hover:text-white transition"
         aria-label="GitHub">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
          <g clip-path="url(#clip0_2840_10742)">
            <path d="M28 14C28 6.26801 21.732 0 14 0C6.26801 0 0 6.26801 0 14C0 20.9877 5.11957 26.7796 11.8125 27.8299V18.0469H8.25781V14H11.8125V10.9156C11.8125 7.40688 13.9027 5.46875 17.1005 5.46875C18.6318 5.46875 20.2344 5.74219 20.2344 5.74219V9.1875H18.4691C16.73 9.1875 16.1875 10.2668 16.1875 11.375V14H20.0703L19.4496 18.0469H16.1875V27.8299C22.8804 26.7796 28 20.9877 28 14Z" fill="white"/>
          </g>
          <defs>
            <clipPath id="clip0_2840_10742">
              <rect width="28" height="28" fill="white"/>
            </clipPath>
          </defs>
        </svg>
      </a>
      
      <a href="https://instagram.com/banklampung"
         target="_blank"
         class="hover:text-white transition"
         aria-label="Instagram">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
          <g clip-path="url(#clip0_2836_3046)">
            <path d="M14 2.52109C17.7406 2.52109 18.1836 2.5375 19.6547 2.60312C21.0219 2.66328 21.7602 2.89297 22.2523 3.08438C22.9031 3.33594 23.3734 3.64219 23.8602 4.12891C24.3523 4.62109 24.6531 5.08594 24.9047 5.73672C25.0961 6.22891 25.3258 6.97266 25.3859 8.33437C25.4516 9.81094 25.468 10.2539 25.468 13.9891C25.468 17.7297 25.4516 18.1727 25.3859 19.6438C25.3258 21.0109 25.0961 21.7492 24.9047 22.2414C24.6531 22.8922 24.3469 23.3625 23.8602 23.8492C23.368 24.3414 22.9031 24.6422 22.2523 24.8938C21.7602 25.0852 21.0164 25.3148 19.6547 25.375C18.1781 25.4406 17.7352 25.457 14 25.457C10.2594 25.457 9.81641 25.4406 8.34531 25.375C6.97813 25.3148 6.23984 25.0852 5.74766 24.8938C5.09688 24.6422 4.62656 24.3359 4.13984 23.8492C3.64766 23.357 3.34687 22.8922 3.09531 22.2414C2.90391 21.7492 2.67422 21.0055 2.61406 19.6438C2.54844 18.1672 2.53203 17.7242 2.53203 13.9891C2.53203 10.2484 2.54844 9.80547 2.61406 8.33437C2.67422 6.96719 2.90391 6.22891 3.09531 5.73672C3.34687 5.08594 3.65313 4.61562 4.13984 4.12891C4.63203 3.63672 5.09688 3.33594 5.74766 3.08438C6.23984 2.89297 6.98359 2.66328 8.34531 2.60312C9.81641 2.5375 10.2594 2.52109 14 2.52109ZM14 0C10.1992 0 9.72344 0.0164062 8.23047 0.0820312C6.74297 0.147656 5.72031 0.388281 4.83437 0.732812C3.91016 1.09375 3.12813 1.56953 2.35156 2.35156C1.56953 3.12812 1.09375 3.91016 0.732812 4.82891C0.388281 5.72031 0.147656 6.7375 0.0820313 8.225C0.0164063 9.72344 0 10.1992 0 14C0 17.8008 0.0164063 18.2766 0.0820313 19.7695C0.147656 21.257 0.388281 22.2797 0.732812 23.1656C1.09375 24.0898 1.56953 24.8719 2.35156 25.6484C3.12813 26.425 3.91016 26.9062 4.82891 27.2617C5.72031 27.6062 6.7375 27.8469 8.225 27.9125C9.71797 27.9781 10.1937 27.9945 13.9945 27.9945C17.7953 27.9945 18.2711 27.9781 19.7641 27.9125C21.2516 27.8469 22.2742 27.6062 23.1602 27.2617C24.0789 26.9062 24.8609 26.425 25.6375 25.6484C26.4141 24.8719 26.8953 24.0898 27.2508 23.1711C27.5953 22.2797 27.8359 21.2625 27.9016 19.775C27.9672 18.282 27.9836 17.8062 27.9836 14.0055C27.9836 10.2047 27.9672 9.72891 27.9016 8.23594C27.8359 6.74844 27.5953 5.72578 27.2508 4.83984C26.9062 3.91016 26.4305 3.12812 25.6484 2.35156C24.8719 1.575 24.0898 1.09375 23.1711 0.738281C22.2797 0.39375 21.2625 0.153125 19.775 0.0875C18.2766 0.0164063 17.8008 0 14 0Z" fill="white"/>
            <path d="M14 6.80859C10.0297 6.80859 6.80859 10.0297 6.80859 14C6.80859 17.9703 10.0297 21.1914 14 21.1914C17.9703 21.1914 21.1914 17.9703 21.1914 14C21.1914 10.0297 17.9703 6.80859 14 6.80859ZM14 18.6648C11.4242 18.6648 9.33516 16.5758 9.33516 14C9.33516 11.4242 11.4242 9.33516 14 9.33516C16.5758 9.33516 18.6648 11.4242 18.6648 14C18.6648 16.5758 16.5758 18.6648 14 18.6648Z" fill="white"/>
            <path d="M23.1547 6.52412C23.1547 7.45381 22.4 8.20303 21.4758 8.20303C20.5461 8.20303 19.7969 7.44834 19.7969 6.52412C19.7969 5.59443 20.5516 4.84521 21.4758 4.84521C22.4 4.84521 23.1547 5.5999 23.1547 6.52412Z" fill="white"/>
          </g>
          <defs>
            <clipPath id="clip0_2836_3046">
              <rect width="28" height="28" fill="white"/>
            </clipPath>
          </defs>
        </svg>
      </a>

      <a href="https://youtube.com/banklampung"
         target="_blank"
         class="hover:text-white transition"
         aria-label="YouTube">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
          <g clip-path="url(#clip0_2836_3043)">
            <path d="M27.4424 7.21647C27.2841 6.62079 26.9721 6.07713 26.5377 5.63991C26.1032 5.20268 25.5616 4.88723 24.9669 4.72511C22.7778 4.13647 14.0278 4.13647 14.0278 4.13647C14.0278 4.13647 5.27783 4.13647 3.08874 4.72511C2.49408 4.88723 1.95243 5.20268 1.518 5.63991C1.08357 6.07713 0.771589 6.62079 0.613287 7.21647C0.0278321 9.41511 0.027832 14.0001 0.027832 14.0001C0.027832 14.0001 0.0278321 18.5851 0.613287 20.7837C0.771589 21.3794 1.08357 21.9231 1.518 22.3603C1.95243 22.7975 2.49408 23.113 3.08874 23.2751C5.27783 23.8637 14.0278 23.8637 14.0278 23.8637C14.0278 23.8637 22.7778 23.8637 24.9669 23.2751C25.5616 23.113 26.1032 22.7975 26.5377 22.3603C26.9721 21.9231 27.2841 21.3794 27.4424 20.7837C28.0278 18.5851 28.0278 14.0001 28.0278 14.0001C28.0278 14.0001 28.0278 9.41511 27.4424 7.21647Z" fill="white"/>
            <path d="M11.1641 18.1635V9.83667L18.4822 14.0001L11.1641 18.1635Z" fill="#155DFC"/>
          </g>
          <defs>
            <clipPath id="clip0_2836_3043">
              <rect width="28" height="28" fill="white"/>
            </clipPath>
          </defs>
        </svg>
      </a>
    </div>

    {{-- COPYRIGHT & DISCLAIMER --}}
    <div class="mt-6 flex flex-col items-center text-white">
  <p class="text-center text-sm leading-relaxed">
    PT Bank Lampung Berizin dan Diawasi oleh Otoritas Jasa Keuangan & Bank Indonesia serta merupakan peserta penjaminan LPS
  </p>
  <p class="text-center text-sm mt-2">
    © {{ date('Y') }} Bank Lampung.
  </p>
</div>

  </div>
</footer>
