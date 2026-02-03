{{-- File: resources/views/components/modal-edit-account.blade.php --}}

@props(['accountId', 'accountNpp'])

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

<div x-data="{
    open: false,
    npp: '',
    error: '',
    correctNpp: '{{ $accountNpp }}',
    isValid() {
        return this.npp === this.correctNpp;
    },
    validateAndSubmit() {
        if (!this.npp) {
            this.error = 'NPP tidak boleh kosong';
            return false;
        }
        if (!this.isValid()) {
            this.error = 'NPP tidak sesuai. Silakan masukkan NPP yang benar.';
            return false;
        }
        this.error = '';
        return true;
    }
}"
@open-modal-edit.window="open = true; npp = ''; error = ''"
@keydown.escape.window="open = false"
x-show="open"
x-cloak
class="fixed inset-0 z-[9999] overflow-y-auto">

    {{-- Overlay Background --}}
    <div x-show="open"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 transition-opacity"
        @click="open = false">
    </div>

    {{-- Modal Container --}}
    <div class="fixed inset-0 z-[10000] overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            {{-- Modal Panel --}}
            <div x-show="open"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                @click.stop
                class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all w-full max-w-lg">

                <form id="form-confirm-edit-{{ $accountId }}"
                      @submit.prevent="if(validateAndSubmit()) {
                          document.getElementById('hidden_confirm_npp').value = npp;
                          document.getElementById('form-edit-account').submit();
                      }">
                    @csrf

                    {{-- Modal Header & Body --}}
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="sm:flex sm:items-start">
                            {{-- Icon --}}
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>

                            {{-- Content --}}
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg leading-6 font-semibold text-gray-900" id="modal-title">
                                    Konfirmasi Perubahan
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Masukkan NPP Anda untuk mengkonfirmasi perubahan data akun. Pastikan semua data yang diubah sudah benar.
                                    </p>
                                </div>

                                {{-- NPP Confirmation --}}
                                <div class="mt-4">
                                    <label for="confirm_npp_input_{{ $accountId }}" class="block text-sm font-medium text-gray-700 mb-1">
                                        Konfirmasi NPP <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="confirm_npp_input_{{ $accountId }}"
                                        x-model="npp"
                                        @input="error = ''"
                                        @click.stop
                                        required
                                        autocomplete="off"
                                        placeholder="Masukkan NPP untuk konfirmasi"
                                        class="block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 text-sm"
                                        :class="npp && !isValid() ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500'">
                                    <p class="mt-1 text-xs text-gray-500">
                                        Masukkan NPP akun untuk mengonfirmasi perubahan
                                    </p>

                                    {{-- Real-time validation indicator --}}
                                    <div class="mt-2" x-show="npp" x-cloak>
                                        <div x-show="isValid()" class="flex items-center text-green-600 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            NPP sesuai
                                        </div>
                                        <div x-show="!isValid()" class="flex items-center text-red-600 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            NPP tidak sesuai
                                        </div>
                                    </div>
                                </div>

                                {{-- Error Message --}}
                                <div x-show="error" x-cloak class="mt-3 p-2 bg-red-50 rounded-md">
                                    <p class="text-sm text-red-600" x-text="error"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer / Actions --}}
                    <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse gap-3">
                        <button type="submit"
                            :disabled="!isValid()"
                            @click.stop
                            :class="isValid() ? 'bg-gradient-to-br from-[#155DFC] to-[#193CB8] hover:opacity-90 cursor-pointer' : 'bg-gray-400 cursor-not-allowed opacity-50'"
                            class="w-full sm:w-auto inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                            Simpan Perubahan
                        </button>
                        <button type="button"
                            @click.stop="open = false"
                            class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
