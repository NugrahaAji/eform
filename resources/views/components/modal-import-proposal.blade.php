<div 
  x-data="{open: false}" 
  x-effect="document.body.classList.toggle('overflow-hidden', open)" 
  @open-modal-import.window="open = true" 
  @close-modal-import.window="open = false" 
  @keydown.escape.window="open = false" 
  x-show="open" 
  x-cloak 
  style="display: none;" 
  class="fixed inset-0 z-50 overflow-y-auto"
>

  {{-- Backdrop --}}
  <div 
    class="fixed inset-0 backdrop-blur-[6px] bg-black/20 transition-opacity"
    @click="open = false"
    x-show="open"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
  ></div>

  {{-- Modal Content --}}
  <div class="flex min-h-[calc(100vh-80px)] items-center justify-center p-4" x-show="open">
    <div 
      class="relative bg-white rounded-2xl shadow-md max-w-3xl w-full p-5"
      @click.stop
      x-show="open"
      x-transition:enter="ease-out duration-300"
      x-transition:enter-start="opacity-0 transform scale-90"
      x-transition:enter-end="opacity-100 transform scale-100"
    >

      {{-- Header --}}
      <div class="flex justify-between items-center mb-3">
        <h2 class="text-2xl font-normal text-black">
          Pilih Proposal untuk di Import
        </h2>

        <button 
          @click="open = false" 
          class="text-gray-400 hover:text-gray-600 transition"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M1 1L13 13M1 13L13 1" stroke="#212121" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </button>
      </div>

      {{-- Search --}}
      <div class="mb-11">
        <div class="relative">
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none">
              <path d="M11 11L15 15" stroke="#9E9E9E" stroke-width="2" stroke-linecap="round"/>
              <circle cx="7" cy="7" r="5" stroke="#9E9E9E" stroke-width="2"/>
            </svg>
          </span>

          <input 
            type="text"
            placeholder="Cari nama,email atau NPP"
            class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg text-sm font-normal focus:outline-none focus:ring-2 focus:ring-[#155DFC] transition"
          >
        </div>
      </div>

      {{-- List Proposal --}}
      <div class="space-y-8 max-h-[380px] overflow-y-auto">

        {{-- Card Item --}}
        <div class="border border-gray-300 rounded-lg p-4 hover:border-[#155DFC] cursor-pointer transition">
          <div class="flex justify-between items-start">
            <div>
              <h3 class="tex-lg font-normal text-black mb-2">Ahmad Firmansyah</h3>
              <p class="text-base font-normal text-gray-600">Username : <span class="text-gray-900">A.firman</span></p>
              <p class="text-base font-normal text-gray-600">Email : <span class="text-gray-900">ahmadfirmansyah@gmail.com</span></p>
              <p class="text-base font-normal text-gray-600">Nama Cabang : <span class="text-gray-900">Bank Lampung Pusat</span></p>
            </div>

            <div class="text-base font-normal text-gray-600 text-right">
              <p>Role : <span class="text-gray-900">Customer Service</span></p>
              <p>NPP : <span class="text-gray-900">198501021</span></p>
            </div>
          </div>
        </div>

        {{-- Duplicate dummy items (nanti diganti looping DB) --}}
        <div class="border border-gray-300 rounded-lg p-4 hover:border-[#155DFC] cursor-pointer transition">
          <div class="flex justify-between items-start">
            <div>
              <h3 class="tex-lg font-normal text-black mb-2">Ahmad Firmansyah</h3>
              <p class="text-base font-normal text-gray-600">Username : <span class="text-gray-900">A.firman</span></p>
              <p class="text-base font-normal text-gray-600">Email : <span class="text-gray-900">ahmadfirmansyah@gmail.com</span></p>
              <p class="text-base font-normal text-gray-600">Nama Cabang : <span class="text-gray-900">Bank Lampung Pusat</span></p>
            </div>

            <div class="text-base font-normal text-gray-600 text-right">
              <p>Role : <span class="text-gray-900">Customer Service</span></p>
              <p>NPP : <span class="text-gray-900">198501021</span></p>
            </div>
          </div>
        </div>

        <div class="border border-gray-300 rounded-lg p-4 hover:border-[#155DFC] cursor-pointer transition">
          <div class="flex justify-between items-start">
            <div>
              <h3 class="tex-lg font-normal text-black mb-2">Ahmad Firmansyah</h3>
              <p class="text-base font-normal text-gray-600">Username : <span class="text-gray-900">A.firman</span></p>
              <p class="text-base font-normal text-gray-600">Email : <span class="text-gray-900">ahmadfirmansyah@gmail.com</span></p>
              <p class="text-base font-normal text-gray-600">Nama Cabang : <span class="text-gray-900">Bank Lampung Pusat</span></p>
            </div>

            <div class="text-base font-normal text-gray-600 text-right">
              <p>Role : <span class="text-gray-900">Customer Service</span></p>
              <p>NPP : <span class="text-gray-900">198501021</span></p>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>

{{-- Alpine Required --}}
<style>
  [x-cloak] { display: none !important; }
</style>
