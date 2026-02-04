@extends('layouts.admin')
@section('title', $pageTitle ?? 'Kelola Data | e-Form Bank Lampung')
@section('content')

<div class="px-3 sm:px-4 lg:px-6 py-6 min-h-[calc(100vh-80px)] font-poppins">

    {{-- Breadcrumb --}}
    <x-breadcrumb :links="$breadcrumbs" />

    {{-- Title --}}
    <div class="mb-3">
        <h1 class="text-lg sm:text-xl font-medium text-black">{{ $heading }}</h1>
        <p class="text-sm sm:text-base font-normal text-[#607D8B]">
            {{ $subHeading }}
        </p>
    </div>

    {{-- Add Button (optional) --}}
    @if($showAddButton ?? false)
    <div class="mb-4">
        <a href="{{ $addButton['url'] }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            {{ $addButton['label'] ?? 'Tambah Data' }}
        </a>
    </div>
    @endif

    {{-- Card --}}
    <div class="bg-white border border-[#EEE] shadow-sm rounded-xl">

        {{-- Header Card --}}
        <div class="px-4 sm:px-6 lg:px-8 py-4">
            <h1 class="text-base sm:text-xl font-medium text-black">{{ $title }}</h1>

            {{-- Search --}}
            <div class="relative w-full sm:w-75 mt-5">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2"
                    viewBox="0 0 16 16" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.39961 3.19998C4.6323 3.19998 3.19961 4.63266 3.19961 6.39998C3.19961 8.16726 4.6323 9.59998 6.39961 9.59998C8.16689 9.59998 9.59961 8.16726 9.59961 6.39998C9.59961 4.63266 8.16689 3.19998 6.39961 3.19998ZM1.59961 6.39998C1.59961 3.74901 3.74864 1.59998 6.39961 1.59998C9.05057 1.59998 11.1996 3.74901 11.1996 6.39998C11.1996 7.43664 10.871 8.39654 10.3122 9.18118L14.1653 13.0343C14.4777 13.3467 14.4777 13.8533 14.1653 14.1657C13.8529 14.4781 13.3463 14.4781 13.0339 14.1657L9.18081 10.3125C8.39617 10.8713 7.43627 11.2 6.39961 11.2C3.74864 11.2 1.59961 9.05094 1.59961 6.39998Z"
                        fill="#757575"/>
                </svg>

                <input type="text" id="searchInput"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md text-sm font-normal focus:ring-1 focus:ring-[#155DFC] focus:outline-none"
                    placeholder="{{ $searchPlaceholder ?? 'Cari data...' }}">
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-225">
                <thead>
                    <tr class="text-xs font-semibold text-[#607D8B] border-b border-[#ECEFF1]">
                        {{-- Nomor kolom --}}
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-center w-full">
                                <span>No.</span>
                            </div>
                        </th>

                        {{-- Dynamic headers --}}
                        @foreach($tableHeader as $header)
                        <th class="text-left py-3 px-4">
                            <div class="flex items-center gap-2">
                                <span>{{ $header }}</span>
                            </div>
                        </th>
                        @endforeach

                        {{-- Aksi kolom (optional) --}}
                        @if($showActions ?? true)
                        <th class="text-center py-3 px-2">
                            <div class="flex items-center justify-center w-full">
                                <span>Aksi</span>
                            </div>
                        </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y" id="tableBody">
                    @forelse($datas as $index => $data)
                    @php
                        // Ensure searchable text exists
                        $searchableText = $data['searchable'] ?? strtolower(
                            implode(' ', array_filter(
                                array_map(function($value) {
                                    return is_string($value) || is_numeric($value) ? $value : '';
                                }, $data)
                            ))
                        );
                    @endphp

                    <tr class="border-b-gray-300 text-black text-sm sm:text-md font-normal hover:bg-blue-50 searchable-row"
                        data-searchable="{{ $searchableText }}"
                        data-row-index="{{ $index }}">

                        {{-- Nomor --}}
                        <td class="text-center py-4 px-4 row-number">{{ $index + 1 }}.</td>

                        {{-- Dynamic columns --}}
                        @foreach($tableColumns as $column)
                            <td class="text-{{ $column['align'] ?? 'start' }} py-4 px-4">
                                @if(isset($column['type']))
                                    {{-- Status Badge --}}
                                    @if($column['type'] === 'status')
                                        @include('components.table.status-badge', ['status' => $data[$column['key']] ?? 'unknown'])

                                    {{-- Role Badge --}}
                                    @elseif($column['type'] === 'badge')
                                        <span class="px-3 py-1 rounded-full text-xs font-medium
                                            @if(($data[$column['key']] ?? '') === 'SUPER_ADMIN') bg-purple-100 text-purple-800
                                            @elseif(($data[$column['key']] ?? '') === 'HELPDESK') bg-blue-100 text-blue-800
                                            @elseif(($data[$column['key']] ?? '') === 'FO') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ $data[$column['key']] ?? '-' }}
                                        </span>

                                    {{-- Currency --}}
                                    @elseif($column['type'] === 'currency')
                                        Rp {{ number_format($data[$column['key']] ?? 0, 0, ',', '.') }}

                                    {{-- Date --}}
                                    @elseif($column['type'] === 'date')
                                        {{ isset($data[$column['key']]) && $data[$column['key']] ? \Carbon\Carbon::parse($data[$column['key']])->format('d M Y') : '-' }}

                                    {{-- Boolean Status --}}
                                    @elseif($column['type'] === 'boolean')
                                        @if($data[$column['key']] ?? false)
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Tidak Aktif
                                            </span>
                                        @endif

                                    {{-- Custom Render --}}
                                    @elseif($column['type'] === 'custom' && isset($column['render']))
                                        {!! $column['render']($data) !!}

                                    @else
                                        {{ $data[$column['key']] ?? '-' }}
                                    @endif
                                @else
                                    {{-- Default text display --}}
                                    {{ $data[$column['key']] ?? '-' }}
                                @endif
                            </td>
                        @endforeach

                        {{-- Actions column --}}
                        @if($showActions ?? true)
                        <td class="text-center py-4 px-4">
                            <div class="flex items-center justify-center gap-4">
                                {{-- Delete Button --}}
                                @if(isset($actions['delete']))
                                <button
                                    onclick="event.preventDefault(); openDeleteModal(
                                        '{{ $actions['delete']['route']($data) }}',
                                        '{{ $deleteModal['type'] ?? 'default' }}',
                                        '{{ $data['npp'] ?? '' }}',
                                        '{{ $data['id'] ?? '' }}'
                                    );"
                                    class="text-red-600 hover:text-red-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M8.33203 9.16667V14.1667M11.6654 9.16667V14.1667M3.33203 5.83333H16.6654M15.832 5.83333L15.1095 15.9517C15.0796 16.3722 14.8914 16.7657 14.583 17.053C14.2745 17.3403 14.2686 17.5 13.447 17.5H6.55036C6.12881 17.5 5.72292 17.3403 5.41444 17.053C5.10595 16.7657 4.91779 16.3722 4.88786 15.9517L4.16536 5.83333H15.832ZM12.4987 5.83333V3.33333C12.4987 3.11232 12.4109 2.90036 12.2546 2.74408C12.0983 2.5878 11.8864 2.5 11.6654 2.5H8.33203C8.11102 2.5 7.89906 2.5878 7.74278 2.74408C7.5865 2.90036 7.4987 3.11232 7.4987 3.33333V5.83333H12.4987Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                @endif

                                {{-- Edit/View Button --}}
                                @if(isset($actions['edit']))
                                <a href="{{ $actions['edit']['route']($data) }}"
                                   class="text-green-500 hover:text-green-600"
                                   title="{{ $actions['edit']['title'] ?? 'Edit' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M17.414 2.58606C17.0389 2.21112 16.5303 2.00049 16 2.00049C15.4697 2.00049 14.9611 2.21112 14.586 2.58606L7 10.1721V13.0001H9.828L17.414 5.41406C17.7889 5.03901 17.9996 4.53039 17.9996 4.00006C17.9996 3.46973 17.7889 2.96112 17.414 2.58606Z" fill="currentColor"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.46957 2.21071 4.96086 2.58579 4.58579C2.96086 4.21071 3.46957 4 4 4H8C8.26522 4 8.51957 4.10536 8.70711 4.29289C8.89464 4.48043 9 4.73478 9 5C9 5.26522 8.89464 5.51957 8.70711 5.70711C8.51957 5.89464 8.26522 6 8 6H4V16H14V12C14 11.7348 14.1054 11.4804 14.2929 11.2929C14.4804 11.1054 14.7348 11 15 11C15.2652 11 15.5196 11.1054 15.7071 11.2929C15.8946 11.4804 16 11.7348 16 12V16C16 16.5304 15.7893 17.0391 15.4142 17.4142C15.0391 17.7893 14.5304 18 14 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V6Z" fill="currentColor"/>
                                    </svg>
                                </a>
                                @endif

                                {{-- Custom Actions --}}
                                @if(isset($actions['custom']))
                                    @foreach($actions['custom'] as $customAction)
                                        {!! $customAction['render']($data) !!}
                                    @endforeach
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="{{ count($tableHeader) + 2 }}" class="text-center py-4 px-4 text-gray-500">
                            {{ $emptyMessage ?? 'Tidak ada data.' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- No Results Message --}}
        <div id="noResults" class="hidden px-4 sm:px-6 lg:px-8 py-8 text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="mt-4 text-sm">Tidak ada data yang sesuai dengan pencarian Anda.</p>
        </div>

        {{-- Pagination (optional) --}}
        @if(isset($pagination) && $pagination)
        <div class="px-4 sm:px-6 lg:px-8 py-4 border-t border-[#ECEFF1]">
            {{ $datas->links() }}
        </div>
        @endif

    </div>

</div>

{{-- Default Delete Modal --}}
@if(($showDeleteModal ?? true) && ($deleteModal['type'] ?? 'default') === 'default')
<x-modalDelete
    :header="$deleteModal['header'] ?? 'Hapus Data'"
    :description="$deleteModal['description'] ?? 'Apakah Anda yakin ingin menghapus data ini?'"
    :route="'#'" />
@endif

{{-- Account Delete Modal (with NPP confirmation) --}}
@if(($showDeleteModal ?? true) && ($deleteModal['type'] ?? 'default') === 'account')
<x-modal-delete-account
    accountId="temp-id"
    accountNpp="temp-npp" />
@endif

{{-- Search functionality --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('tableBody');
    const tableRows = document.querySelectorAll('.searchable-row');
    const noResults = document.getElementById('noResults');
    const emptyRow = document.getElementById('emptyRow');

    if (searchInput && tableRows.length > 0) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let visibleCount = 0;

            tableRows.forEach(row => {
                const searchableText = row.getAttribute('data-searchable') || '';

                if (searchableText.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update row numbers
            updateRowNumbers();

            // Show/hide no results message
            if (visibleCount === 0 && searchTerm !== '') {
                if (noResults) noResults.classList.remove('hidden');
                if (emptyRow) emptyRow.style.display = 'none';
            } else {
                if (noResults) noResults.classList.add('hidden');
                if (emptyRow && visibleCount === 0 && searchTerm === '') {
                    emptyRow.style.display = '';
                }
            }
        });
    }

    function updateRowNumbers() {
        let visibleIndex = 1;
        tableRows.forEach(row => {
            if (row.style.display !== 'none') {
                const numberCell = row.querySelector('.row-number');
                if (numberCell) {
                    numberCell.textContent = visibleIndex + '.';
                    visibleIndex++;
                }
            }
        });
    }
});

// Unified Delete Modal Handler
function openDeleteModal(route, type, npp = '', accountId = '') {
    if (type === 'account') {
        // Account delete modal with NPP confirmation
        const accountModal = document.querySelector('[x-data*="correctNpp"]');
        if (accountModal && accountModal.__x) {
            // Update account ID and NPP in the component
            const formElement = accountModal.querySelector('form');
            if (formElement) {
                formElement.action = route;
            }

            // Set the correct NPP
            accountModal.__x.$data.correctNpp = npp;
            accountModal.__x.$data.npp = '';
            accountModal.__x.$data.error = '';

            // Open modal
            window.dispatchEvent(new CustomEvent('open-modal-delete'));
        }
    } else {
        // Default delete modal
        const deleteForm = document.getElementById('delete-form');
        if (deleteForm) {
            deleteForm.action = route;
        }

        // Open modal
        window.dispatchEvent(new CustomEvent('open-modal-delete'));
    }
}

// Legacy support
function setDeleteRoute(route) {
    openDeleteModal(route, 'default');
}
</script>
@endpush
@endsection
