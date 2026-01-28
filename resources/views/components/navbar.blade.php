<nav class="w-full bg-white/40 shadow-sm sticky top-0 z-50 backdrop-blur-lg">
  <div class="max-w-[1440px] mx-auto px-4 h-20 md:h-[106px] flex items-center justify-between">

    {{-- LOGO (KIRI) --}}
    <a href="{{ route('homepage') }}" class="flex items-center">
      <img src="{{ asset('assets/images/EForm.svg') }}" alt="Bank Lampung" class="h-12 md:h-[61px]" />
    </a>

    {{-- MENU DESKTOP (KANAN) --}}
    <ul class="hidden md:flex items-center gap-8 text-black font-normal md:text-lg lg:text-xl">
      {{-- MENU LAYANAN --}}
      <li class="relative group">
        <button class="flex items-center gap-1 py-2 hover:text-blue-600 transition">
          Kredit
          <span class="material-icons text-lg">keyboard_arrow_down</span>
        </button>
        <ul class="absolute left-0 top-full mt-1 w-[280px] bg-white shadow-xl rounded-lg border border-gray-100
                   opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2">
          <li>
            <a href="{{ route('kredit') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Kredit Aneka Usaha
            </a>
          </li>
          <li>
            <a href="{{ url('/check-status') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Cek Status
            </a>
          </li>
        </ul>
      </li>

      <li class="relative group">
        <button class="flex items-center gap-1 py-2 hover:text-blue-600 transition">
          Layanan
          <span class="material-icons text-lg">keyboard_arrow_down</span>
        </button>
        <ul class="absolute left-0 top-full mt-1 w-52 bg-white shadow-xl rounded-lg border border-gray-100
                   opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2">

          <li>
            <a href="{{ route('pengaduan.form') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Pengaduan
            </a>
          </li>
          <li>
            <a href="{{ url('/check-status') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-blue-600 transition">
              Cek Status
            </a>
          </li>
        </ul>
      </li>

      <li>
        <a href="https://www.banklampung.co.id" class="hover:text-blue-600 transition">Bank Lampung</a>
      </li>
    </ul>

    {{-- HAMBURGER (MOBILE) --}}
    <button id="menuBtn" class="md:hidden text-black focus:outline-none">
      <span class="material-icons text-3xl">menu</span>
    </button>
  </div>

  {{-- MOBILE MENU --}}
  <div id="mobileMenu" class="hidden md:hidden w-full bg-white/40 shadow-sm backdrop-blur-lg">
    <div class="px-4 space-y-1">

      {{-- e-Formulir Mobile --}}
      <div>
        <button onclick="toggleMobile('kredit')"
                class="text-sm flex justify-between items-center w-full py-3 font-normal text-black hover:text-blue-600">
          Kredit
          <span class="material-icons transition-transform" id="kredit-icon">keyboard_arrow_down</span>
        </button>
        <div id="kredit" class="hidden pl-4 space-y-1">
          <a href="{{ route('kredit') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Kredit Aneka Usaha
          </a>
          <a href="{{ url('/check-status') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Cek Status
          </a>
        </div>
      </div>
      <div>
        <button onclick="toggleMobile('layanan')"
                class="text-sm flex justify-between items-center w-full py-3 font-normal text-black hover:text-blue-600">
          Layanan
          <span class="material-icons transition-transform" id="layanan-icon">keyboard_arrow_down</span>
        </button>
        <div id="layanan" class="hidden pl-4 space-y-1">
          <a href="{{ route('pengaduan.form') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Pengaduan
          </a>
          <a href="{{ url('/check-status') }}" class="block py-2 text-sm text-black hover:text-blue-600">
            Cek Status
          </a>
        </div>
      </div>
      <a href="https://www.banklampung.co.id" class="text-sm block py-3 font-normal text-black hover:text-blue-600">
        Bank Lampung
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
