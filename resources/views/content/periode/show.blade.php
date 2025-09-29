@extends('app')

@section('content')
    <div class="datatable">
        <div class="card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center gap-6 mb-9">
                    <form class="position-relative" id="search-form">
                        <input type="text" class="form-control search-chat py-2 ps-5" id="search-input"
                            placeholder="Cari Kriteria">
                        <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
                    </form>
                    <a class="fs-6 text-muted" href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top"
                        data-bs-title="Filter list"><i class="ti ti-filter"></i></a>
                </div>
                <h6 class="mb-2">Pilih Kriteria: ({{ $periode->nama_periode }})</h6>

                <!-- Form untuk mengirim data -->
                <form action="{{ route('periode-kriteria-store') }}" method="POST" id="kriteria-form">
                    @csrf
                    <input type="hidden" name="id_periode" value="{{ $periode->id }}">

                    <div class="table-responsive border rounded">
                        <table class="table align-middle text-nowrap mb-0" id="kriteria-table">
                            <thead>
                                <tr>
                                    <th scope="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="checkAll">
                                        </div>
                                    </th>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama Kriteria</th>
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Bobot</th>
                                    <th scope="col">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody id="table-body">
                                @foreach ($kriteria as $index => $item)
                                    <tr class="kriteria-row" data-id="{{ $item->id }}" data-jenis="{{ $item->jenis }}">
                                        <td>
                                            <div class="form-check mb-0">
                                                <input class="form-check-input item-checkbox" type="checkbox"
                                                    name="selected_kriteria[]" value="{{ $item->id }}"
                                                    id="checkbox{{ $item->id }}"
                                                    {{ isset($periodeKriteria[$item->id]) ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                        <td class="row-number">{{ $index + 1 }}</td>

                                        <td class="nama-kriteria">
                                            {{ $item->nama_kriteria }}
                                        </td>
                                        <td class="jenis-kriteria">
                                            {{ ucfirst($item->jenis) }}
                                        </td>
                                        <td class="bobot-kriteria">
                                            <input type="number" class="form-control bobot-input" min="0"
                                                max="100" step="0.01" name="bobot[{{ $item->id }}]"
                                                id="bobot{{ $item->id }}"
                                                value="{{ isset($periodeKriteria[$item->id]) ? $periodeKriteria[$item->id]->bobot : '' }}"
                                                placeholder="0-100"
                                                {{ isset($periodeKriteria[$item->id]) ? '' : 'disabled' }}
                                                oninput="if (parseFloat(this.value) > 100) this.value = 100;">
                                        </td>
                                        <td class="tanggal-kriteria">
                                            {{ \Carbon\Carbon::parse($item->created_at)->format('d F Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex align-items-center justify-content-end py-1">
                            <p class="mb-0 fs-2">Rows per page:</p>
                            <select class="form-select w-auto ms-0 ms-sm-2 me-8 me-sm-4 py-1 pe-7 ps-2 border-0"
                                id="rows-per-page" aria-label="Default select example">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <p class="mb-0 fs-2" id="pagination-info">1–10 of {{ count($kriteria) }}</p>
                            <nav aria-label="pagination">
                                <ul class="pagination justify-content-center mb-0 ms-8 ms-sm-9">
                                    <li class="page-item p-1">
                                        <a class="page-link border-0 rounded-circle text-dark fs-6 round-32 d-flex align-items-center justify-content-center"
                                            href="javascript:void(0)" id="prev-page"><i class="ti ti-chevron-left"></i></a>
                                    </li>
                                    <li class="page-item p-1">
                                        <a class="page-link border-0 rounded-circle text-dark fs-6 round-32 d-flex align-items-center justify-content-center"
                                            href="javascript:void(0)" id="next-page"><i class="ti ti-chevron-right"></i></a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Ringkasan Kriteria -->
                    <div class="mt-4 mb-3 p-3 border rounded bg-light" id="kriteria-summary">
                        <h6 class="fw-bold mb-3">Ringkasan Kriteria:</h6>
                        <div id="jenis-summary" class="d-flex flex-wrap gap-3"></div>
                        <div class="mt-3 pt-2 border-top">
                            <strong>Total Terpilih: <span id="total-selected">0</span></strong>
                        </div>
                        <!-- Menambahkan tampilan total bobot -->
                        <div class="mt-2 pt-2 border-top">
                            <div class="d-flex justify-content-between">
                                <strong>Total Bobot: <span id="total-bobot">0</span>%</strong>
                                <div id="bobot-status" class="badge bg-primary">Bobot harus 100%</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary" id="save-criteria">
                            <span class="spinner-border spinner-border-sm d-none" id="save-spinner" role="status"
                                aria-hidden="true"></span>
                            <span id="save-text">Simpan Kriteria</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cache elemen DOM
            const elements = {
                tableBody: document.getElementById('table-body'),
                searchInput: document.getElementById('search-input'),
                searchForm: document.getElementById('search-form'),
                rowsPerPageSelect: document.getElementById('rows-per-page'),
                paginationInfo: document.getElementById('pagination-info'),
                prevPageBtn: document.getElementById('prev-page'),
                nextPageBtn: document.getElementById('next-page'),
                checkAllBox: document.getElementById('checkAll'),
                jenisSummary: document.getElementById('jenis-summary'),
                totalSelected: document.getElementById('total-selected'),
                totalBobot: document.getElementById('total-bobot'),
                bobotStatus: document.getElementById('bobot-status'),
                kriteriaForm: document.getElementById('kriteria-form'),
                saveButton: document.getElementById('save-criteria'),
                saveSpinner: document.getElementById('save-spinner'),
                saveText: document.getElementById('save-text')
            };

            // Variabel state
            const state = {
                allRows: Array.from(document.querySelectorAll('.kriteria-row')),
                currentPage: 1,
                rowsPerPage: parseInt(elements.rowsPerPageSelect.value),
                checkboxStates: {},
                bobotValues: {},
                filteredRows: [],
                isSubmitting: false,
                inputTimeout: null // Untuk debounce input bobot
            };

            // Inisialisasi status checkbox dan bobot dari data yang sudah ada
            state.allRows.forEach(row => {
                const id = row.getAttribute('data-id');
                const checkbox = row.querySelector('.item-checkbox');
                const bobotInput = row.querySelector('.bobot-input');

                state.checkboxStates[id] = checkbox.checked;
                state.bobotValues[id] = bobotInput.value || '';
            });

            // Fungsi untuk mengurutkan rows berdasarkan status dan bobot
            function sortRowsByPriorityAndWeight(rows) {
                return rows.sort((a, b) => {
                    const idA = a.getAttribute('data-id');
                    const idB = b.getAttribute('data-id');

                    const isCheckedA = state.checkboxStates[idA];
                    const isCheckedB = state.checkboxStates[idB];
                    const bobotA = parseFloat(state.bobotValues[idA] || 0);
                    const bobotB = parseFloat(state.bobotValues[idB] || 0);

                    // Prioritas 1: Kriteria yang dipilih (checked) di atas
                    if (isCheckedA && !isCheckedB) return -1;
                    if (!isCheckedA && isCheckedB) return 1;

                    // Prioritas 2: Jika sama-sama dipilih, urutkan berdasarkan bobot tertinggi
                    if (isCheckedA && isCheckedB) {
                        if (bobotB !== bobotA) return bobotB - bobotA; // Bobot tertinggi di atas
                    }

                    // Prioritas 3: Jika sama-sama tidak dipilih atau bobot sama, urutkan berdasarkan nama
                    const namaA = a.querySelector('.nama-kriteria').textContent.trim().toLowerCase();
                    const namaB = b.querySelector('.nama-kriteria').textContent.trim().toLowerCase();
                    return namaA.localeCompare(namaB);
                });
            }

            // Filter dan tampilkan baris dengan pengurutan otomatis
            function filterAndDisplay(preserveFocus = false) {
                const searchTerm = elements.searchInput.value.toLowerCase();
                let activeElementId = null;

                // Simpan elemen yang sedang fokus jika perlu
                if (preserveFocus && document.activeElement) {
                    if (document.activeElement.classList.contains('bobot-input')) {
                        activeElementId = document.activeElement.id;
                    }
                }

                // Terapkan filter pencarian
                let filteredRows = state.allRows.filter(row => {
                    const namaKriteria = row.querySelector('.nama-kriteria').textContent.trim()
                    .toLowerCase();
                    const jenisKriteria = row.querySelector('.jenis-kriteria').textContent.trim()
                        .toLowerCase();

                    return namaKriteria.includes(searchTerm) || jenisKriteria.includes(searchTerm);
                });

                // Urutkan rows berdasarkan prioritas dan bobot
                filteredRows = sortRowsByPriorityAndWeight(filteredRows);
                state.filteredRows = filteredRows;

                // Kelola pagination
                const start = (state.currentPage - 1) * state.rowsPerPage;
                const end = Math.min(start + state.rowsPerPage, state.filteredRows.length);
                const visibleRows = state.filteredRows.slice(start, end);

                // Kosongkan tbody terlebih dahulu
                elements.tableBody.innerHTML = '';

                // Tampilkan baris yang sudah diurutkan
                visibleRows.forEach((row, i) => {
                    // Clone row untuk menghindari masalah referensi
                    const newRow = row.cloneNode(true);

                    // Update nomor urut
                    newRow.querySelector('.row-number').textContent = start + i + 1;

                    const id = newRow.getAttribute('data-id');
                    const checkbox = newRow.querySelector('.item-checkbox');
                    const bobotInput = newRow.querySelector('.bobot-input');

                    // Restore status checkbox dan bobot
                    if (checkbox && state.checkboxStates[id] !== undefined) {
                        checkbox.checked = state.checkboxStates[id];

                        // Aktifkan/nonaktifkan input bobot berdasarkan checkbox
                        if (bobotInput) {
                            bobotInput.disabled = !checkbox.checked;
                            bobotInput.value = state.bobotValues[id] || '';
                        }
                    }

                    // Tambahkan visual indicator untuk kriteria terpilih
                    if (state.checkboxStates[id]) {
                        newRow.classList.add('table-success');
                        newRow.style.border = '2px solid #198754';
                    } else {
                        newRow.classList.remove('table-success');
                        newRow.style.border = '';
                    }

                    // Append row ke tbody
                    elements.tableBody.appendChild(newRow);
                });

                // Restore fokus jika diperlukan
                if (preserveFocus && activeElementId) {
                    setTimeout(() => {
                        const targetElement = document.getElementById(activeElementId);
                        if (targetElement) {
                            targetElement.focus();
                            // Posisikan cursor di akhir
                            targetElement.setSelectionRange(targetElement.value.length, targetElement.value
                                .length);
                        }
                    }, 0);
                }

                // Perbarui status "Check All" untuk baris yang terlihat
                const visibleCheckboxes = Array.from(elements.tableBody.querySelectorAll('.item-checkbox'));
                elements.checkAllBox.checked = visibleCheckboxes.length > 0 &&
                    visibleCheckboxes.every(cb => cb.checked);

                // Perbarui info pagination
                elements.paginationInfo.textContent = state.filteredRows.length ?
                    `${start + 1}–${end} dari ${state.filteredRows.length}` :
                    '0–0 dari 0';

                // Perbarui kontrol pagination
                elements.prevPageBtn.parentElement.classList.toggle('disabled', state.currentPage <= 1);
                elements.nextPageBtn.parentElement.classList.toggle('disabled', end >= state.filteredRows.length);

                // Perbarui ringkasan
                updateKriteriaSummary();
            }

            // Hitung total bobot
            function calculateTotalBobot() {
                let totalBobot = 0;

                state.allRows.forEach(row => {
                    const id = row.getAttribute('data-id');
                    if (state.checkboxStates[id] && state.bobotValues[id]) {
                        totalBobot += parseFloat(state.bobotValues[id] || 0);
                    }
                });

                return totalBobot;
            }

            // Perbarui ringkasan kriteria
            function updateKriteriaSummary() {
                const jenisCounts = {};
                let totalSelected = 0;

                state.allRows.forEach(row => {
                    const id = row.getAttribute('data-id');
                    const jenisKriteria = row.getAttribute('data-jenis');

                    if (state.checkboxStates[id]) {
                        jenisCounts[jenisKriteria] = (jenisCounts[jenisKriteria] || 0) + 1;
                        totalSelected++;
                    }
                });

                // Perbarui ringkasan jenis
                elements.jenisSummary.innerHTML = '';
                Object.keys(jenisCounts).sort().forEach(jenis => {
                    const badge = document.createElement('div');
                    badge.className = 'badge bg-primary p-2';
                    const jenisCapitalized = jenis.charAt(0).toUpperCase() + jenis.slice(1);
                    badge.innerHTML =
                        `${jenisCapitalized}: <span class="fw-bold">${jenisCounts[jenis]}</span>`;
                    elements.jenisSummary.appendChild(badge);
                });

                // Perbarui total terpilih
                elements.totalSelected.textContent = totalSelected;

                // Perbarui total bobot
                const totalBobot = calculateTotalBobot();
                elements.totalBobot.textContent = totalBobot.toFixed(2);

                // Perbarui status bobot
                if (Math.abs(totalBobot - 100) <= 0.01) {
                    elements.bobotStatus.className = 'badge bg-success';
                    elements.bobotStatus.textContent = 'Valid (100%)';
                    elements.saveButton.disabled = false;
                } else if (totalBobot > 100) {
                    elements.bobotStatus.className = 'badge bg-danger';
                    elements.bobotStatus.textContent = 'Total melebihi 100%';
                    elements.saveButton.disabled = true;
                } else {
                    elements.bobotStatus.className = 'badge bg-primary';
                    elements.bobotStatus.textContent = `Kurang ${(100 - totalBobot).toFixed(2)}%`;
                    elements.saveButton.disabled = true;
                }
            }


            // Penanganan Event
            function handleCheckAllChange() {
                const isChecked = elements.checkAllBox.checked;
                const visibleCheckboxes = Array.from(elements.tableBody.querySelectorAll('.item-checkbox'));

                visibleCheckboxes.forEach(checkbox => {
                    const row = checkbox.closest('tr');
                    const id = row.getAttribute('data-id');
                    const bobotInput = row.querySelector('.bobot-input');

                    checkbox.checked = isChecked;
                    state.checkboxStates[id] = isChecked;

                    if (bobotInput) {
                        bobotInput.disabled = !isChecked;
                        if (!isChecked) {
                            bobotInput.value = '';
                            state.bobotValues[id] = '';
                        }
                    }
                });

                // Refresh tampilan dengan pengurutan baru
                filterAndDisplay();
            }

            // Event delegation untuk checkbox
            function setupTableEventDelegation() {
                elements.tableBody.addEventListener('change', function(e) {
                    if (e.target.classList.contains('item-checkbox')) {
                        const row = e.target.closest('tr');
                        const id = row.getAttribute('data-id');
                        const isChecked = e.target.checked;
                        const bobotInput = row.querySelector('.bobot-input');

                        state.checkboxStates[id] = isChecked;

                        // Aktifkan/nonaktifkan input bobot berdasarkan checkbox
                        if (bobotInput) {
                            bobotInput.disabled = !isChecked;
                            if (!isChecked) {
                                bobotInput.value = '';
                                state.bobotValues[id] = '';
                            }
                        }

                        // Refresh tampilan dengan pengurutan baru
                        filterAndDisplay();
                    }
                });

                // Event delegation untuk input bobot dengan debounce
                elements.tableBody.addEventListener('input', function(e) {
                    if (e.target.classList.contains('bobot-input')) {
                        const row = e.target.closest('tr');
                        const id = row.getAttribute('data-id');
                        const value = e.target.value;

                        // Update state segera untuk input responsif
                        state.bobotValues[id] = value;

                        // Clear timeout sebelumnya
                        if (state.inputTimeout) {
                            clearTimeout(state.inputTimeout);
                        }

                        // Set timeout baru untuk refresh tampilan (debounce)
                        state.inputTimeout = setTimeout(() => {
                            filterAndDisplay(true); // preserve focus
                        }, 500); // 500ms delay

                        // Update ringkasan secara real-time tanpa re-render
                        updateKriteriaSummary();
                    }
                });
            }

            function handleSearch(e) {
                e.preventDefault();
                state.currentPage = 1;
                filterAndDisplay();
            }

            function handleSearchInput() {
                state.currentPage = 1;
                filterAndDisplay();
            }

            function handleRowsPerPageChange() {
                state.rowsPerPage = parseInt(elements.rowsPerPageSelect.value);
                state.currentPage = 1;
                filterAndDisplay();
            }

            function handlePrevPage() {
                if (state.currentPage > 1) {
                    state.currentPage--;
                    filterAndDisplay();
                }
            }

            function handleNextPage() {
                if (state.currentPage * state.rowsPerPage < state.filteredRows.length) {
                    state.currentPage++;
                    filterAndDisplay();
                }
            }

            function handleFormSubmit(e) {
                // Cegah pengiriman ganda
                if (state.isSubmitting) {
                    e.preventDefault();
                    return false;
                }

                // Validasi data sebelum kirim
                let hasError = false;
                let missingBobot = false;
                let anySelected = false;

                state.allRows.forEach(row => {
                    const id = row.getAttribute('data-id');

                    if (state.checkboxStates[id]) {
                        anySelected = true;
                        const bobotValue = state.bobotValues[id];

                        // Validasi nilai bobot
                        if (!bobotValue || isNaN(parseFloat(bobotValue))) {
                            missingBobot = true;
                        }
                    }
                });

                if (!anySelected) {
                    alert('Pilih setidaknya satu kriteria untuk disimpan.');
                    e.preventDefault();
                    return false;
                }

                if (missingBobot) {
                    alert('Semua kriteria yang dipilih harus memiliki bobot. Silakan isi semua nilai bobot.');
                    e.preventDefault();
                    return false;
                }

                // Validasi jumlah bobot harus 100%
                const totalBobot = calculateTotalBobot();
                if (Math.abs(totalBobot - 100) > 0.01) {
                    alert('Total bobot harus 100%. Total saat ini: ' + totalBobot.toFixed(2) + '%');
                    e.preventDefault();
                    return false;
                }

                // Tampilkan loading spinner
                state.isSubmitting = true;
                elements.saveButton.disabled = true;
                elements.saveSpinner.classList.remove('d-none');
                elements.saveText.textContent = 'Menyimpan...';

                return true;
            }

            // Lampirkan event listener
            function setupEventListeners() {
                elements.checkAllBox.addEventListener('change', handleCheckAllChange);
                elements.searchInput.addEventListener('input', handleSearchInput);
                elements.searchForm.addEventListener('submit', handleSearch);
                elements.rowsPerPageSelect.addEventListener('change', handleRowsPerPageChange);
                elements.prevPageBtn.addEventListener('click', handlePrevPage);
                elements.nextPageBtn.addEventListener('click', handleNextPage);
                elements.kriteriaForm.addEventListener('submit', handleFormSubmit);

                // Setup event delegation untuk tabel
                setupTableEventDelegation();
            }

            // Inisialisasi
            setupEventListeners();
            filterAndDisplay(); // Initial display dengan sorting
        });
    </script>
@endsection
