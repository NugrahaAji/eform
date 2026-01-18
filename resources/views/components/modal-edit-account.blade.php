<div 
  x-data="{ open: false }" 
  x-effect="document.body.classList.toggle('overflow-hidden', open)"
  @open-modal-edit.window="open = true"
  @close-modal-edit.window="open = false"
  @keydown.escape.window="open = false"
  x-show="open"
  x-cloak
  style="display: none;"
  class="fixed inset-0 z-50 overflow-y-auto"
>

  {{-- Backdrop --}}
  <div 
    class="fixed inset-0 backdrop-blur-[6px] bg-black/10 transition-opacity"
    @click="open = false"
    x-show="open"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
  ></div>

  {{-- Modal Content --}}
  <div class="flex min-h-[calc(100vh-80px)] items-center justify-center p-4" x-show="open">
    <div 
      class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6"
      @click.stop
      x-show="open"
      x-transition:enter="ease-out duration-300"
      x-transition:enter-start="opacity-0 transform scale-90"
      x-transition:enter-end="opacity-100 transform scale-100"
    >
      
      {{-- Close Button --}}
      <button 
        @click="open = false"
        class="absolute right-5 top-5 text-gray-400 hover:text-gray-600 transition"
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M1 1L11 11M1 11L11 1" stroke="#212121" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </button>

      {{-- Header --}}
      <h2 class="text-lg font-medium text-black mb-2">
        Konfirmasi Pengubahan
      </h2>

      {{-- Description --}}
      <p class="text-sm font-normal text-[#616161] mb-2">
        Untuk konfirmasi Pengubahan data akun pegawai, ketik 
        <span class="text-red-500 font-medium">"198501001"</span> 
        di kotak di bawah ini.
      </p>

      {{-- Input --}}
      <input 
        type="text"
        placeholder="Masukan kode konfirmasi"
        class="w-full p-3 border border-[#E0E0E0] rounded-lg text-sm focus:ring-1 focus:ring-[#155DFC] focus:outline-none mb-6"
      >

      {{-- Buttons --}}
      <div class="flex justify-end gap-2">
        <button 
          type="button"
          @click="open = false"
          class="p-3 text-base font-normal text-[#000] hover:bg-gray-100 rounded-lg transition"
        >
          Batal
        </button>

        <button 
          type="button"
          class="p-3 bg-gradient-to-br from-[#155DFC] to-[#193CB8] text-white rounded-lg text-base font-normal hover:bg-blue-500 transition"
        >
          Simpan
        </button>
      </div>

    </div>
  </div>
</div>

{{-- Alpine Cloak --}}
<style>
  [x-cloak] { display: none !important; }
</style>
