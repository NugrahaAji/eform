<footer class="bg-[#155DFC] text-white">
  <div class="max-w-7xl mx-auto px-4 md:px-6 min-h-[358px] py-12">
    
    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-[11px]">
      
      {{-- KOLOM KIRI - INFO PERUSAHAAN --}}
      <div class="md:max-w-md">
        <div class="flex items-center gap-3 mb-4">
          <img src="{{ asset('assets/images/logoEFormWhite.svg') }}" 
               alt="Bank Lampung" 
               class="h-28" />
        </div>
        
        <p class="text-sm font-normal leading-relaxed text-white">
          Jl. Wolter Monginsidi No.182, Teluk Betung, Kota Bandar Lampung, Lampung 35211, Indonesia
        </p>
        
        <p class="text-sm text-white font-normal mb-5">
          Call Center: <a href="tel:1500575" class="font-normal text-white underline">1500575</a>
        </p>
      </div>

      {{-- KOLOM KANAN - MENU NAVIGASI --}}
      <div class="grid grid-cols-3 gap-6 md:gap-10 text-base font-normal">
        
        {{-- Perusahaan --}}
        <div>
          <h4 class="text-lg font-semibold text-white mb-2">Perusahaan</h4>
          <ul class="space-y-2 text-[#f0f0f0]">
            <li>
              <a href="{{ url('/profil') }}">Profil</a>
            </li>
            <li>
              <a href="{{ url('/kontak') }}">Kontak</a>
            </li>
            <li>
              <a href="https://lampung.online" target="_blank">
                Lampung Online
              </a>
            </li>
          </ul>
        </div>

        {{-- e-Formulir --}}
        <div>
          <h4 class="text-lg font-semibold text-white mb-2">e-Formulir</h4>
          <ul class="space-y-2 text-[#f0f0f0]">
            <li>
              <a href="{{ url('/setor-tunai') }}">Setor Tunai</a>
            </li>
            <li>
              <a href="{{ url('/tarik-tunai') }}">Tarik Tunai</a>
            </li>
          </ul>
        </div>

        {{-- Layanan --}}
        <div>
          <h4 class="text-lg font-semibold text-white mb-2">Layanan</h4>
          <ul class="space-y-2 text-[#f0f0f0]">
            <li>
              <a href="{{ url('/kredit-usaha') }}">Kredit Usaha</a>
            </li>
            <li>
              <a href="{{ url('/pengaduan') }}">Pengaduan</a>
            </li>
            <li>
              <a href="{{ url('/cek-status') }}">Cek Status</a>
            </li>
          </ul>
        </div>

      </div>
    </div>

    {{-- SOCIAL MEDIA ICONS --}}
    <div class="mt-10 flex justify-center gap-6">
      <a href="https://twitter.com/banklampung" 
         target="_blank"
         class="hover:text-white transition"
         aria-label="Twitter">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24">
          <path d="M23.4 4.8c-.8.4-1.6.6-2.4.8.9-.6 1.5-1.4 1.8-2.4-.8.5-1.8.9-2.8 1.1C19 3.4 17.8 3 16.5 3c-2.5 0-4.4 2.3-3.9 4.7-3.5-.2-6.6-1.8-8.7-4.4-1.1 1.8-.6 4.1 1.2 5.2-.7 0-1.4-.2-2-.5 0 2 1.4 3.8 3.3 4.2-.6.2-1.2.2-1.8.1.5 1.7 2.1 2.9 4 2.9C6.7 18.3 4.9 19 3 19c6.3 3.9 14.1.5 14.1-7.8 0-.2 0-.4 0-.5 1-.7 1.7-1.5 2.3-2.4z"/>
        </svg>
      </a>

      <a href="https://youtube.com/banklampung" 
         target="_blank"
         class="hover:text-white transition"
         aria-label="YouTube">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24">
          <path d="M23.5 6.2s-.2-1.7-.9-2.4c-.9-.9-1.9-.9-2.4-1C16.8 2.5 12 2.5 12 2.5h0s-4.8 0-8.2.3c-.5.1-1.5.1-2.4 1-.7.7-.9 2.4-.9 2.4S0 8.1 0 10v1.9c0 1.9.5 3.8.5 3.8s.2 1.7.9 2.4c.9.9 2.1.9 2.6 1 1.9.2 8 .3 8 .3s4.8 0 8.2-.3c.5-.1 1.5-.1 2.4-1 .7-.7.9-2.4.9-2.4s.5-1.9.5-3.8V10c0-1.9-.5-3.8-.5-3.8zM9.6 13.6V7.9l6.1 2.9-6.1 2.8z"/>
        </svg>
      </a>

      <a href="https://instagram.com/banklampung" 
         target="_blank"
         class="hover:text-white transition"
         aria-label="Instagram">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
            <path d="M14 2.52109C17.7406 2.52109 18.1836 2.5375 19.6547 2.60312C21.0219 2.66328 21.7602 2.89297 22.2523 3.08438C22.9031 3.33594 23.3734 3.64219 23.8602 4.12891C24.3523 4.62109 24.6531 5.08594 24.9047 5.73672C25.0961 6.22891 25.3258 6.97266 25.3859 8.33437C25.4516 9.81094 25.468 10.2539 25.468 13.9891C25.468 17.7297 25.4516 18.1727 25.3859 19.6438C25.3258 21.0109 25.0961 21.7492 24.9047 22.2414C24.6531 22.8922 24.3469 23.3625 23.8602 23.8492C23.368 24.3414 22.9031 24.6422 22.2523 24.8938C21.7602 25.0852 21.0164 25.3148 19.6547 25.375C18.1781 25.4406 17.7352 25.457 14 25.457C10.2594 25.457 9.81641 25.4406 8.34531 25.375C6.97813 25.3148 6.23984 25.0852 5.74766 24.8938C5.09688 24.6422 4.62656 24.3359 4.13984 23.8492C3.64766 23.357 3.34687 22.8922 3.09531 22.2414C2.90391 21.7492 2.67422 21.0055 2.61406 19.6438C2.54844 18.1672 2.53203 17.7242 2.53203 13.9891C2.53203 10.2484 2.54844 9.80547 2.61406 8.33437C2.67422 6.96719 2.90391 6.22891 3.09531 5.73672C3.34687 5.08594 3.65312 4.61562 4.13984 4.12891C4.63203 3.63672 5.09688 3.33594 5.74766 3.08438C6.23984 2.89297 6.98359 2.66328 8.34531 2.60312C9.81641 2.5375 10.2594 2.52109 14 2.52109ZM14 0C10.1992 0 9.72344 0.0164062 8.23047 0.0820312C6.74297 0.147656 5.72031 0.388281 4.83438 0.732812C3.91016 1.09375 3.12813 1.56953 2.35156 2.35156C1.56953 3.12812 1.09375 3.91016 0.732812 4.82891C0.388281 5.72031 0.147656 6.7375 0.0820313 8.225C0.0164063 9.72344 0 10.1992 0 14C0 17.8008 0.0164063 18.2766 0.0820313 19.7695C0.147656 21.257 0.388281 22.2797 0.732812 23.1656C1.09375 24.0898 1.56953 24.8719 2.35156 25.6484C3.12813 26.425 3.91016 26.9062 4.82891 27.2617C5.72031 27.6062 6.7375 27.8469 8.225 27.9125C9.71797 27.9781 10.1937 27.9945 13.9945 27.9945C17.7953 27.9945 18.2711 27.9781 19.7641 27.9125C21.2516 27.8469 22.2742 27.6062 23.1602 27.2617C24.0789 26.9062 24.8609 26.425 25.6375 25.6484C26.4141 24.8719 26.8953 24.0898 27.2508 23.1711C27.5953 22.2797 27.8359 21.2625 27.9016 19.775C27.9672 18.282 27.9836 17.8063 27.9836 14.0055C27.9836 10.2047 27.9672 9.72891 27.9016 8.23594C27.8359 6.74844 27.5953 5.72578 27.2508 4.83984C26.9062 3.91016 26.4305 3.12812 25.6484 2.35156C24.8719 1.575 24.0898 1.09375 23.1711 0.738281C22.2797 0.39375 21.2625 0.153125 19.775 0.0875C18.2766 0.0164063 17.8008 0 14 0Z" fill="white"/>
            <path d="M14 6.80859C10.0297 6.80859 6.80859 10.0297 6.80859 14C6.80859 17.9703 10.0297 21.1914 14 21.1914C17.9703 21.1914 21.1914 17.9703 21.1914 14C21.1914 10.0297 17.9703 6.80859 14 6.80859ZM14 18.6648C11.4242 18.6648 9.33516 16.5758 9.33516 14C9.33516 11.4242 11.4242 9.33516 14 9.33516C16.5758 9.33516 18.6648 11.4242 18.6648 14C18.6648 16.5758 16.5758 18.6648 14 18.6648Z" fill="white"/>
            <path d="M23.1547 6.52418C23.1547 7.45387 22.4 8.20309 21.4758 8.20309C20.5461 8.20309 19.7969 7.4484 19.7969 6.52418C19.7969 5.5945 20.5516 4.84528 21.4758 4.84528C22.4 4.84528 23.1547 5.59996 23.1547 6.52418Z" fill="white"/>
        </svg>
      </a>

      <a href="https://github.com/banklampung" 
         target="_blank"
         class="hover:text-white transition"
         aria-label="GitHub">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24">
          <path d="M12 .5C5.7.5.5 5.7.5 12c0 5.1 3.3 9.4 7.9 10.9.6.1.8-.3.8-.6v-2c-3.2.7-3.9-1.5-3.9-1.5-.5-1.3-1.3-1.7-1.3-1.7-1.1-.7.1-.7.1-.7 1.2.1 1.8 1.3 1.8 1.3 1.1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.5-.3-5.2-1.3-5.2-5.7 0-1.3.5-2.3 1.2-3.2-.1-.3-.5-1.5.1-3.1 0 0 1-.3 3.3 1.2a11.3 11.3 0 016 0C17 5 18 5.3 18 5.3c.6 1.6.2 2.8.1 3.1.8.9 1.2 1.9 1.2 3.2 0 4.4-2.7 5.4-5.2 5.7.4.4.8 1.1.8 2.3v3.4c0 .3.2.7.8.6A11.5 11.5 0 0023.5 12C23.5 5.7 18.3.5 12 .5z"/>
        </svg>
      </a>
    </div>

    {{-- COPYRIGHT & DISCLAIMER --}}
    <div class="mt-10 flex flex-col items-center text-white">
  <p class="text-center text-sm leading-relaxed">
    PT Bank Lampung Berizin dan Diawasi oleh Otoritas Jasa Keuangan & Bank Indonesia serta merupakan peserta penjaminan LPS
  </p>
  <p class="text-center text-sm mt-2">
    © {{ date('Y') }} Bank Lampung.
  </p>
</div>

  </div>
</footer>