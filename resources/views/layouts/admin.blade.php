<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <title>E-Form Bank Lampung</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/EForm.svg') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-[#f0f0f0]">
    <x-sidebar />

    <!-- Main Content Area - dengan margin-left untuk memberi ruang sidebar -->
    <main class="ml-0 lg:ml-[20rem] min-h-screen px-4 py-2">
        <div>
            @yield('content')
            @stack('modals')
        </div>
    </main>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
class TableManager {
    constructor(config) {
        this.searchInput = document.querySelector(config.searchInput);
        this.container = document.querySelector(config.container);
        this.itemsPerPage = config.itemsPerPage || 5;
        this.currentPage = 1;
        this.isTable = config.type === 'table';
        if (!this.container) return;
        this.items = Array.from(this.container.children);
        this.filteredItems = [...this.items];
        this.init();
    }
    init() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', () => this.handleSearch());
        }
        this.setupPagination();
        this.render();
    }
    handleSearch() {
        const query = this.searchInput.value.toLowerCase().trim();
        this.filteredItems = this.items.filter(item => {
            // Cek apakah ada data-searchable attribute (untuk data dengan resi_number)
            const searchableData = item.getAttribute('data-searchable');
            if (searchableData) {
                return searchableData.includes(query);
            }
            // Fallback ke textContent untuk backward compatibility
            const text = item.textContent.toLowerCase();
            return text.includes(query);
        });
        this.currentPage = 1;
        this.render();
    }
    setupPagination() {
        let paginationContainer = document.querySelector('.pagination-controls');
        if (!paginationContainer) {
            paginationContainer = document.createElement('div');
            paginationContainer.className = 'pagination-controls flex items-center justify-between px-8 py-5 text-sm font-normal text-[#607D8B]';
            if (this.isTable) {
                this.container.closest('.overflow-x-auto')?.parentElement.appendChild(paginationContainer);
            } else {
                this.container.parentElement.appendChild(paginationContainer);
            }
        }
        this.paginationContainer = paginationContainer;
    }
    renderPagination() {
        const totalPages = Math.ceil(this.filteredItems.length / this.itemsPerPage);
        const start = (this.currentPage - 1) * this.itemsPerPage + 1;
        const end = Math.min(this.currentPage * this.itemsPerPage, this.filteredItems.length);
        this.paginationContainer.innerHTML = `
            <p>Menampilkan ${this.filteredItems.length > 0 ? start : 0} sampai ${end} dari ${this.filteredItems.length} data</p>
            <div class="flex items-center gap-3">
                <button class="prev-btn cursor-pointer p-2 border border-[#ECEFF1] rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" ${this.currentPage === 1 ? 'disabled' : ''}>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.7068 5.29279C12.8943 5.48031 12.9996 5.73462 12.9996 5.99979C12.9996 6.26495 12.8943 6.51926 12.7068 6.70679L9.41379 9.99979L12.7068 13.2928C12.8889 13.4814 12.9897 13.734 12.9875 13.9962C12.9852 14.2584 12.88 14.5092 12.6946 14.6946C12.5092 14.88 12.2584 14.9852 11.9962 14.9875C11.734 14.9897 11.4814 14.8889 11.2928 14.7068L7.29279 10.7068C7.10532 10.5193 7 10.265 7 9.99979C7 9.73462 7.10532 9.48031 7.29279 9.29279L11.2928 5.29279C11.4803 5.10532 11.7346 5 11.9998 5C12.265 5 12.5193 5.10532 12.7068 5.29279Z" fill="#607D8B"/>
                    </svg>
                </button>
                <span>Page ${this.currentPage} of ${totalPages || 1}</span>
                <button class="next-btn cursor-pointer p-2 border border-[#ECEFF1] rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" ${this.currentPage === totalPages || totalPages === 0 ? 'disabled' : ''}>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.29279 14.7069C7.10532 14.5194 7 14.2651 7 13.9999C7 13.7348 7.10532 13.4804 7.29279 13.2929L10.5858 9.99992L7.29279 6.70692C7.11063 6.51832 7.00983 6.26571 7.01211 6.00352C7.01439 5.74132 7.11956 5.49051 7.30497 5.3051C7.49038 5.11969 7.74119 5.01452 8.00339 5.01224C8.26558 5.00997 8.51818 5.11076 8.70679 5.29292L12.7068 9.29292C12.8943 9.48045 12.9996 9.73475 12.9996 9.99992C12.9996 10.2651 12.8943 10.5194 12.7068 10.7069L8.70679 14.7069C8.51926 14.8944 8.26495 14.9997 7.99979 14.9997C7.73462 14.9997 7.48031 14.8944 7.29279 14.7069Z" fill="#263238"/>
                    </svg>
                </button>
            </div>
        `;
        this.paginationContainer.querySelector('.prev-btn')?.addEventListener('click', () => {
            if (this.currentPage > 1) {
                this.currentPage--;
                this.render();
            }
        });
        this.paginationContainer.querySelector('.next-btn')?.addEventListener('click', () => {
            const totalPages = Math.ceil(this.filteredItems.length / this.itemsPerPage);
            if (this.currentPage < totalPages) {
                this.currentPage++;
                this.render();
            }
        });
    }
    render() {
        this.items.forEach(item => item.style.display = 'none');
        const start = (this.currentPage - 1) * this.itemsPerPage;
        const end = start + this.itemsPerPage;
        const itemsToShow = this.filteredItems.slice(start, end);
        itemsToShow.forEach(item => item.style.display = '');
        if (this.isTable) {
            itemsToShow.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                // Hanya update nomor jika bukan baris "tidak ada data" (cek apakah ada colspan)
                if (firstCell && !firstCell.hasAttribute('colspan')) {
                    firstCell.textContent = `${start + index + 1}.`;
                }
            });
        }
        this.renderPagination();
        this.showNoDataMessage();
    }
    showNoDataMessage() {
        let noDataRow = this.container.querySelector('.no-data-row');
        if (this.filteredItems.length === 0) {
            if (!noDataRow && this.isTable) {
                const colCount = this.container.querySelector('tr')?.children.length || 7;
                noDataRow = document.createElement('tr');
                noDataRow.className = 'no-data-row';
                noDataRow.innerHTML = `
                    <td colspan="${colCount}" class="text-center py-8 px-4 text-black">
                        Tidak ada data yang ditemukan.
                    </td>
                `;
                this.container.appendChild(noDataRow);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('tbody.divide-y');
    if (tableBody) {
        new TableManager({
            searchInput: 'input[placeholder*="Cari"]',
            container: 'tbody.divide-y',
            type: 'table',
            itemsPerPage: 20
        });
    }
    const complaintGrid = document.getElementById('complaintGrid');
    if (complaintGrid) {
        new TableManager({
            searchInput: '#searchInput',
            container: '#complaintGrid',
            type: 'grid',
            itemsPerPage: 10
        });
    }
});
    </script>
    @stack('scripts')
</body>
</html>
