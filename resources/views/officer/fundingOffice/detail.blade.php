@extends('layouts.admin')
@section('title', 'Detail Pengajuan Kredit | e-Form Bank Lampung')
@section('content')

<div class="px-3 sm:px-4 lg:px-6 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-2 text-sm text-[#607D8B] mb-5">
        <a href="#" class="hover:text-blue-600">Beranda</a>
        <span>/</span>
        <a href="#" class="hover:text-blue-600">Kredit Pegawai</a>
        <span>/</span>
        <span class="text-black font-medium">Detail</span>
    </div>

    {{-- Title --}}
    <div class="mb-5">
        <h1 class="text-lg sm:text-xl font-medium text-black">Detail Pengajuan</h1>
        <p class="text-sm sm:text-base font-normal text-[#607D8B]">
            Data pengajuan pengaduan yang perlu ditangani
        </p>
    </div>

    {{-- Stepper Wrapper --}}
    <div x-data="documentChecker()">
        
            {{-- CARD DATA PRIBADI --}}
            <div x-show="step === 1" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Pribadi
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Lengkap</p>
                            <p class="font-medium text-black">Andi Pratama</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Tempat Lahir</p>
                            <p class="font-medium text-black">Bandar Lampung</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Jenis Kelamin</p>
                            <p class="font-medium text-black">Laki-laki</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">No. Telepon</p>
                            <p class="font-medium text-black">0812 3456 7890</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Agama</p>
                            <p class="font-medium text-black">Islam</p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">NIK</p>
                            <p class="font-medium text-black">1871020101010001</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Tanggal Lahir</p>
                            <p class="font-medium text-black">12 Januari 1995</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Status Perkawinan</p>
                            <p class="font-medium text-black">Menikah</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Email</p>
                            <p class="font-medium text-black">andi.pratama@email.com</p>
                        </div>
                    </div>

                </div>

                {{-- ALAMAT --}}
                <div class="mt-6">
                    <p class="text-[#757575] mb-2">Alamat</p>
                    <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-36.5">
                        Jl. Pangeran Antasari No. 25, Sukarame, Bandar Lampung
                    </div>
                </div>

                {{-- GRID WILAYAH --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm sm:text-base">

                    <div>
                        <p class="text-[#757575]">Kecamatan</p>
                        <p class="font-medium text-black">Sukarame</p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kabupaten / Kota</p>
                        <p class="font-medium text-black">Bandar Lampung</p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Provinsi</p>
                        <p class="font-medium text-black">Lampung</p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kode Pos</p>
                        <p class="font-medium text-black">35131</p>
                    </div>

                </div>

            </div>

            {{-- CARD DATA PEKERJAAN --}}
            <div x-show="step === 1" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Pekerjaan
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Instansi / Tempat Kerja</p>
                            <p class="font-medium text-black">SMA Negeri 2 Bandar Lampung</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Jabatan / Posisi</p>
                            <p class="font-medium text-black">Guru</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Lama Bekerja</p>
                            <p class="font-medium text-black">5 Tahun</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Alamat Tempat Kerja</p>
                            <p class="font-medium text-black">Jalan Amir Hamzah No. 01</p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Unit Kerja Bagian</p>
                            <p class="font-medium text-black">Wali Kelas</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Status Pekerjaan</p>
                            <p class="font-medium text-black">PNS</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">NPWP</p>
                            <p class="font-medium text-black">11234567890</p>
                        </div>

                    </div>

                </div>

            </div>


            {{-- CARD DATA KELUARGA --}}
            <div x-show="step === 2" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Keluarga
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Ayah Kandung</p>
                            <p class="font-medium text-black">Hasbah Pratama</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">NIK Ayah</p>
                            <p class="font-medium text-black">1871020101010001</p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Ibu Kandung</p>
                            <p class="font-medium text-black">Kikuk</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">NIK Ibu</p>
                            <p class="font-medium text-black">1234567890</p>
                        </div>
                    </div>

                </div>

                {{-- ALAMAT --}}
                <div class="mt-6">
                    <p class="text-[#757575] mb-2">Alamat</p>
                    <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-36.5">
                        Jl. Pangeran Antasari No. 25, Sukarame, Bandar Lampung
                    </div>
                </div>

                {{-- GRID WILAYAH --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm sm:text-base">

                    <div>
                        <p class="text-[#757575]">Kecamatan</p>
                        <p class="font-medium text-black">Sukarame</p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kabupaten / Kota</p>
                        <p class="font-medium text-black">Bandar Lampung</p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Provinsi</p>
                        <p class="font-medium text-black">Lampung</p>
                    </div>

                    <div>
                        <p class="text-[#757575]">Kode Pos</p>
                        <p class="font-medium text-black">35131</p>
                    </div>

                </div>

            </div>

            {{-- CARD DATA KONTAK DARURAT --}}
            <div x-show="step === 2" class="mt-4 bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Kontak Darurat
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Nama Lengkap Kontak Darurat</p>
                            <p class="font-medium text-black">Sapri</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Nomor Telepon Kontak Darurat</p>
                            <p class="font-medium text-black">081234567890</p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Hubungan dengan Nasabah</p>
                            <p class="font-medium text-black">Sahabat</p>
                        </div>
                    </div>

                </div>

            </div>

            {{-- CARD DATA PINJAMAN --}}
            <div x-show="step === 3" class="bg-white border border-[#E0E0E0] shadow-sm rounded-2xl p-5 sm:p-8">

                <h2 class="text-base sm:text-lg font-semibold text-[#212121] mb-6">
                    Data Pinjaman
                </h2>

                {{-- GRID DATA --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 text-sm sm:text-base">

                    {{-- KIRI --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Jumlah Pinjaman</p>
                            <p class="font-medium text-black">Rp. 20.000.000</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Penghasilan Bulanan</p>
                            <p class="font-medium text-black">Rp. 8.000.000</p>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="space-y-4">
                        <div>
                            <p class="text-[#757575]">Tenor Pinjaman</p>
                            <p class="font-medium text-black">24 Bulan</p>
                        </div>

                        <div>
                            <p class="text-[#757575]">Penghasilan Tambahan (Opsional)</p>
                            <p class="font-medium text-black">Rp. 300.000</p>
                        </div>
                    </div>

                </div>

                {{-- PINJAMAN --}}
                <div class="mt-6">
                    <p class="text-[#757575] mb-2">Tujuan Pinjaman</p>
                    <div class="border border-[#CFD8DC] rounded-lg p-4 text-sm sm:text-base min-h-36.5">
                        Untuk membangun rumah
                    </div>
                </div>

            </div>
            
            {{-- STEP 4 --}}
                {{-- ================== CARD DOKUMEN ================== --}}
                <div x-show="step === 4" class="bg-white border border-[#E0E0E0] rounded-2xl p-6 shadow-sm">

                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="font-semibold text-[#212121]">Kelengkapan Dokumen</h2>
                            <p class="text-sm text-[#757575]">
                                Periksa seluruh dokumen terlebih dahulu sebelum menyetujui pengajuan kredit.
                            </p>
                        </div>

                        <span class="text-xs px-3 py-1 rounded-full font-medium" :class="badgeColor">
                            <span x-text="previewedCount"></span>/3 Dokumen
                        </span>
                    </div>

                    {{-- LIST DOKUMEN --}}
                    <div class="space-y-3">

                        {{-- KTP --}}
                        <div class="flex justify-between items-center bg-[#F1F3F4] rounded-lg px-4 py-3">
                            <div>
                                <p>KTP (Kartu Tanda Penduduk)</p>
                                <template x-if="previewed.ktp">
                                    <p class="text-xs mt-1"
                                        :class="documents.ktp ? 'text-green-600' : 'text-red-600'">
                                        <span x-text="documents.ktp ? 'Lengkap' : 'Tidak Lengkap'"></span>
                                    </p>
                                </template>
                            </div>

                            <button @click="openModal('ktp')" class="px-4 py-2 bg-[#155DFC] text-white rounded-lg text-lg font-medium flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.45703 12C3.73103 7.943 7.52203 5 11.999 5C16.477 5 20.267 7.943 21.541 12C20.267 16.057 16.477 19 11.999 19C7.52203 19 3.73103 16.057 2.45703 12Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Lihat
                            </button>
                        </div>

                        {{-- KK --}}
                        <div class="flex justify-between items-center bg-[#F1F3F4] rounded-lg px-4 py-3">
                            <div>
                                <p>KK (Kartu Keluarga)</p>
                                <template x-if="previewed.kk">
                                    <p class="text-xs mt-1"
                                        :class="documents.kk ? 'text-green-600' : 'text-red-600'">
                                        <span x-text="documents.kk ? 'Lengkap' : 'Tidak Lengkap'"></span>
                                    </p>
                                </template>
                            </div>

                            <button @click="openModal('kk')" class="px-4 py-2 bg-[#155DFC] text-white rounded-lg text-lg font-medium flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.45703 12C3.73103 7.943 7.52203 5 11.999 5C16.477 5 20.267 7.943 21.541 12C20.267 16.057 16.477 19 11.999 19C7.52203 19 3.73103 16.057 2.45703 12Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Lihat
                            </button>
                        </div>

                        {{-- Slip Gaji --}}
                        <div class="flex justify-between items-center bg-[#F1F3F4] rounded-lg px-4 py-3">
                            <div>
                                <p>Slip Gaji (3 Bulan Terakhir)</p>
                                <template x-if="previewed.slip">
                                    <p class="text-xs mt-1"
                                        :class="documents.slip ? 'text-green-600' : 'text-red-600'">
                                        <span x-text="documents.slip ? 'Lengkap' : 'Tidak Lengkap'"></span>
                                    </p>
                                </template>
                            </div>

                            <button @click="openModal('slip')" class="px-4 py-2 bg-[#155DFC] text-white rounded-lg text-lg font-medium flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.45703 12C3.73103 7.943 7.52203 5 11.999 5C16.477 5 20.267 7.943 21.541 12C20.267 16.057 16.477 19 11.999 19C7.52203 19 3.73103 16.057 2.45703 12Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Lihat
                            </button>
                        </div>

                    </div>
                </div>

                {{-- Navigation Buttons --}}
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

                {{-- ================== VALIDASI SECTION ================== --}}
                <div x-show="step === 4" class="mt-8 bg-white border border-[#E0E0E0] rounded-2xl p-6 shadow-sm" :class="previewedCount === 3 ? '' : 'opacity-40 pointer-events-none'">

                    <h2 class="font-semibold text-[#212121] mb-2">
                        Validasi Kelengkapan Data
                    </h2>

                    <p class="text-sm text-[#757575] mb-4">
                        Sebagai Funding Officer, lakukan pengecekan data dan dokumen pemohon secara menyeluruh.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button :disabled="Object.values(documents).includes(false)" class="flex items-center gap-2 px-5 py-3 rounded-lg font-medium transition" :class="Object.values(documents).includes(false) ? 'bg-[#ECEFF1] text-[#90A4AE] cursor-not-allowed' : 'bg-[#E8F5E9] text-[#1B5E20]'">
                            ✔ Terima Pengajuan Kredit
                        </button>

                        <button class="flex items-center gap-2 px-5 py-3 bg-[#FFEBEE] text-[#B71C1C] rounded-lg font-medium">
                            ✖ Tolak Pengajuan Kredit
                        </button>
                    </div>

                </div>

                {{-- ================= MODAL IMAGE ================= --}}
                <div x-show="showModal" x-transition class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                    <div class="bg-white rounded-xl p-5 w-[90%] max-w-lg">

                        <h3 class="font-semibold mb-3">Preview Dokumen</h3>

                        {{-- Dummy Image --}}
                        <img 
                            :src="currentImage"
                            class="w-full rounded-lg border"
                        >

                        {{-- STATUS BUTTON --}}
                        <div class="flex justify-end gap-3 mt-4">
                            <button @click="markIncomplete()" class="px-4 py-2 bg-[#FFEBEE] text-[#C62828] rounded-lg text-sm">
                                Tidak Lengkap
                            </button>
                            <button @click="markComplete()" class="px-4 py-2 bg-[#E8F5E9] text-[#2E7D32] rounded-lg text-sm">
                                Lengkap
                            </button>
                        </div>

                    </div>
                </div>

            </div>
    </div>

</div>

{{-- ================= ALPINE CONTROLLER ================= --}}
<script>
function documentChecker() {
    return {
        step: 1,
        totalStep: 4,

         nextStep() {
            if (this.step < this.totalStep) {
                this.step++;
                window.scrollTo({ top: 0, behavior: 'smooth' })
            }
        },
        prevStep() {
            if (this.step > 1) {
                this.step--;
                window.scrollTo({ top: 0, behavior: 'smooth' })
            }
        },

        showModal: false,
        currentDoc: null,
        currentImage: '',

        documents: {
            ktp: null,
            kk: null,
            slip: null,
        },

        previewed: {
            ktp: false,
            kk: false,
            slip: false,
        },

        openModal(doc){
            this.currentDoc = doc;
            this.showModal = true;

            // dummy image source
            this.currentImage = '/images/dummy-'+doc+'.jpg';
        },

        markComplete(){
            this.documents[this.currentDoc] = true;
            this.previewed[this.currentDoc] = true;
            this.showModal = false;
        },

        markIncomplete(){
            this.documents[this.currentDoc] = false;
            this.previewed[this.currentDoc] = true;
            this.showModal = false;
        },

        closeModal(){
            this.showModal = false;
        },
        
        get previewedCount(){
            return Object.values(this.previewed).filter(v => v).length;
        },

        get checkedCount(){
            return Object.values(this.documents).filter(v => v === true).length;
        },

        get allChecked(){
            return this.checkedCount === 3;
        },

        get badgeColor(){
            if(this.previewedCount === 0){
                return 'bg-[#FFEBEE] text-[#F44336]';
            } 
            if(this.checkedCount < 3){
                return 'bg-[#FFF3E0] text-[#FF9800]';
            } else {
                return 'bg-[#E8F5E9] text-[#4CAF50]';
            }
        }   
    }
}
</script>

@endsection
