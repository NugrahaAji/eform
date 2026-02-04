@section('')
<fieldset :disabled="step !== 1">
        <div x-show="step === 1" class="rounded-2xl border border-[#EEE] bg-white p-5 md:p-8 shadow-md">

            <div class="mb-14 flex items-center gap-3 border-b border-[#EEE] pb-[22px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M30 27C32.3869 27 34.6761 26.0518 36.364 24.364C38.0518 22.6761 39 20.3869 39 18C39 15.6131 38.0518 13.3239 36.364 11.636C34.6761 9.94821 32.3869 9 30 9C27.6131 9 25.3239 9.94821 23.636 11.636C21.9482 13.3239 21 15.6131 21 18C21 20.3869 21.9482 22.6761 23.636 24.364C25.3239 26.0518 27.6131 27 30 27ZM9 54C9 51.2422 9.54318 48.5115 10.5985 45.9636C11.6539 43.4158 13.2007 41.1008 15.1508 39.1508C17.1008 37.2007 19.4158 35.6539 21.9636 34.5985C24.5115 33.5432 27.2422 33 30 33C32.7578 33 35.4885 33.5432 38.0364 34.5985C40.5842 35.6539 42.8992 37.2007 44.8492 39.1508C46.7993 41.1008 48.3461 43.4158 49.4015 45.9636C50.4568 48.5115 51 51.2422 51 54H9Z" fill="#212121"/>
            </svg>
            <div>
                <h2 class="text-[28px] font-normal text-[#101828]">Data Pribadi</h2>
                <p class="text-xl font-normal text-[#4A5565]">Mohon lengkapi informasi pribadi Anda</p>
            </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                {{-- Nama --}}
                <div>
                    <label class="mb-2 block text-xs font-normal text-gray-900">Nama Lengkap Sesuai KTP <span class="text-red-600">*</span></label>
                    <input x-model="nama" name="name" type="text" placeholder="Masukkan Nama Lengkap" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20" required>
                </div>

                {{-- NIK --}}
                <div>
                    <label class="mb-2 block text-xs font-normal text-gray-900">NIK <span class="text-red-600">*</span></label>
                    <input x-model="nik" required type="text" name="nik" maxlength="16" inputmode="numeric" pattern="[0-9]*" placeholder="Masukkan NIK" @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'').slice(0,16)" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Tempat Lahir --}}
                <div>
                    <label class="mb-2 block text-xs font-normal text-gray-900">Tempat Lahir <span class="text-red-600">*</span></label>
                    <input x-model="tempat_lahir" name="born_place" type="text" required placeholder="Masukkan Tempat Lahir" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Tanggal Lahir --}}
                <div x-data="{ filled: false }">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Tanggal Lahir <span class="text-red-600">*</span></label>
                    <input x-model="tanggal_lahir" name="born_date" required type="date" max="{{ date('Y-m-d') }}" @change="filled = $event.target.value !== ''" :class="filled ? 'text-gray-900' : 'text-gray-500'" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Jenis Kelamin --}}
                <div x-data="{ open:false, selected:'{{ old('gender') ?: 'Pilih Jenis Kelamin' }}' }" class="relative">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Jenis Kelamin <span class="text-red-600">*</span></label>
                    <input type="text" name="gender" x-model="jenis_kelamin" required class="hidden">
                    <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                    <span x-text="selected" :class="selected === 'Pilih Jenis Kelamin' ? 'text-gray-400' : 'text-black'"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/></svg>
                    </div>
                    <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
                    <div @click="selected='Laki-laki'; jenis_kelamin='Laki-laki'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Laki-Laki</div>
                    <div @click="selected='Perempuan'; jenis_kelamin='Perempuan'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Perempuan</div>
                    </div>
                </div>

                {{-- Status Perkawinan --}}
                <div x-data="{ open:false, selected:'{{ old('marital_status') ?: 'Pilih Status Perkawinan' }}' }" class="relative">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Status Perkawinan <span class="text-red-600">*</span></label>
                    <input type="text" name="marital_status" x-model="status_perkawinan" required class="hidden">
                    <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                    <span x-text="selected" :class="selected === 'Pilih Status Perkawinan' ? 'text-gray-400' : 'text-black'"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/></svg>
                    </div>
                    <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
                    <div @click="selected='Lajang'; status_perkawinan='Lajang'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Lajang</div>
                    <div @click="selected='Menikah'; status_perkawinan='Menikah'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Menikah</div>
                    <div @click="selected='Duda/Janda'; status_perkawinan='Duda/Janda'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Duda/Janda</div>
                    </div>
                </div>

                {{-- Telp --}}
                <div>
                    <label class="mb-2 block text-xs font-normal text-gray-900">Nomor Telepon / HP <span class="text-red-600">*</span></label>
                    <input x-model="telp" name="phone" required type="text" placeholder="08xxxxxxxxxx" @input="$event.target.value = $event.target.value.replace(/[^0-9]/g,'')" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Email --}}
                <div>
                    <label class="mb-2 block text-xs font-normal text-gray-900">Email Aktif <span class="text-red-600">*</span></label>
                    <input x-model="email" name="email" required type="email" placeholder="xxxx@gmail.com" class="w-full rounded-lg border border-[#CFD8DC] px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Agama --}}
                <div x-data="{ open:false, selected:'{{ old('religion') ?: 'Pilih Agama' }}' }" class="relative">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Agama <span class="text-red-600">*</span></label>
                    <input type="text" name="religion" x-model="agama" required class="hidden">
                    <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                    <span x-text="selected" :class="selected === 'Pilih Agama' ? 'text-gray-400' : 'text-black'"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/></svg>
                    </div>
                    <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
                    <div @click="selected='Islam'; agama='Islam'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Islam</div>
                    <div @click="selected='Kristen'; agama='Kristen'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Kristen</div>
                    <div @click="selected='Katholik'; agama='Katholik'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Katholik</div>
                    <div @click="selected='Hindu'; agama='Hindu'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Hindu</div>
                    <div @click="selected='Budha'; agama='Budha'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Budha</div>
                    </div>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="mt-8">
            <label class="mb-3 flex items-center gap-2 text-sm font-medium text-gray-800">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M16.6663 8.33268C16.6663 12.4935 12.0505 16.8268 10.5005 18.1652C10.3561 18.2738 10.1803 18.3325 9.99967 18.3325C9.81901 18.3325 9.64324 18.2738 9.49884 18.1652C7.94884 16.8268 3.33301 12.4935 3.33301 8.33268C3.33301 6.56457 4.03539 4.86888 5.28563 3.61864C6.53587 2.36839 8.23156 1.66602 9.99967 1.66602C11.7678 1.66602 13.4635 2.36839 14.7137 3.61864C15.964 4.86888 16.6663 6.56457 16.6663 8.33268Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 10.834C11.3807 10.834 12.5 9.7147 12.5 8.33398C12.5 6.95327 11.3807 5.83398 10 5.83398C8.61929 5.83398 7.5 6.95327 7.5 8.33398C7.5 9.7147 8.61929 10.834 10 10.834Z" stroke="#1447E6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Alamat Lengkap
            </label>
            <label class="mb-2 block text-xs font-normal text-gray-900">Alamat <span class="text-red-600">*</span></label>
            <textarea x-model="alamat" name="address_detail" required rows="3" placeholder="Jalan, RT/RW, Kelurahan" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20 min-h-36.5"></textarea>
            </div>

            {{-- Grid Wilayah --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div x-data="{ open:false, selected:'{{ old('district') ?: 'Pilih Kecamatan' }}' }" class="relative">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Kecamatan <span class="text-red-600">*</span></label>
                    <input type="hidden" name="district" x-model="kecamatan">
                    <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                    <span x-text="selected" :class="selected === 'Pilih Kecamatan' ? 'text-gray-400' : 'text-black'"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/></svg>
                    </div>
                    <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
                        <div @click="selected='Tanjung Karang Pusat'; kecamatan='Tanjung Karang Pusat'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Tanjung Karang Pusat</div>
                        <div @click="selected='Kedaton'; kecamatan='Kedaton'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Kedaton</div>
                    </div>
                </div>

                <div x-data="{ open:false, selected:'{{ old('city') ?: 'Pilih Kabupaten/Kota' }}' }" class="relative">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Kabupaten/Kota <span class="text-red-600">*</span></label>
                    <input type="hidden" name="city" x-model="kabupaten">
                    <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                    <span x-text="selected" :class="selected === 'Pilih Kabupaten/Kota' ? 'text-gray-400' : 'text-black'"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/></svg>
                    </div>
                    <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
                        <div @click="selected='Bandar Lampung'; kabupaten='Bandar Lampung'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Bandar Lampung</div>
                        <div @click="selected='Metro'; kabupaten='Metro'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Metro</div>
                    </div>
                </div>

                <div x-data="{ open:false, selected:'{{ old('province') ?: 'Pilih Provinsi' }}' }" class="relative">
                    <label class="mb-2 block text-xs font-normal text-gray-900">Provinsi <span class="text-red-600">*</span></label>
                    <input type="hidden" name="province" x-model="provinsi">
                    <div @click="open = !open" @click.outside="open = false" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm cursor-pointer flex justify-between items-center focus:border-blue-600">
                    <span x-text="selected" :class="selected === 'Pilih Provinsi' ? 'text-gray-400' : 'text-black'"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.69471 0.293214C9.50718 0.105743 9.25288 0.000427246 8.98771 0.000427246C8.72255 0.000427246 8.46824 0.105743 8.28071 0.293214L4.98771 3.58621L1.69471 0.293214C1.50611 0.111056 1.25351 0.0102615 0.991311 0.0125399C0.729114 0.0148182 0.478302 0.119987 0.292894 0.305395C0.107485 0.490803 0.00231622 0.741616 3.78025e-05 1.00381C-0.00224062 1.26601 0.0985542 1.51861 0.280712 1.70721L4.28071 5.70721C4.46824 5.89468 4.72255 6 4.98771 6C5.25288 6 5.50718 5.89468 5.69471 5.70721L9.69471 1.70721C9.88218 1.51969 9.9875 1.26538 9.9875 1.00021C9.9875 0.735049 9.88218 0.480742 9.69471 0.293214Z" fill="#90A4AE"/></svg>
                    </div>
                    <div x-show="open" x-transition class="absolute z-20 mt-1 w-full bg-white border border-[#CFD8DC] rounded-lg shadow-md overflow-hidden">
                        <div @click="selected='Lampung'; provinsi='Lampung'; open=false" class="px-4 py-2 text-sm hover:bg-blue-200 cursor-pointer">Lampung</div>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-normal text-gray-900">Kode Pos <span class="text-red-600">*</span></label>
                    <input x-model="kode_pos" name="pos_code" required type="text" placeholder="Kode Pos" class="w-full rounded-lg border border-[#CFD8DC] bg-white px-3 py-3 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            {{-- Upload KTP --}}
            <div class="mt-12" x-data="{
              fileName: '',
              fileUrl: '',
              fileChosen: false,
handleFile(e) {
    const file = e.target.files[0];
    if (!file) return;
    const maxSize = 1 * 1024 * 1024;
    if (file.size > maxSize) { alert('Ukuran file maksimal 1 MB'); this.$refs.fileInput.value = null; return; }
    this.fileName = file.name;
    this.$root.fileNameKtp = file.name;
    this.fileChosen = true;
    if (file.type.startsWith('image/')) { this.fileUrl = URL.createObjectURL(file); } else { this.fileUrl = ''; }
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('hiddenFileKtp').files = dt.files;
},
removeFile() { this.fileName = ''; this.$root.fileNameKtp = ''; this.fileUrl = ''; this.fileChosen = false; $refs.fileInput.value = null; document.getElementById('hiddenFileKtp').files = new DataTransfer().files; }
            }">
                <input name="personal_file" type="file" x-ref="fileInput" @change="handleFile" class="hidden" accept=".jpg,.jpeg,.png,.pdf" required>
                <div x-show="!fileChosen" @click="$refs.fileInput.click()" class="mt-2 border-2 border-dashed border-[#CFD8DC] rounded-3xl p-8 flex flex-col items-center justify-center text-center cursor-pointer">
                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none"><path d="M8.75168 20.0004C7.52045 20.0018 6.332 19.5488 5.41402 18.7283C4.49603 17.9078 3.91307 16.7774 3.77682 15.5537C3.64056 14.3301 3.96059 13.0991 4.6756 12.0968C5.3906 11.0944 6.4503 10.3911 7.65168 10.1217C7.30408 8.50052 7.61471 6.80769 8.51524 5.41559C9.41576 4.02348 10.8324 3.04612 12.4536 2.69853C14.0747 2.35093 15.7675 2.66156 17.1596 3.56208C18.5517 4.46261 19.5291 5.87926 19.8767 7.5004H20.0017C21.5516 7.49884 23.0468 8.07325 24.1971 9.11212C25.3473 10.151 26.0706 11.5802 26.2263 13.1223C26.3821 14.6644 25.9593 16.2093 25.04 17.4572C24.1208 18.7051 22.7706 19.567 21.2517 19.8754M18.7517 16.2504L15.0017 12.5004M15.0017 12.5004L11.2517 16.2504M15.0017 12.5004V27.5004" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  <p class="mt-6 text-base font-normal text-[#292D32]">Pilih file KTP (Kartu Tanda Penduduk)</p>
                  <p class="text-base font-normal text-[#A9ACB4] mt-4">Format JPG, PNG, PDF • Maksimal 1 MB</p>
                </div>
                <div x-show="fileChosen" class="rounded-3xl p-6 flex flex-col">
                  <div class="flex flex-col items-start text-center">
                    <template x-if="fileUrl"><img :src="fileUrl" class="w-64 h-auto rounded-lg border shadow-sm object-contain"></template>
                    <template x-if="!fileUrl"><div class="w-20 h-20 flex items-center justify-center bg-white rounded-lg border text-sm text-gray-500">File</div></template>
                    <p class="mt-3 text-sm font-medium text-gray-800" x-text="fileName"></p>
                  </div>
                  <div class="mt-4 flex items-center gap-6">
                    <p class="text-sm text-green-600 font-medium">File berhasil diupload</p>
                    <button type="button" @click="removeFile()" class="cursor-pointer text-sm text-red-500 font-medium hover:underline">Hapus file</button>
                  </div>
                </div>
            </div>

            <div class="mt-14 p-4 md:p-6 border-t border-[#CFD8DC] flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
                <button type="button" class="flex items-center gap-2 rounded-lg bg-gray-100 px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg> Kembali
                </button>
                <button type="button" @click="nextStep(2)" class="flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    Selanjutnya <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg>
                </button>
            </div>
        </div>
      </fieldset>
