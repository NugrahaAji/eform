<!-- resources/views/components/sidebar.blade.php -->
<div>
    <!-- Mobile Toggle Button -->
    <div class="lg:hidden flex items-center justify-start gap-2 p-4 bg-white shadow-md">
        <button id="mobile-sidebar-toggle" class="text-gray-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.dashboard') }}
                  @elseif(Auth::user()->role === 'HELPDESK') {{ route('helpdesk.dashboard') }}
                  @elseif(Auth::user()->role === 'FO') {{ route('fo.dashboard') }}
                  @else {{ route('homepage') }} @endif"
           class="flex items-center">
            <img src="{{ asset('assets/images/EForm.svg') }}" alt="Bank Lampung" class="h-12" />
        </a>
    </div>

    <!-- Overlay untuk klik di luar sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <div id="sidebar"
         class="fixed top-2 left-2 z-50 h-[calc(100%_-_16px)] w-78 bg-white shadow-md p-4 overflow-y-auto rounded-2xl
                transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out no-scrollbar">

        <!-- Logo Desktop -->
        <div class="hidden lg:flex items-center pl-4 mt-4 mb-6">
            <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.dashboard') }}
                      @elseif(Auth::user()->role === 'HELPDESK') {{ route('helpdesk.dashboard') }}
                      @elseif(Auth::user()->role === 'FO') {{ route('fo.dashboard') }}
                      @else {{ route('homepage') }} @endif">
                <img src="{{ asset('assets/images/EForm.svg') }}" alt="Bank Lampung" class="h-12">
            </a>
        </div>

        <!-- Header -->
        <div class="p-4 mb-4 lg:hidden">
            <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.dashboard') }}
                      @elseif(Auth::user()->role === 'HELPDESK') {{ route('helpdesk.dashboard') }}
                      @elseif(Auth::user()->role === 'FO') {{ route('fo.dashboard') }}
                      @else {{ route('homepage') }} @endif"
               class="flex items-center">
                <img src="{{ asset('assets/images/EForm.svg') }}" alt="Bank Lampung" class="h-12" />
            </a>
        </div>

        <div class="justify-between flex flex-col h-full">

            <!-- Navigation -->
            <nav class="flex min-w-[240px] flex-col gap-1 p-2 font-poppins text-base font-normal text-gray-700">

                <!-- Dashboard Section -->
                @php
                    $dashboardRoutes = [
                        'admin.dashboard',
                        'helpdesk.dashboard',
                        'fo.dashboard'
                    ];
                    $isDashboardActive = request()->routeIs($dashboardRoutes);
                @endphp

                <div class="relative block w-full">
                    <div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none
                        {{ $isDashboardActive ? 'bg-gradient-to-br from-[#155DFC] to-[#193CB8]' : 'hover:bg-blue-50' }}">
                        <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.dashboard') }}
                                  @elseif(Auth::user()->role === 'HELPDESK') {{ route('helpdesk.dashboard') }}
                                  @elseif(Auth::user()->role === 'FO') {{ route('fo.dashboard') }}
                                  @else {{ route('homepage') }} @endif"
                           class="flex items-center justify-between w-full p-3 font-poppins text-base font-semibold leading-snug text-left transition-colors select-none
                            {{ $isDashboardActive ? 'text-white' : 'text-[#90A4AE]' }}">
                            <div class="grid mr-4 place-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                    <path fill-rule="evenodd" d="M2.25 2.25a.75.75 0 000 1.5H3v10.5a3 3 0 003 3h1.21l-1.172 3.513a.75.75 0 001.424.474l.329-.987h8.418l.33.987a.75.75 0 001.422-.474l-1.17-3.513H18a3 3 0 003-3V3.75h.75a.75.75 0 000-1.5H2.25zm6.04 16.5l.5-1.5h6.42l.5 1.5H8.29zm7.46-12a.75.75 0 00-1.5 0v6a.75.75 0 001.5 0v-6zm-3 2.25a.75.75 0 00-1.5 0v3.75a.75.75 0 001.5 0V9zm-3 2.25a.75.75 0 00-1.5 0v1.5a.75.75 0 001.5 0v-1.5z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <p class="block mr-auto font-poppins text-base font-normal leading-relaxed">
                                Beranda
                            </p>
                        </a>
                    </div>
                </div>

                {{-- HELPDESK & SUPER ADMIN ONLY: Pengaduan Section --}}
                @if(in_array(Auth::user()->role, ['HELPDESK', 'SUPER_ADMIN']))
                @php
                    $complaintRoutes = [
                        'admin.complaint',
                        'admin.complaint.history',
                        'admin.complaint.detail',
                        'helpdesk.complaint',
                        'helpdesk.history',
                        'helpdesk.detail'
                    ];
                    $isComplaintActive = request()->routeIs($complaintRoutes);
                @endphp

                <div class="relative block w-full">
                    <div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none
                        {{ $isComplaintActive ? 'bg-gradient-to-br from-[#155DFC] to-[#193CB8]' : 'hover:bg-blue-50' }}">
                        <button type="button" onclick="toggleSubmenu('complaint')"
                            class="flex items-center justify-between w-full p-3 font-poppins text-base font-semibold leading-snug text-left transition-colors select-none
                            {{ $isComplaintActive ? 'text-white' : 'text-[#90A4AE]' }}">
                            <div class="grid mr-4 place-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M18 2.99995C17.9999 2.82956 17.9563 2.66202 17.8733 2.51323C17.7902 2.36443 17.6706 2.23932 17.5256 2.14976C17.3806 2.0602 17.2152 2.00917 17.045 2.0015C16.8748 1.99383 16.7054 2.02979 16.553 2.10595L8.763 5.99995H5C4.20435 5.99995 3.44129 6.31603 2.87868 6.87863C2.31607 7.44124 2 8.20431 2 8.99995C2 9.7956 2.31607 10.5587 2.87868 11.1213C3.44129 11.6839 4.20435 12 5 12H5.28L7.051 17.316C7.11735 17.5152 7.24472 17.6884 7.41505 17.8112C7.58538 17.934 7.79004 18 8 18H9C9.26522 18 9.51957 17.8946 9.70711 17.7071C9.89464 17.5195 10 17.2652 10 17V12.618L16.553 15.894C16.7054 15.9701 16.8748 16.0061 17.045 15.9984C17.2152 15.9907 17.3806 15.9397 17.5256 15.8501C17.6706 15.7606 17.7902 15.6355 17.8733 15.4867C17.9563 15.3379 17.9999 15.1703 18 15V2.99995Z" fill="currentColor"/>
                                </svg>
                            </div>
                            <p class="block mr-auto font-poppins text-base font-normal leading-relaxed">
                                Pengaduan
                            </p>
                            <span class="ml-4">
                                <svg id="complaint-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
                                     class="w-4 h-4 mx-auto transition-transform {{ $isComplaintActive ? 'rotate-180' : '' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <div id="complaint-submenu" class="overflow-hidden transition-all duration-300 {{ $isComplaintActive ? 'max-h-96' : 'max-h-0' }}">
                        <div class="block w-full py-1 font-poppins text-sm font-light leading-normal text-gray-700">
                            <nav class="flex min-w-[240px] flex-col gap-1 p-0 font-poppins text-base font-normal text-gray-700">
                                @php
                                    $complaintMainActive = request()->routeIs(['admin.complaint', 'helpdesk.complaint', 'admin.complaint.detail', 'helpdesk.detail']);
                                    $complaintHistoryActive = request()->routeIs(['admin.complaint.history', 'helpdesk.history']);
                                @endphp

                                <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.complaint') }} @else {{ route('helpdesk.complaint') }} @endif"
                                   class="flex items-center w-full p-3 leading-tight transition-all rounded-lg outline-none text-start
                                   {{ $complaintMainActive ? 'bg-blue-50 text-blue-600 font-medium' : 'hover:bg-blue-50 hover:bg-opacity-80 hover:text-black' }}">
                                    <span class="ml-9">Pengaduan</span>
                                </a>
                                <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.complaint.history') }} @else {{ route('helpdesk.history') }} @endif"
                                   class="flex items-center w-full p-3 leading-tight transition-all rounded-lg outline-none text-start
                                   {{ $complaintHistoryActive ? 'bg-blue-50 text-blue-600 font-medium' : 'hover:bg-blue-50 hover:bg-opacity-80 hover:text-black' }}">
                                    <span class="ml-9">Histori</span>
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
                @endif

                {{-- FO & SUPER ADMIN ONLY: Kredit Aneka Usaha Section --}}
                @if(in_array(Auth::user()->role, ['FO', 'SUPER_ADMIN']))
                @php
                    $creditRoutes = [
                        'admin.application',
                        'admin.application.history',
                        'admin.application.detail',
                        'fo.application',
                        'fo.history',
                        'fo.detail'
                    ];
                    $isCreditActive = request()->routeIs($creditRoutes);
                @endphp

                <div class="relative block w-full">
                    <div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none
                        {{ $isCreditActive ? 'bg-gradient-to-br from-[#155DFC] to-[#193CB8]' : 'hover:bg-blue-50 hover:bg-opacity-80' }}">
                        <button type="button" onclick="toggleSubmenu('business-credit')"
                            class="flex items-center justify-between w-full p-3 font-poppins text-base font-semibold leading-snug text-left transition-colors select-none
                            {{ $isCreditActive ? 'text-white' : 'text-[#90A4AE]' }}">
                            <div class="grid mr-4 place-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H16C16.5304 4 17.0391 4.21071 17.4142 4.58579C17.7893 4.96086 18 5.46957 18 6V8C17.4696 8 16.9609 8.21071 16.5858 8.58579C16.2107 8.96086 16 9.46957 16 10C16 10.5304 16.2107 11.0391 16.5858 11.4142C16.9609 11.7893 17.4696 12 18 12V14C18 14.5304 17.7893 15.0391 17.4142 15.4142C17.0391 15.7893 16.5304 16 16 16H4C3.46957 16 2.96086 15.7893 2.58579 15.4142C2.21071 15.0391 2 14.5304 2 14V12C2.53043 12 3.03914 11.7893 3.41421 11.4142C3.78929 11.0391 4 10.5304 4 10C4 9.46957 3.78929 8.96086 3.41421 8.58579C3.03914 8.21071 2.53043 8 2 8V6Z" fill="currentColor"/>
                                </svg>
                            </div>
                            <p class="block mr-auto font-poppins text-base font-normal leading-relaxed">
                                Kredit Aneka Usaha
                            </p>
                            <span class="ml-4">
                                <svg id="business-credit-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
                                     class="w-4 h-4 mx-auto transition-transform {{ $isCreditActive ? 'rotate-180' : '' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <div id="business-credit-submenu" class="overflow-hidden transition-all duration-300 {{ $isCreditActive ? 'max-h-96' : 'max-h-0' }}">
                        <div class="block w-full py-1 font-poppins text-sm font-light leading-normal text-gray-700">
                            <nav class="flex min-w-[240px] flex-col gap-1 p-0 font-poppins text-base font-normal text-gray-700">
                                @php
                                    $creditMainActive = request()->routeIs(['admin.application', 'fo.application', 'admin.application.detail', 'fo.detail']);
                                    $creditHistoryActive = request()->routeIs(['admin.application.history', 'fo.history']);
                                @endphp

                                <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.application') }} @else {{ route('fo.application') }} @endif"
                                   class="flex items-center w-full p-3 leading-tight transition-all rounded-lg outline-none text-start
                                   {{ $creditMainActive ? 'bg-blue-50 text-blue-600 font-medium' : 'hover:bg-blue-50 hover:bg-opacity-80 hover:text-black' }}">
                                    <span class="ml-9">Pengajuan</span>
                                </a>
                                <a href="@if(Auth::user()->role === 'SUPER_ADMIN') {{ route('admin.application.history') }} @else {{ route('fo.history') }} @endif"
                                   class="flex items-center w-full p-3 leading-tight transition-all rounded-lg outline-none text-start
                                   {{ $creditHistoryActive ? 'bg-blue-50 text-blue-600 font-medium' : 'hover:bg-blue-50 hover:bg-opacity-80 hover:text-black' }}">
                                    <span class="ml-9">Histori</span>
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
                @endif

                <hr class="border-t border-[#eee]">

                {{-- SUPER ADMIN ONLY: Account Management Section --}}
                @if(Auth::user()->role === 'SUPER_ADMIN')
                @php
                    $accountRoutes = [
                        'admin.account',
                        'admin.account.add',
                        'admin.account.detail',
                        'admin.account.edit'
                    ];
                    $isAccountActive = request()->routeIs($accountRoutes);
                @endphp

                <div class="relative block w-full">
                    <div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none
                        {{ $isAccountActive ? 'bg-gradient-to-br from-[#155DFC] to-[#193CB8]' : 'hover:bg-blue-50 hover:bg-opacity-80' }}">
                        <a href="{{ route('admin.account') }}"
                           class="flex items-center justify-between w-full p-3 font-poppins text-base font-semibold leading-snug text-left transition-colors select-none
                           {{ $isAccountActive ? 'text-white' : 'text-[#90A4AE]' }}">
                            <div class="grid mr-4 place-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 9C10.7956 9 11.5587 8.68393 12.1213 8.12132C12.6839 7.55871 13 6.79565 13 6C13 5.20435 12.6839 4.44129 12.1213 3.87868C11.5587 3.31607 10.7956 3 10 3C9.20435 3 8.44129 3.31607 7.87868 3.87868C7.31607 4.44129 7 5.20435 7 6C7 6.79565 7.31607 7.55871 7.87868 8.12132C8.44129 8.68393 9.20435 9 10 9ZM3 18C3 17.0807 3.18106 16.1705 3.53284 15.3212C3.88463 14.4719 4.40024 13.7003 5.05025 13.0503C5.70026 12.4002 6.47194 11.8846 7.32122 11.5328C8.1705 11.1811 9.08075 11 10 11C10.9193 11 11.8295 11.1811 12.6788 11.5328C13.5281 11.8846 14.2997 12.4002 14.9497 13.0503C15.5998 13.7003 16.1154 14.4719 16.4672 15.3212C16.8189 16.1705 17 17.0807 17 18H3Z" fill="currentColor"/>
                                </svg>
                            </div>
                            <p class="block mr-auto font-poppins text-base font-normal leading-relaxed">
                                Manajemen Akun
                            </p>
                        </a>
                    </div>
                </div>

                {{-- SUPER ADMIN ONLY: Office Management Section --}}
                @php
                    $officeRoutes = [
                        'admin.office',
                        'admin.office.manage'
                    ];
                    $isOfficeActive = request()->routeIs($officeRoutes);
                @endphp

                <div class="relative block w-full">
                    <div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none
                        {{ $isOfficeActive ? 'bg-gradient-to-br from-[#155DFC] to-[#193CB8]' : 'hover:bg-blue-50 hover:bg-opacity-80' }}">
                        <a href="{{ route('admin.office') }}"
                           class="flex items-center justify-between w-full p-3 font-poppins text-base font-semibold leading-snug text-left transition-colors select-none
                           {{ $isOfficeActive ? 'text-white' : 'text-[#90A4AE]' }}">
                            <div class="grid mr-4 place-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4 4C4 3.46957 4.21071 2.96086 4.58579 2.58579C4.96086 2.21071 5.46957 2 6 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V16C16.2652 16 16.5196 16.1054 16.7071 16.2929C16.8946 16.4804 17 16.7348 17 17C17 17.2652 16.8946 17.5196 16.7071 17.7071C16.5196 17.8946 16.2652 18 16 18H13C12.7348 18 12.4804 17.8946 12.2929 17.7071C12.1054 17.5196 12 17.2652 12 17V15C12 14.7348 11.8946 14.4804 11.7071 14.2929C11.5196 14.1054 11.2652 14 11 14H9C8.73478 14 8.48043 14.1054 8.29289 14.2929C8.10536 14.4804 8 14.7348 8 15V17C8 17.2652 7.89464 17.5196 7.70711 17.7071C7.51957 17.8946 7.26522 18 7 18H4C3.73478 18 3.48043 17.8946 3.29289 17.7071C3.10536 17.5196 3 17.2652 3 17C3 16.7348 3.10536 16.4804 3.29289 16.2929C3.48043 16.1054 3.73478 16 4 16V4ZM7 5H9V7H7V5ZM9 9H7V11H9V9ZM11 5H13V7H11V5ZM13 9H11V11H13V9Z" fill="currentColor"/>
                                </svg>
                            </div>
                            <p class="block mr-auto font-poppins text-base font-normal leading-relaxed">
                                Manajemen Cabang
                            </p>
                        </a>
                    </div>
                </div>
                @endif

                <hr class="border-t border-[#EEE]">

                <!-- Log Out -->
                <div class="p-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bottom-0 flex items-center w-full p-3 leading-tight transition-all rounded-lg outline-none text-start hover:bg-blue-50 hover:bg-opacity-80 hover:text-black">
                            <div class="grid mr-4 place-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M17 16L21 12M21 12L17 8M21 12H7M13 16V17C13 17.7956 12.6839 18.5587 12.1213 19.1213C11.5587 19.6839 10.7956 20 10 20H6C5.20435 20 4.44129 19.6839 3.87868 19.1213C3.31607 18.5587 3 17.7956 3 17V7C3 6.20435 3.31607 5.44129 3.87868 4.87868C4.44129 4.31607 5.20435 4 6 4H10C10.7956 4 11.5587 4.31607 12.1213 4.87868C12.6839 5.44129 13 6.20435 13 7V8" stroke="#90A4AE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            Keluar
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </div>
</div>

<script>
    function toggleSubmenu(section) {
        const submenu = document.getElementById(section + '-submenu');
        const icon = document.getElementById(section + '-icon');

        if (submenu.classList.contains('max-h-0')) {
            submenu.classList.remove('max-h-0');
            submenu.classList.add('max-h-96');
            if (icon) icon.style.transform = 'rotate(180deg)';
        } else {
            submenu.classList.add('max-h-0');
            submenu.classList.remove('max-h-96');
            if (icon) icon.style.transform = 'rotate(0deg)';
        }
    }

    // Mobile sidebar toggle
    const mobileToggle = document.getElementById('mobile-sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (mobileToggle && sidebar && overlay) {
        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        // Klik di overlay -> tutup sidebar
        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    }
</script>
