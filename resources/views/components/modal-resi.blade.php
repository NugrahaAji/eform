<div
  x-data="{open: true}"
  x-effect="document.body.classList.toggle('overflow-hidden', open)"
  @open-modal-detail.window="open = true"
  @close-modal-detail.window="open = false"
  @keydown.escape.window="open = false"
  x-show="open"
  x-cloak
  style="display: none;"
  class="fixed inset-0 z-50 overflow-y-auto"
>
  {{-- Backdrop --}}
  <div
    class="fixed inset-0 backdrop-blur-[6px] transition-opacity"
    @click="open = false"
    x-show="open"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
  ></div>

  {{-- Modal Content --}}
  <div class="flex min-h-[calc(100vh-80px)] items-center justify-center p-4" x-show="open">
    <div
      class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full p-8"
      @click.stop
      x-show="open"
      x-transition:enter="ease-out duration-300"
      x-transition:enter-start="opacity-0 transform scale-90"
      x-transition:enter-end="opacity-100 transform scale-100"
    >

      {{-- Close Button --}}


      {{-- Header --}}
      <div class="flex justify-between mb-2">
        <h2 class="text-lg font-medium text-black">
          Edit Cabang
        </h2>

        <button
            @click="open = false"
            class="cursor-pointer px-5 text-gray-400 hover:text-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
                    <path d="M1 1L10 10M1 10L10 1L1 10Z" stroke="#212121" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
        </button>
      </div>

      {{-- Form --}}

        @csrf

        {{-- Nama Cabang --}}
        <div class="mb-2">
          <label for="office_name" class="block text-sm font-normal text-gray-700 mb-2">
            Nama Cabang <span class="text-red-600">*</span>
          </label>
          <input
            type="text"
            id="office_name"
            name="office_name"
            placeholder="Nama Lengkap"
            required
            class="w-full px-4 py-3 border border-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
          >
        </div>

    </div>
  </div>
</div>

{{-- Alpine.js Required Styles --}}
<style>
  [x-cloak] { display: none !important; }
</style>
