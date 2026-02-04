@props(['header', 'description', 'route'])

<div
  x-data="{
    open: false,
    deleteRoute: '{{ $route }}'
  }"
  x-effect="document.body.classList.toggle('overflow-hidden', open)"
  @open-modal-delete.window="open = true"
  @set-delete-route.window="deleteRoute = $event.detail.route"
  @close-modal-delete.window="open = false"
  @keydown.escape.window="open = false"
  x-show="open"
  x-cloak
  style="display: none;"
  class="fixed inset-0 z-[9999] overflow-y-auto"
  id="delete-modal"
>

  {{-- Backdrop --}}
  <div
    class="fixed inset-0 backdrop-blur-[6px] bg-black/10 transition-opacity"
    @click="open = false"
    x-show="open"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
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
      x-transition:leave="ease-in duration-200"
      x-transition:leave-start="opacity-100 transform scale-100"
      x-transition:leave-end="opacity-0 transform scale-90"
    >

      {{-- Close Button --}}
      <button
        @click="open = false"
        type="button"
        class="absolute right-5 top-5 text-gray-400 hover:text-gray-600 transition"
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M1 1L11 11M1 11L11 1" stroke="#212121" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </button>

      {{-- Header --}}
      <h2 class="text-lg font-medium text-black mb-2">
        {{ $header }}
      </h2>

      {{-- Description --}}
      <p class="text-sm font-normal text-[#616161] mb-6">
        {{ $description }}
      </p>

      {{-- Buttons --}}
      <form class="flex justify-end gap-2" :action="deleteRoute" method="POST" id="delete-form">
        @csrf
        @method('DELETE')
        <button
          type="button"
          @click="open = false"
          class="px-4 py-3 text-base font-normal text-[#000] hover:bg-gray-100 rounded-lg transition"
        >
          Batal
        </button>

        <button
          type="submit"
          class="px-4 py-3 bg-[#E53935] text-white rounded-lg text-base font-normal hover:bg-red-600 transition"
        >
          Hapus
        </button>
      </form>

    </div>
  </div>
</div>

{{-- Alpine Cloak --}}
<style>
  [x-cloak] { display: none !important; }
</style>
