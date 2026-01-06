<nav class="w-full bg-white/40 shadow-sm sticky top-0 z-50 backdrop-blur-lg">
  <div class="max-w-7xl mx-auto px-4 md:px-6 h-[106px] flex items-center justify-between">

    {{-- LOGO (KIRI) --}}
    <a href="{{ url('/') }}" class="flex items-center gap-3">
      <img src="{{ asset('assets/images/logoEForm.svg') }}" alt="Bank Lampung" class="h-[61px]" />
    </a>

    {{-- MENU DESKTOP (KANAN) --}}
    <ul class="hidden md:flex items-center gap-8 text-black font-normal text-[20px]">

      {{-- MENU e-FORMULIR --}}
      <li class="relative group">
        <button class="flex items-center gap-1 py-2 hover:text-blue-600 transition">
          Menu e-Formulir
          <span class="material-icons text-lg">keyboard_arrow_down</span>
        </button>
        <ul class="absolute left-0 top-full mt-1 w-52 bg-white shadow-xl rounded-lg border border-gray-100
                   opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2">
          <li>
            <a href="{{ url('/setor-tunai') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Setor Tunai
            </a>
          </li>
          <li>
            <a href="{{ url('/tarik-tunai') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Tarik Tunai
            </a>
          </li>
        </ul>
      </li>

      {{-- MENU LAYANAN --}}
      <li class="relative group">
        <button class="flex items-center gap-1 py-2 hover:text-blue-600 transition">
          Menu Layanan
          <span class="material-icons text-lg">keyboard_arrow_down</span>
        </button>
        <ul class="absolute left-0 top-full mt-1 w-52 bg-white shadow-xl rounded-lg border border-gray-100
                   opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2">
          <li>
            <a href="{{ url('/kredit-usaha') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Kredit Aneka Usaha
            </a>
          </li>
          <li>
            <a href="{{ url('/pengaduan') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Pengaduan
            </a>
          </li>
          <li>
            <a href="{{ url('/cek-status') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Cek Status
            </a>
          </li>
        </ul>
      </li>

      <li>
        <a href="{{ url('/kikuk') }}" class="hover:text-blue-600 transition">Kikuk</a>
      </li>
      <li>
        <a href="{{ url('/hasbah') }}" class="hover:text-blue-600 transition">Hasbah</a>
      </li>
    </ul>

    {{-- HAMBURGER (MOBILE) --}}
    <button id="menuBtn" class="md:hidden text-black focus:outline-none">
      <span class="material-icons text-3xl">menu</span>
    </button>
  </div>

  {{-- MOBILE MENU --}}
  <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-100">
    <div class="px-4 py-4 space-y-1">
      
      {{-- e-Formulir Mobile --}}
      <div>
        <button onclick="toggleMobile('m-eform')" 
                class="flex justify-between items-center w-full py-3 font-normal text-black hover:text-blue-600">
          Menu e-Formulir
          <span class="material-icons transition-transform" id="m-eform-icon">keyboard_arrow_down</span>
        </button>
        <div id="m-eform" class="hidden pl-4 space-y-1">
          <a href="{{ url('/setor-tunai') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Setor Tunai
          </a>
          <a href="{{ url('/tarik-tunai') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Tarik Tunai
          </a>
        </div>
      </div>

      {{-- Layanan Mobile --}}
      <div>
        <button onclick="toggleMobile('m-layanan')" 
                class="flex justify-between items-center w-full py-3 font-normal text-black hover:text-blue-600">
          Menu Layanan
          <span class="material-icons transition-transform" id="m-layanan-icon">keyboard_arrow_down</span>
        </button>
        <div id="m-layanan" class="hidden pl-4 space-y-1">
          <a href="{{ url('/kredit-usaha') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Kredit Aneka Usaha
          </a>
          <a href="{{ url('/pengaduan') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Pengaduan
          </a>
          <a href="{{ url('/cek-status') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Cek Status
          </a>
        </div>
      </div>

      <a href="{{ url('/kikuk') }}" class="block py-3 font-normal text-black hover:text-blue-600">
        Kikuk
      </a>
      <a href="{{ url('/hasbah') }}" class="block py-3 font-normal text-black hover:text-blue-600">
        Hasbah
      </a>
    </div>
  </div>
</nav>

<script>
  // Toggle Mobile Menu
  const menuBtn = document.getElementById('menuBtn');
  const mobileMenu = document.getElementById('mobileMenu');

  menuBtn?.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });

  // Toggle Mobile Submenu with icon rotation
  function toggleMobile(id) {
    const element = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    
    element.classList.toggle('hidden');
    
    if (icon) {
      if (element.classList.contains('hidden')) {
        icon.style.transform = 'rotate(0deg)';
      } else {
        icon.style.transform = 'rotate(180deg)';
      }
    }
  }

  // Close mobile menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!menuBtn?.contains(e.target) && !mobileMenu?.contains(e.target)) {
      mobileMenu?.classList.add('hidden');
    }
  });
</script>