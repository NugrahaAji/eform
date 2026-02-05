@extends('layouts.admin')
@section('title', 'Detail Pengajuan Kredit | e-Form Bank Lampung')
@section('content')

<div class="px-3 sm:px-4 lg:px-6 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- DEBUGGING PANEL (HAPUS SETELAH TESTING) --}}
    @if(config('app.debug'))
    <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        <details>
            <summary class="cursor-pointer font-bold text-yellow-800">🔍 DEBUG INFO (Klik untuk expand)</summary>
            <div class="mt-2 text-xs space-y-2">
                <p><strong>Application variable exists:</strong> {{ isset($application) ? 'YES' : 'NO' }}</p>
                @if(isset($application))
                    <p><strong>Application is array:</strong> {{ is_array($application) ? 'YES' : 'NO' }}</p>
                    <p><strong>Application count:</strong> {{ count($application) }}</p>
                    <p><strong>Keys available:</strong></p>
                    <pre class="bg-white p-2 rounded text-xs overflow-auto max-h-40">{{ print_r(array_keys($application), true) }}</pre>
                    <p><strong>Sample data:</strong></p>
                    <pre class="bg-white p-2 rounded text-xs overflow-auto max-h-60">{{ print_r(array_slice($application, 0, 10, true), true) }}</pre>
                @endif
            </div>
        </details>
    </div>
    @endif

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-[#E8F5E9] border border-[#4CAF50] text-[#2E7D32] rounded-lg flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-[#FFEBEE] border border-[#F44336] text-[#C62828] rounded-lg flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-[#FFEBEE] border border-[#F44336] text-[#C62828] rounded-lg">
            <p class="font-medium mb-2">Terjadi kesalahan:</p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Breadcrumb --}}
    @if(isset($breadcrumbs))
        <x-breadcrumb :links="$breadcrumbs" />
    @endif

    {{-- Title --}}
    <div class="mb-5">
        <h1 class="text-lg sm:text-xl font-medium text-black">Detail Pengajuan Kredit</h1>
        <p class="text-sm sm:text-base font-normal text-[#607D8B]">
            Data pengajuan kredit yang perlu ditangani
        </p>
    </div>

    {{-- HELPER FUNCTION untuk ambil data dengan fallback --}}
    @php
        function getData($array, $key, $default = '-') {
            return $array[$key] ?? $default;
        }
    @endphp

    {{-- Alpine Stepper --}}
    <div x-data="documentChecker()">

        {{-- ================== STEP 1: DATA PRIBADI + PEKERJAAN ================== --}}

        {{-- CARD DATA PRIBADI --}}
        <div x-show="step === 1" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

            <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                Data Pribadi
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                {{-- KIRI --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Nama Lengkap</p>
                        <p class="font-medium text-black">{{ getData($application, 'name') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Tempat Lahir</p>
                        <p class="font-medium text-black">{{ getData($application, 'place_of_birth') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Jenis Kelamin</p>
                        <p class="font-medium text-black">{{ getData($application, 'gender') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">No. Telepon</p>
                        <p class="font-medium text-black">{{ getData($application, 'phone') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Agama</p>
                        <p class="font-medium text-black">{{ getData($application, 'religion') }}</p>
                    </div>
                </div>

                {{-- KANAN --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">NIK</p>
                        <p class="font-medium text-black">{{ getData($application, 'nik') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Tanggal Lahir</p>
                        <p class="font-medium text-black">{{ getData($application, 'date_of_birth') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Status Perkawinan</p>
                        <p class="font-medium text-black">{{ getData($application, 'marital_status') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Email</p>
                        <p class="font-medium text-black">{{ getData($application, 'email') }}</p>
                    </div>
                </div>

            </div>

            {{-- Alamat --}}
            <div class="mt-6">
                <p class="text-[#757575] mb-2">Alamat</p>
                <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-24">
                    {{ getData($application, 'address') }}
                </div>
            </div>

            {{-- Grid Wilayah --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm sm:text-base">
                <div>
                    <p class="text-[#757575]">Kecamatan</p>
                    <p class="font-medium text-black">{{ getData($application, 'district') }}</p>
                </div>
                <div>
                    <p class="text-[#757575]">Kabupaten / Kota</p>
                    <p class="font-medium text-black">{{ getData($application, 'city') }}</p>
                </div>
                <div>
                    <p class="text-[#757575]">Provinsi</p>
                    <p class="font-medium text-black">{{ getData($application, 'province') }}</p>
                </div>
                <div>
                    <p class="text-[#757575]">Kode Pos</p>
                    <p class="font-medium text-black">{{ getData($application, 'postal_code') }}</p>
                </div>
            </div>
        </div>

        {{-- CARD DATA PEKERJAAN --}}
        <div x-show="step === 1" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

            <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                Data Pekerjaan
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                {{-- KIRI --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Nama Instansi / Tempat Kerja</p>
                        <p class="font-medium text-black">{{ getData($application, 'workplace_name') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Jabatan / Posisi</p>
                        <p class="font-medium text-black">{{ getData($application, 'job_title') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Lama Bekerja</p>
                        <p class="font-medium text-black">{{ getData($application, 'years_of_work') }} tahun</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Alamat Tempat Kerja</p>
                        <p class="font-medium text-black">{{ getData($application, 'workplace_address') }}</p>
                    </div>
                </div>

                {{-- KANAN --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Unit Kerja Bagian</p>
                        <p class="font-medium text-black">{{ getData($application, 'work_unit') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Status Pekerjaan</p>
                        <p class="font-medium text-black">{{ getData($application, 'employment_status') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">NPWP</p>
                        <p class="font-medium text-black">{{ getData($application, 'NPWP') }}</p>
                    </div>
                </div>

            </div>
        </div>


        {{-- ================== STEP 2: DATA KELUARGA + KONTAK DARURAT ================== --}}

        {{-- CARD DATA KELUARGA --}}
        <div x-show="step === 2" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

            <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                Data Keluarga
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                {{-- KIRI --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Nama Ayah Kandung</p>
                        <p class="font-medium text-black">{{ getData($application, 'father_name') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">NIK Ayah</p>
                        <p class="font-medium text-black">{{ getData($application, 'father_nik') }}</p>
                    </div>
                </div>

                {{-- KANAN --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Nama Ibu Kandung</p>
                        <p class="font-medium text-black">{{ getData($application, 'mother_name') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">NIK Ibu</p>
                        <p class="font-medium text-black">{{ getData($application, 'mother_nik') }}</p>
                    </div>
                </div>

            </div>

            {{-- Alamat Keluarga --}}
            <div class="mt-6">
                <p class="text-[#757575] mb-2">Alamat</p>
                <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-24">
                    {{ getData($application, 'family_address') }}
                </div>
            </div>

            {{-- Grid Wilayah Keluarga --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm sm:text-base">
                <div>
                    <p class="text-[#757575]">Kecamatan</p>
                    <p class="font-medium text-black">{{ getData($application, 'family_district') }}</p>
                </div>
                <div>
                    <p class="text-[#757575]">Kabupaten / Kota</p>
                    <p class="font-medium text-black">{{ getData($application, 'family_city') }}</p>
                </div>
                <div>
                    <p class="text-[#757575]">Provinsi</p>
                    <p class="font-medium text-black">{{ getData($application, 'family_province') }}</p>
                </div>
                <div>
                    <p class="text-[#757575]">Kode Pos</p>
                    <p class="font-medium text-black">{{ getData($application, 'family_postal_code') }}</p>
                </div>
            </div>
        </div>

        {{-- CARD DATA KONTAK DARURAT --}}
        <div x-show="step === 2" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

            <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                Data Kontak Darurat
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                {{-- KIRI --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Nama Lengkap Kontak Darurat</p>
                        <p class="font-medium text-black">{{ getData($application, 'emergency_name') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Nomor Telepon Kontak Darurat</p>
                        <p class="font-medium text-black">{{ getData($application, 'emergency_phone') }}</p>
                    </div>
                </div>

                {{-- KANAN --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Hubungan dengan Nasabah</p>
                        <p class="font-medium text-black">{{ getData($application, 'emergency_relation') }}</p>
                    </div>
                </div>

            </div>
        </div>


        {{-- ================== STEP 3: DATA PINJAMAN ================== --}}

        <div x-show="step === 3" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

            <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                Data Pinjaman
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                {{-- KIRI --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Jumlah Pinjaman</p>
                        <p class="font-medium text-black">Rp. {{ number_format(getData($application, 'amount', 0), 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Penghasilan Bulanan</p>
                        <p class="font-medium text-black">Rp. {{ number_format(getData($application, 'monthly_income', 0), 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- KANAN --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-[#757575]">Tenor Pinjaman</p>
                        <p class="font-medium text-black">{{ getData($application, 'term') }} bulan</p>
                    </div>
                    <div>
                        <p class="text-[#757575]">Penghasilan Tambahan (Opsional)</p>
                        <p class="font-medium text-black">
                            @if(getData($application, 'additional_income', 0) > 0)
                                Rp. {{ number_format($application['additional_income'], 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>

            </div>

            {{-- Tujuan Pinjaman --}}
            <div class="mt-6">
                <p class="text-[#757575] mb-2">Tujuan Pinjaman</p>
                <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-24">
                    {{ getData($application, 'purpose') }}
                </div>
            </div>
        </div>


        {{-- ================== STEP 4: DOKUMEN & APPROVAL ================== --}}

        <div x-show="step === 4" class="bg-white border border-[#E0E0E0] rounded-2xl p-6 shadow-sm">

<div class="mb-4">
        <h2 class="font-semibold text-[#212121]">Kelengkapan Dokumen</h2>
        <p class="text-sm text-[#757575]">
            Preview dokumen yang dilampirkan oleh pemohon
        </p>
    </div>

    {{-- DEBUG FILE URLS (Hapus setelah testing) --}}
    @if(config('app.debug'))
    <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded text-xs">
        <p class="font-bold text-blue-800 mb-2">🔍 Debug File URLs:</p>
        <div class="space-y-1 font-mono text-blue-900">
            <p><strong>KTP URL:</strong> {{ $application['ktp_url'] ?? 'NULL' }}</p>
            <p><strong>KK URL:</strong> {{ $application['kk_url'] ?? 'NULL' }}</p>
            <p><strong>SLIP URL:</strong> {{ $application['slip_url'] ?? 'NULL' }}</p>
        </div>
    </div>
    @endif

    {{-- LIST DOKUMEN --}}
    <div class="space-y-3">

        {{-- KTP --}}
        <div class="flex justify-between items-center bg-[#F1F3F4] rounded-lg px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <circle cx="10" cy="14" r="2"></circle>
                        <path d="M10 17c-2 0-4 1-4 3v1h8v-1c0-2-2-3-4-3z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-[#424242]">KTP (Kartu Tanda Penduduk)</p>
                    @if(isset($application['ktp_url']) && $application['ktp_url'])
                        <p class="text-xs text-green-600 flex items-center gap-1 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            File tersedia
                        </p>
                    @else
                        <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                            File tidak ditemukan
                        </p>
                    @endif
                </div>
            </div>
            <button
                type="button"
                @click="openModal('{{ $application['ktp_url'] ?? '' }}', 'KTP')"
                {{ !isset($application['ktp_url']) || !$application['ktp_url'] ? 'disabled' : '' }}
                :class="'{{ !isset($application['ktp_url']) || !$application['ktp_url'] ? 'opacity-50 cursor-not-allowed' : '' }}'"
                class="px-4 py-2 bg-[#155DFC] text-white rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-[#1049C7] transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                Lihat
            </button>
        </div>

        {{-- KK --}}
        <div class="flex justify-between items-center bg-[#F1F3F4] rounded-lg px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-[#424242]">KK (Kartu Keluarga)</p>
                    @if(isset($application['kk_url']) && $application['kk_url'])
                        <p class="text-xs text-green-600 flex items-center gap-1 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            File tersedia
                        </p>
                    @else
                        <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                            File tidak ditemukan
                        </p>
                    @endif
                </div>
            </div>
            <button
                type="button"
                @click="openModal('{{ $application['kk_url'] ?? '' }}', 'Kartu Keluarga')"
                {{ !isset($application['kk_url']) || !$application['kk_url'] ? 'disabled' : '' }}
                :class="'{{ !isset($application['kk_url']) || !$application['kk_url'] ? 'opacity-50 cursor-not-allowed' : '' }}'"
                class="px-4 py-2 bg-[#155DFC] text-white rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-[#1049C7] transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                Lihat
            </button>
        </div>

        {{-- Slip Gaji --}}
        <div class="flex justify-between items-center bg-[#F1F3F4] rounded-lg px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-600">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-[#424242]">Slip Gaji (3 Bulan Terakhir)</p>
                    @if(isset($application['slip_url']) && $application['slip_url'])
                        <p class="text-xs text-green-600 flex items-center gap-1 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            File tersedia
                        </p>
                    @else
                        <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                            File tidak ditemukan
                        </p>
                    @endif
                </div>
            </div>
            <button
                type="button"
                @click="openModal('{{ $application['slip_url'] ?? '' }}', 'Slip Gaji')"
                {{ !isset($application['slip_url']) || !$application['slip_url'] ? 'disabled' : '' }}
                :class="'{{ !isset($application['slip_url']) || !$application['slip_url'] ? 'opacity-50 cursor-not-allowed' : '' }}'"
                class="px-4 py-2 bg-[#155DFC] text-white rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-[#1049C7] transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                Lihat
            </button>
        </div>
    </div>

            {{-- ACTION SECTION --}}
            <div class="mt-8 pt-6 border-t border-[#E0E0E0]">

                {{-- LOGIKA UTAMA: TAMPILKAN TOMBOL HANYA JIKA STATUS SUBMITTED --}}
                @if(getData($application, 'status') === 'SUBMITTED')

                    <div class="flex flex-col sm:flex-row gap-4 justify-end">
                        {{-- TOMBOL REJECT (Memicu Modal) --}}
                        <button type="button"
                            @click="showRejectModal = true"
                            class="px-6 py-3 bg-[#FFEBEE] text-[#C62828] border border-[#FFCDD2] rounded-lg text-sm font-semibold hover:bg-[#FFCDD2] transition flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                            Tolak Pengajuan
                        </button>

                        {{-- TOMBOL APPROVE (Submit Form Langsung) --}}
                        <form id="approveForm" action="{{ route('fo.approve', getData($application, 'id')) }}" method="POST">
                            @csrf
                            <input type="hidden" name="checker_name" value="{{ Auth::user()->name ?? 'Officer' }}">
                            <input type="hidden" name="checker_npwp" value="{{ Auth::user()->npwp ?? '-' }}">

                            <button type="button"
                                @click="confirmApprove()"
                                class="w-full sm:w-auto px-6 py-3 bg-[#4CAF50] text-white rounded-lg text-sm font-semibold hover:bg-[#43A047] shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                Terima Pengajuan
                            </button>
                        </form>
                    </div>

                @else
                    {{-- JIKA STATUS BUKAN SUBMITTED (SUDAH DIPROSES) --}}
                    <div class="p-4 bg-[#F5F5F5] rounded-lg border border-[#E0E0E0]">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-medium text-[#757575]">Status Pengajuan:</span>
                            @if(getData($application, 'status') === 'APPROVED')
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded">DISETUJUI</span>
                            @elseif(getData($application, 'status') === 'REJECTED')
                                <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded">DITOLAK</span>
                            @else
                                <span class="font-bold text-[#212121]">{{ getData($application, 'status') }}</span>
                            @endif
                        </div>

                        @if(getData($application, 'checker_name'))
                            <p class="text-sm text-[#757575]">
                                Diproses oleh: <span class="font-medium text-[#212121]">{{ $application['checker_name'] }}</span>
                            </p>
                        @endif

                        @if(getData($application, 'response_detail'))
                            <div class="mt-3 p-3 bg-white border border-[#EEEEEE] rounded text-sm text-[#616161]">
                                <span class="font-medium text-[#212121]">Catatan / Alasan:</span><br>
                                {{ $application['response_detail'] }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>

        </div>


        {{-- ================== NAVIGATION BUTTONS ================== --}}
        <div class="flex justify-between mt-8 bg-white px-10 py-6 rounded-2xl border border-[#E0E0E0] shadow-sm">

            <button type="button"
                @click="prevStep"
                :disabled="step === 1"
                class="px-5 py-2 rounded-lg text-sm sm:text-base font-medium transition flex items-center gap-2 cursor-pointer"
                :class="step === 1
                    ? 'bg-[#ECEFF1] text-[#90A4AE] cursor-not-allowed'
                    : 'bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white hover:shadow-md'">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="stroke-current">
                    <path d="M12.5 15L7.5 10L12.5 5" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Sebelumnya
            </button>

            <button type="button"
                @click="nextStep"
                :disabled="step === totalStep"
                class="ml-auto px-5 py-2 rounded-lg text-sm sm:text-base font-medium transition flex items-center gap-2 cursor-pointer"
                :class="step === totalStep
                    ? 'bg-[#ECEFF1] text-[#90A4AE] cursor-not-allowed'
                    : 'bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white hover:shadow-md'">
                Selanjutnya
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="stroke-current">
                    <path d="M7.5 15L12.5 10L7.5 5" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

        </div>


        {{-- ================== MODAL: PREVIEW DOKUMEN (SIMPLE) ================== --}}
 <div x-show="showModal"
     x-transition
     class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4"
     @click.self="closeModal()"
     style="display: none;">
    <div class="bg-white rounded-xl w-full max-w-4xl max-h-[95vh] overflow-hidden flex flex-col" @click.stop>

        {{-- Modal Header --}}
        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <div>
                    <h3 class="font-semibold text-lg text-gray-900">Preview Dokumen</h3>
                    <p class="text-sm text-gray-500" x-text="currentDocumentType"></p>
                </div>
            </div>
            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 p-2 rounded-lg hover:bg-gray-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="flex-1 overflow-auto p-5 bg-gray-50">
            {{-- Loading State --}}
            <template x-if="imageLoading">
                <div class="flex items-center justify-center h-96">
                    <div class="text-center">
                        <svg class="animate-spin h-12 w-12 text-blue-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-gray-600">Memuat dokumen...</p>
                    </div>
                </div>
            </template>

            {{-- Image Display --}}
            <template x-if="currentImage && !imageError && !imageLoading">
                <div class="flex justify-center">
                    <img :src="currentImage"
                         @load="imageLoading = false; imageError = false"
                         @error="imageError = true; imageLoading = false"
                         class="max-w-full h-auto rounded-lg border-2 border-gray-200 shadow-lg"
                         alt="Dokumen">
                </div>
            </template>

            {{-- Error State --}}
            <template x-if="imageError">
                <div class="flex items-center justify-center h-96">
                    <div class="text-center max-w-md">
                        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Dokumen Tidak Dapat Dimuat</h4>
                        <p class="text-sm text-gray-600 mb-4">File mungkin tidak tersedia atau terjadi kesalahan saat memuat.</p>
                        <div class="p-3 bg-gray-100 rounded-lg text-left">
                            <p class="text-xs text-gray-500 mb-1">URL File:</p>
                            <p class="text-xs text-gray-700 font-mono break-all" x-text="currentImage"></p>
                        </div>
                    </div>
                </div>
            </template>

            {{-- No Image State --}}
            <template x-if="!currentImage && !imageLoading">
                <div class="flex items-center justify-center h-96">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                        </div>
                        <p class="text-gray-600 font-medium mb-2">Dokumen tidak tersedia</p>
                        <p class="text-sm text-gray-500">File belum diupload oleh pemohon</p>
                    </div>
                </div>
            </template>
        </div>

        {{-- Modal Footer --}}
        <div class="p-4 border-t border-gray-200 bg-white flex justify-end gap-3">
            <button @click="closeModal()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                Tutup
            </button>
            <template x-if="currentImage && !imageError">
                <a :href="currentImage"
                   target="_blank"
                   download
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Download
                </a>
            </template>
        </div>

    </div>
</div>


        {{-- ================== MODAL: TOLAK PENGAJUAN ================== --}}
        <div x-show="showRejectModal"
             x-transition
             class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
             @click.self="showRejectModal = false"
             style="display: none;">
            <div class="bg-white rounded-xl p-6 w-[90%] max-w-lg" @click.stop>

                <h3 class="font-semibold text-[#212121] mb-2">Tolak Pengajuan Kredit</h3>
                <p class="text-sm text-[#757575] mb-4">Silakan masukkan alasan penolakan pengajuan kredit ini.</p>

                <form id="rejectForm" action="{{ route('fo.reject', getData($application, 'id')) }}" method="POST">
                    @csrf
                    <input type="hidden" name="checker_name" value="{{ Auth::user()->name ?? '' }}">
                    <input type="hidden" name="checker_npwp" value="{{ Auth::user()->npwp ?? '' }}">

                    <textarea name="response_detail"
                        id="rejectReason"
                        rows="4"
                        required
                        class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-[#155DFC] focus:outline-none resize-none"
                        placeholder="Tuliskan alasan penolakan minimal 10 karakter...">{{ old('response_detail') }}</textarea>

                    <p id="charCount" class="text-xs text-[#757575] mt-1">0 karakter</p>

                    @error('response_detail')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end gap-3 mt-4">
                        <button type="button" @click="showRejectModal = false"
                            class="px-4 py-2 bg-[#ECEFF1] text-[#607D8B] rounded-lg text-sm font-medium hover:bg-[#CFD8DC]">
                            Batal
                        </button>
                        <button type="button"
                            @click="confirmReject()"
                            class="px-4 py-2 bg-gradient-to-br from-[#F44336] to-[#C62828] text-white rounded-lg text-sm font-medium hover:shadow-lg">
                            Konfirmasi Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div> {{-- end x-data --}}
</div>


{{-- ================== ALPINE CONTROLLER - SIMPLIFIED ================== --}}
<script>
function documentChecker() {
    return {
        step: 1,
        totalStep: 4,

        nextStep() {
            if (this.step < this.totalStep) {
                this.step++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        prevStep() {
            if (this.step > 1) {
                this.step--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        // --- Document Preview Modal (IMPROVED) ---
        showModal: false,
        currentImage: '',
        currentDocumentType: '',
        imageLoading: false,
        imageError: false,

        openModal(url, docType) {
            if (!url) {
                alert('URL dokumen tidak tersedia');
                return;
            }

            console.log('Opening modal with URL:', url);

            this.currentImage = url;
            this.currentDocumentType = docType || 'Dokumen';
            this.imageLoading = true;
            this.imageError = false;
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            this.currentImage = '';
            this.currentDocumentType = '';
            this.imageLoading = false;
            this.imageError = false;
        },

        // --- Reject Modal ---
        showRejectModal: false,

        // --- Confirm Actions ---
        confirmApprove() {
            if (confirm('Apakah Anda yakin ingin menyetujui pengajuan kredit ini?')) {
                document.getElementById('approveForm').submit();
            }
        },

        confirmReject() {
            const reason = document.getElementById('rejectReason').value;

            if (!reason || reason.trim().length < 10) {
                alert('Alasan penolakan harus diisi minimal 10 karakter!');
                return;
            }

            if (confirm('Apakah Anda yakin ingin menolak pengajuan ini?')) {
                document.getElementById('rejectForm').submit();
            }
        }
    }
}

// Character counter untuk textarea reject
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('rejectReason');
    const charCount = document.getElementById('charCount');

    if (textarea && charCount) {
        textarea.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count + ' karakter';

            if (count < 10) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-green-600');
            } else {
                charCount.classList.add('text-green-600');
                charCount.classList.remove('text-red-500');
            }
        });
    }
});
</script>

@endsection
