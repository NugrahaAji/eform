@extends('layouts.admin')
@section('title', 'Beranda Super Admin | e-Form Bank Lampung')
@section('content')

<div class="px-2 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-6">
        <ol class="flex w-full flex-wrap items-center rounded-md">
            <li class="flex cursor-pointer items-center text-xs font-normal text-[#607D8B] transition-colors duration-300 hover:text-slate-800">
                <a href="#">Beranda</a>
                <span class="pointer-events-none mx-2 text-[#607D8B]">/</span>
            </li>
        </ol>
    </nav>

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-medium text-black">Beranda</h1>
        <h1 class="text-base font-normal text-[#607D8B]">Selamat datang di Beranda Super Admin, ringkasan pengajuan dan statistik</h1>
    </div>

    {{-- Alert jika ada error --}}
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-5">

        {{-- Total Cabang --}}
        <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
            <div>
                <h1 class="text-xs font-medium text-slate-500">Total Cabang</h1>
                <h1 class="text-2xl font-semibold text-black">{{ $stats['total_offices'] ?? 0 }}</h1>
            </div>
            <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
                <span class="font-semibold">+{{ $stats['new_offices_count'] ?? 0 }}</span>
            </div>
        </div>

        {{-- Pengajuan Kredit Baru --}}
        <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
            <div>
                <h1 class="text-xs font-medium text-slate-500">Pengajuan Kredit Baru</h1>
                <h1 class="text-2xl font-semibold text-black">{{ $stats['submitted_applications'] ?? 0 }}</h1>
            </div>
            <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg w-fit h-fit text-sm">
                <span class="font-semibold">+{{ $stats['today_submitted_applications'] ?? 0 }}</span>
            </div>
        </div>

        {{-- Pengaduan Belum Terbaca --}}
        <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
            <div>
                <h1 class="text-xs font-medium text-slate-500">Pengaduan Belum Terbaca</h1>
                <h1 class="text-2xl font-semibold text-black">{{ $stats['pending_complaints'] ?? 0 }}</h1>
            </div>
        </div>

        {{-- Pengaduan Baru --}}
        <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
            <div>
                <h1 class="text-xs font-medium text-slate-500">Pengaduan Baru</h1>
                <h1 class="text-2xl font-semibold text-black">{{ $stats['today_complaints'] ?? 0 }}</h1>
            </div>
        </div>

        {{-- Total Akun Pegawai --}}
        <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
            <div>
                <h1 class="text-xs font-medium text-slate-500">Total Akun Pegawai</h1>
                <h1 class="text-2xl font-semibold text-black">{{ $stats['total_users'] ?? 0 }}</h1>
            </div>
        </div>

        {{-- Cabang Aktif --}}
        <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
            <div>
                <h1 class="text-xs font-medium text-slate-500">Cabang Aktif</h1>
                <h1 class="text-2xl font-semibold text-black">{{ $stats['active_offices'] ?? 0 }}</h1>
            </div>
        </div>

    </div>

    {{-- Recent Activities Table --}}
    <section class="relative flex flex-col w-full h-full text-slate-500 bg-white shadow-sm rounded-xl bg-clip-border mt-6">
        <div class="relative mx-4 mt-4 overflow-hidden text-slate-500 bg-white rounded-none bg-clip-border">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-8 mb-6">
                <div>
                    <h5 class="block text-xl antialiased font-medium leading-snug tracking-normal text-black">
                        Aktivitas Terbaru
                    </h5>
                    <p class="block text-sm antialiased font-normal leading-relaxed text-slate-500">
                        10 aktivitas terbaru di sistem
                    </p>
                </div>
            </div>

            {{-- Search Bar --}}
            <div class="flex justify-between mb-[18px]">
                <div class="relative w-[316px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.39961 3.19998C4.6323 3.19998 3.19961 4.63266 3.19961 6.39998C3.19961 8.16726 4.6323 9.59998 6.39961 9.59998C8.16689 9.59998 9.59961 8.16726 9.59961 6.39998C9.59961 4.63266 8.16689 3.19998 6.39961 3.19998ZM1.59961 6.39998C1.59961 3.74901 3.74864 1.59998 6.39961 1.59998C9.05057 1.59998 11.1996 3.74901 11.1996 6.39998C11.1996 7.43664 10.871 8.39654 10.3122 9.18118L14.1653 13.0343C14.4777 13.3467 14.4777 13.8533 14.1653 14.1657C13.8529 14.4781 13.3463 14.4781 13.0339 14.1657L9.18081 10.3125C8.39617 10.8713 7.43627 11.2 6.39961 11.2C3.74864 11.2 1.59961 9.05094 1.59961 6.39998Z" fill="#757575"/>
                    </svg>
                    <input type="text" id="activitySearch" class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded-md text-sm font-normal focus:ring-1 focus:ring-[#155DFC] focus:outline-none" placeholder="Cari aktivitas...">
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-xs font-normal">
                    <thead>
                        <tr class="text-[#607D8B] border-b border-t border-gray-300">
                            <th class="text-left py-3 px-2">No</th>
                            <th class="text-center py-3 px-2">Waktu</th>
                            <th class="text-center py-3 px-2">Jenis Aktivitas</th>
                            <th class="text-center py-3 px-2">Nama</th>
                            <th class="text-center py-3 px-2">Resi Number</th>
                            <th class="text-center py-3 px-2">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y" id="activityTableBody">
                        @forelse($recentActivities as $index => $activity)
                        <tr class="border-b-gray-300 text-black text-lg font-normal activity-row"
                            data-search="{{ strtolower($activity['name'] . ' ' . $activity['activity_type'] . ' ' . $activity['resi_number']) }}">
                            <td class="text-left py-4 px-2">{{ $index + 1 }}.</td>
                            <td class="text-center py-4 px-2">
                                {{ $activity['created_at'] ? \Carbon\Carbon::parse($activity['created_at'])->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="text-center py-4 px-2">{{ $activity['activity_type'] }}</td>
                            <td class="text-center py-4 px-2">{{ $activity['name'] }}</td>
                            <td class="text-center py-4 px-2">{{ $activity['resi_number'] }}</td>
                            <td class="text-center py-4 px-2">
                                <div class="flex items-center justify-center">
                                    <div class="flex items-center justify-start gap-3">
                                        @if($activity['status'] === 'SUBMITTED')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#2196F3"/>
                                            </svg>
                                            <span>Menunggu</span>
                                        @elseif($activity['status'] === 'APPROVED' || $activity['status'] === 'RESPONDED')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
                                            </svg>
                                            <span>Selesai</span>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                                            </svg>
                                            <span>Ditolak</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">
                                Belum ada aktivitas terbaru
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </section>

</div>

{{-- Search Functionality --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('activitySearch');
    const tableRows = document.querySelectorAll('.activity-row');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            tableRows.forEach(row => {
                const searchData = row.getAttribute('data-search');
                if (searchData.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>

@endsection
