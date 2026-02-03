@extends('layouts.admin')
@section('title', 'Dashboard Funding Officer | e-Form Bank Lampung')

@section('content')
<div class="px-3 sm:px-4 lg:px-6 py-6 min-h-[calc(100vh-80px)] font-poppins">

<x-breadcrumb :links="[
    ['label' => 'Beranda', 'url' => route('fo.dashboard')],
]" />

<h1 class="text-lg sm:text-xl font-medium text-black">
    Pengajuan Kredit
</h1>
<p class="text-sm sm:text-base font-normal text-[#607D8B] mb-3">
    Selamat datang di Beranda Funding Officer, data pengajuan dan status kredit nasabah.
</p>

{{-- SUMMARY CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-5 mb-5">

    {{-- Card: Total Pengajuan --}}
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Total Pengajuan</h1>
            <h1 class="text-2xl font-semibold text-black">{{ $applicationTotals }}</h1>
        </div>
    </div>

    {{-- Card: Pengajuan Disetujui --}}
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengajuan Disetujui</h1>
            <h1 class="text-2xl font-semibold text-black">{{ $applicationApproved }}</h1>
        </div>
        <div class="bg-[#F1F8E9] text-[#4CAF50] py-1 px-3 rounded-lg text-xs sm:text-sm">
            <span class="font-semibold">+ {{ $applicationTodayApproved }}</span> dari kemarin
        </div>
    </div>

    {{-- Card: Pengajuan Masuk --}}
    <div class="bg-white border border-[#eee] shadow-sm rounded-lg p-4 flex justify-between items-end">
        <div>
            <h1 class="text-xs font-medium text-slate-500">Pengajuan Masuk</h1>
            <h1 class="text-2xl font-semibold text-black">{{ $applicationSubmitted }}</h1>
        </div>
        <div class="bg-amber-100/70 text-amber-500 py-1 px-3 rounded-lg text-xs sm:text-sm">
            <span class="font-semibold">+ {{ $applicationTodaySubmitted }}</span> dari kemarin
        </div>
    </div>
</div>


{{-- TABEL PENGAJUAN TERBARU --}}
<div class="bg-white border border-[#EEE] rounded-xl p-4 sm:p-5">

    {{-- Header Card --}}
    <div class="mb-6">
        <h2 class="text-lg sm:text-xl font-medium text-black">
            Pengajuan Terbaru
        </h2>
        <p class="text-sm font-normal text-[#607D8B]">
            Lihat Seluruh Aktivitas
        </p>
    </div>

    {{-- Search --}}
    <div class="mb-4">
        <form action="" method="GET">
            <div class="relative w-full sm:w-[316px] bg-white">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2"
                    viewBox="0 0 16 16" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.39961 3.2C4.6323 3.2 3.19961 4.63269 3.19961 6.4C3.19961 8.16728 4.6323 9.6 6.39961 9.6C8.16689 9.6 9.59961 8.16728 9.59961 6.4C9.59961 4.63269 8.16689 3.2 6.39961 3.2ZM1.59961 6.4C1.59961 3.74903 3.74864 1.6 6.39961 1.6C9.05057 1.6 11.1996 3.74903 11.1996 6.4C11.1996 7.43666 10.871 8.39656 10.3122 9.1812L14.1653 13.0343C14.4777 13.3467 14.4777 13.8533 14.1653 14.1657C13.8529 14.4781 13.3463 14.4781 13.0339 14.1657L9.18081 10.3126C8.39617 10.8714 7.43627 11.2 6.39961 11.2C3.74864 11.2 1.59961 9.05096 1.59961 6.4Z" fill="#757575"/>
                </svg>
                <input type="text"
                    name="search"
                    class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded-lg text-sm font-normal focus:ring-1 focus:ring-[#155DFC] focus:outline-none"
                    placeholder="Cari nama, email atau jumlah kredit...">
            </div>
        </form>
    </div>

    {{-- Grid Kartu Pengajuan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">

        @foreach ($applications as $application)
        <a href="{{ route('fo.detail', $application['id']) }}"
           class="bg-white border border-[#E0E0E0] rounded-lg p-4 sm:p-5 flex flex-col sm:flex-row justify-between gap-4 hover:shadow-sm">

            {{-- Info Kiri --}}
            <div class="space-y-2">
                <h3 class="text-base font-bold text-[#212121] break-words">
                    {{ $application['name'] }}
                </h3>
                <p class="text-base font-normal text-[#757575] break-words mb-4">
                    {{ $application['email'] }}
                </p>

                <p class="text-base font-medium">
                    <span class="text-[#757575]">No. tujuan:</span>
                    <span class="font-medium text-[#212121]">
                        {{ $application['purposes'] }}
                    </span>
                </p>

                <p class="text-base font-medium flex items-start gap-2">
                    <span class="text-[#757575] inline-block">Jumlah Kredit:</span>
                    <span class="font-medium text-[#212121] inline-block">
                        Rp. <span class="text-[#165af6]">Rp. {{ number_format($application['amount'], 0, ',', '.') }}</span>
                    </span>
                </p>

                <p class="text-xs font-normal text-[#757575]">
                    {{ $application['created_at'] }}
                </p>
            </div>

            {{-- Info Kanan: Status + Hapus --}}
            <div class="flex flex-row sm:flex-col items-start sm:items-end justify-between gap-3 sm:gap-4">

                {{-- Status Badge --}}
                @if ($application['status'] === 'SUBMITTED')
                <span class="flex items-center gap-2 text-base font-normal text-[#000]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                    </svg>
                    Menunggu Proses
                </span>

                @elseif ($application['status'] === 'SUCCESS')
                <span class="flex items-center gap-2 text-base font-normal text-[#000]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM13.707 8.707C13.8892 8.5184 13.99 8.2658 13.9877 8.0036C13.9854 7.7414 13.8802 7.49059 13.6948 7.30518C13.5094 7.11977 13.2586 7.0146 12.9964 7.01233C12.7342 7.01005 12.4816 7.11084 12.293 7.293L9 10.586L7.707 9.293C7.5184 9.11084 7.2658 9.01005 7.0036 9.01233C6.7414 9.0146 6.49059 9.11977 6.30518 9.30518C6.11977 9.49059 6.0146 9.7414 6.01233 10.0036C6.01005 10.2658 6.11084 10.5184 6.293 10.707L8.293 12.707C8.48053 12.8945 8.73484 12.9998 9 12.9998C9.26516 12.9998 9.51947 12.8945 9.707 12.707L13.707 8.707Z" fill="#4CAF50"/>
                    </svg>
                    Disetujui
                </span>

                @elseif ($application['status'] === 'REJECTED')
                <span class="flex items-center gap-2 text-base font-normal text-[#000]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18C12.1217 18 14.1566 17.1571 15.6569 15.6569C17.1571 14.1566 18 12.1217 18 10C18 7.87827 17.1571 5.84344 15.6569 4.34315C14.1566 2.84285 12.1217 2 10 2C7.87827 2 5.84344 2.84285 4.34315 4.34315C2.84285 5.84344 2 7.87827 2 10C2 12.1217 2.84285 14.1566 4.34315 15.6569C5.84344 17.1571 7.87827 18 10 18ZM8.707 7.293C8.5184 7.11084 8.2658 7.01005 8.0036 7.01233C7.7414 7.0146 7.49059 7.11977 7.30518 7.30518C7.11977 7.49059 7.0146 7.7414 7.01233 8.0036C7.01005 8.2658 7.11084 8.5184 7.293 8.707L8.586 10L7.293 11.293C7.19749 11.3852 7.12131 11.4956 7.0689 11.6176C7.01649 11.7396 6.9889 11.8708 6.98775 12.0036C6.9866 12.1364 7.0119 12.2681 7.06218 12.391C7.11246 12.5139 7.18671 12.6255 7.2806 12.7194C7.3745 12.8133 7.48615 12.8875 7.60905 12.9378C7.73194 12.9881 7.86362 13.0134 7.9964 13.0123C8.12918 13.0111 8.2604 12.9835 8.3824 12.9311C8.50441 12.8787 8.61475 12.8025 8.707 12.707L10 11.414L11.293 12.707C11.4816 12.8892 11.7342 12.99 11.9964 12.9877C12.2586 12.9854 12.5094 12.8802 12.6948 12.6948C12.8802 12.5094 12.9854 12.2586 12.9877 11.9964C12.99 11.7342 12.8892 11.4816 12.707 11.293L11.414 10L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L10 8.586L8.707 7.293Z" fill="#F44336"/>
                    </svg>
                    Ditolak
                </span>
                @endif

                {{-- Tombol Hapus --}}
                <button
                    @click.prevent="
                        $dispatch('set-delete-route', { route: '{{ route('fo.delete', $application['id']) }}' });
                        $dispatch('open-modal-delete');
                    "
                    class="flex items-center gap-1 px-2 py-1.5 bg-[#FFEBEE] text-[#E53935] rounded-md text-xs font-medium cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M8.33203 9.16667V14.1667M11.6654 9.16667V14.1667M3.33203 5.83333H16.6654M15.832 5.83333L15.1095 15.9517C15.0796 16.3722 14.8914 16.7657 14.583 17.053C14.2745 17.3403 13.8686 17.5 13.447 17.5H6.55036C6.12881 17.5 5.72292 17.3403 5.41444 17.053C5.10595 16.7657 4.91779 16.3722 4.88786 15.9517L4.16536 5.83333H15.832ZM12.4987 5.83333V3.33333C12.4987 3.11232 12.4109 2.90036 12.2546 2.74408C12.0983 2.5878 11.8864 2.5 11.6654 2.5H8.33203C8.11102 2.5 7.89906 2.5878 7.74278 2.74408C7.5865 2.90036 7.4987 3.11232 7.4987 3.33333V5.83333H12.4987Z" stroke="#E53935" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Hapus
                </button>
            </div>
        </a>
        @endforeach

    </div> {{-- end grid --}}

    {{-- Link ke halaman penuh --}}
    <div class="flex justify-end gap-4 p-3">
        <a href="{{ route('fo.application') }}"
            class="p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-lg text-base font-normal hover:bg-blue-700 transition">
            Lihat Seluruh Pengajuan
        </a>
    </div>

</div>

</div>
</div>
@endsection

{{-- Modal Hapus --}}
@push('modals')
<x-modalDelete
    :header="'Hapus Pengajuan Kredit'"
    :description="'Apakah Anda yakin ingin menghapus pengajuan kredit ini?'"
    :route="'#'" />
@endpush
