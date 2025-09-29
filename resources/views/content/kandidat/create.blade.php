@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data Kandidat Penerima Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Beranda</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Kandidat Penerima Bantuan</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- Kondisi 1: Kriteria belum ditetapkan --}}
    @if ($periodeKriteria->isEmpty())
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <div>
                <strong>Kriteria Belum Ditetapkan!</strong><br>
                Kriteria belum ditetapkan untuk periode ini. Silakan hubungi Kasi Kesejahteraan untuk mengatur kriteria
                terlebih dahulu.
            </div>
        </div>
        <div class="text-center">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    @endif

    @if ($kuotaKorongs->isEmpty())
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <div>
                <strong>Kuota Korong Tidak Tersedia!</strong><br>
                Jika Menurut anda ini adalah sebuah kesalahan silahkan hubungi Wali Nagari.
            </div>
        </div>
        <div class="text-center">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    @endif


    {{-- Kondisi 2: Kriteria sudah ditetapkan --}}
    @if (!$periodeKriteria->isEmpty() && !$kuotaKorongs->isEmpty())
        <div class="datatables">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('kandidat-store') }}">
                                @csrf
                                <div class="row mb-3">
                                    <div class="col-12">
                                        @if (in_array(auth()->user()->role, ['Wali Korong']))
                                            <div class="d-flex justify-content-between align-items-center gap-3 mb-4 mt-3">
                                                <input type="text" class="form-control search-chat" id="search-input"
                                                    placeholder="Cari Warga" style="width: 40%;">
                                                <input type="hidden" name="periode_id" value="{{ $periode->id }}">
                                                <button type="submit" class="btn btn-primary me-3">Simpan</button>
                                            </div>
                                        @endif

                                        <!-- Korong Filter Buttons -->
                                        <div class="mb-4">
                                            <h6 class="mb-2">Korong:</h6>
                                            <div class="d-flex flex-wrap gap-2" id="korong-filters">
                                                @foreach ($warga->pluck('korong.nama_korong')->unique() as $korong)
                                                    <button type="button" class="btn btn-sm btn-outline-primary active"
                                                        data-korong="{{ $korong }}">{{ $korong }}</button>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Combined Kuota and Terpilih Display -->
                                        <div class="mb-4 p-3 border rounded bg-light">
                                            <h6 class="fw-bold mb-3">Status Kuota Per Korong:</h6>
                                            <div class="d-flex flex-wrap gap-3" id="korong-status">
                                                @foreach ($kuotaKorongs as $kuota)
                                                    <div class="badge bg-primary p-2"
                                                        data-korong="{{ $kuota->korong->nama_korong }}">
                                                        {{ $kuota->korong->nama_korong }}:
                                                        <span class="selected-count">0</span>/<span
                                                            class="quota-count">{{ $kuota->jumlah_kuota }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="mt-3 pt-2 border-top">
                                                <strong>Total: <span
                                                        id="total-selected">0</span>/<span>{{ $kuotaKorongs->sum('jumlah_kuota') }}
                                                        Penerima</span></strong>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table
                                                class="table border table-striped table-bordered text-nowrap align-middle">
                                                <thead class="header-item">
                                                    <th>
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input primary"
                                                                id="contact-check-all" />
                                                            <label class="form-check-label" for="contact-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Jenis Kelamin</th>
                                                    <th>Korong</th>
                                                    <th>Alamat</th>
                                                    <th>Telepon</th>
                                                    <th>Aksi</th>
                                                </thead>
                                                <tbody id="table-body">
                                                    @foreach ($warga as $index => $item)
                                                        <tr class="search-items" data-nik="{{ $item->nik }}"
                                                            data-korong="{{ $item->korong->nama_korong }}">
                                                            <td>
                                                                <div class="form-check">
                                                                    <input type="checkbox" name="selected_warga[]"
                                                                        class="form-check-input contact-chkbox primary"
                                                                        id="checkbox{{ $item->nik }}"
                                                                        value="{{ $item->nik }}"
                                                                        {{ in_array($item->nik, $kandidatIds) ? 'checked' : '' }} />
                                                                    <label class="form-check-label"
                                                                        for="checkbox{{ $item->nik }}"></label>
                                                                </div>
                                                            </td>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="ms-3">
                                                                        <div class="user-meta-info">
                                                                            <h6 class="user-name mb-0">{{ $item->nama }}
                                                                            </h6>
                                                                            <span
                                                                                class="user-work fs-3">{{ $item->nik }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ ucfirst($item->jekel) }}</td>
                                                            <td>{{ $item->korong->nama_korong }}</td>
                                                            <td>{{ $item->alamat }}</td>
                                                            <td>{{ $item->telepon }}</td>
                                                            <td>
                                                                <a href="{{ route('warga-show', $item->nik) }}"
                                                                    class="text-primary">
                                                                    <i class="ti ti-eye fs-5"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <div class="d-flex align-items-center justify-content-end py-1">
                                                <p class="mb-0 fs-2">Baris per halaman:</p>
                                                <select class="form-select w-auto ms-2 me-4 py-1 border-0"
                                                    id="rows-per-page">
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                </select>
                                                <p class="mb-0 fs-2" id="pagination-info">1–0 dari 0</p>
                                                <nav aria-label="Navigasi tabel">
                                                    <ul class="pagination justify-content-center mb-0 ms-8">
                                                        <li class="page-item p-1">
                                                            <a class="page-link border-0 rounded-circle text-dark fs-6 d-flex align-items-center justify-content-center"
                                                                href="javascript:void(0)" id="prev-page">
                                                                <i class="ti ti-chevron-left"></i>
                                                            </a>
                                                        </li>
                                                        <li class="page-item p-1">
                                                            <a class="page-link border-0 rounded-circle text-dark fs-6 d-flex align-items-center justify-content-center"
                                                                href="javascript:void(0)" id="next-page">
                                                                <i class="ti ti-chevron-right"></i>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Cache DOM elements & Initialize state
                const tableBody = document.getElementById('table-body');
                const searchInput = document.getElementById('search-input');
                const rowsPerPageSelect = document.getElementById('rows-per-page');
                const paginationInfo = document.getElementById('pagination-info');
                const prevPageBtn = document.getElementById('prev-page');
                const nextPageBtn = document.getElementById('next-page');
                const checkAllBox = document.getElementById('contact-check-all');
                const korongFilters = document.getElementById('korong-filters');
                const korongStatus = document.getElementById('korong-status');
                const totalSelected = document.getElementById('total-selected');

                // State variables
                const state = {
                    allRows: Array.from(tableBody.querySelectorAll('tr')),
                    currentPage: 1,
                    rowsPerPage: parseInt(rowsPerPageSelect.value),
                    selectedKorong: 'semua',
                    checkboxStates: {},
                    korongQuotas: {}
                };

                // Initialize state
                function initializeState() {
                    // Store checkbox states
                    state.allRows.forEach(row => {
                        const nik = row.getAttribute('data-nik');
                        const checkbox = row.querySelector('.contact-chkbox');
                        state.checkboxStates[nik] = checkbox.checked;
                    });

                    // Store quota data
                    document.querySelectorAll('#korong-status .badge').forEach(badge => {
                        const korongName = badge.getAttribute('data-korong');
                        const quotaElem = badge.querySelector('.quota-count');
                        state.korongQuotas[korongName] = parseInt(quotaElem.textContent);
                    });

                    updateKorongStatus();
                }

                // Update korong status badges
                function updateKorongStatus() {
                    const korongCounts = {};
                    let totalCount = 0;

                    // Count selected per korong
                    state.allRows.forEach(row => {
                        const nik = row.getAttribute('data-nik');
                        const korongName = row.getAttribute('data-korong');

                        if (state.checkboxStates[nik]) {
                            korongCounts[korongName] = (korongCounts[korongName] || 0) + 1;
                            totalCount++;
                        }
                    });

                    // Update badges
                    document.querySelectorAll('#korong-status .badge').forEach(badge => {
                        const korongName = badge.getAttribute('data-korong');
                        const countElem = badge.querySelector('.selected-count');
                        const quotaElem = badge.querySelector('.quota-count');
                        const count = korongCounts[korongName] || 0;
                        const quota = parseInt(quotaElem.textContent);

                        countElem.textContent = count;

                        // Update badge color based on selection vs quota
                        badge.className = 'badge p-2 ' +
                            (count > quota ? 'bg-success' :
                                count === quota ? 'bg-warning' : 'bg-danger');
                    });

                    // Update total
                    totalSelected.textContent = totalCount;
                }

                // Filter and display rows
                function filterAndDisplay() {
                    const searchTerm = searchInput.value.toLowerCase();

                    // Apply filters
                    let filteredRows = state.allRows.filter(row => {
                        const matchesSearch = !searchTerm || row.textContent.toLowerCase().includes(searchTerm);
                        const matchesKorong = state.selectedKorong === 'semua' ||
                            row.getAttribute('data-korong') === state.selectedKorong;
                        return matchesSearch && matchesKorong;
                    });

                    // Handle pagination
                    const start = (state.currentPage - 1) * state.rowsPerPage;
                    const end = Math.min(start + state.rowsPerPage, filteredRows.length);
                    const visibleRows = filteredRows.slice(start, end);

                    // Hide all rows first
                    state.allRows.forEach(row => row.style.display = 'none');

                    // Show matching rows
                    visibleRows.forEach((row, i) => {
                        row.style.display = '';
                        row.cells[1].textContent = start + i + 1;

                        // Restore checkbox state
                        const nik = row.getAttribute('data-nik');
                        const checkbox = row.querySelector('.contact-chkbox');
                        checkbox.checked = state.checkboxStates[nik] || false;
                    });

                    // Update "Check All" box status based on visible rows
                    const allChecked = visibleRows.length > 0 &&
                        visibleRows.every(row => {
                            const nik = row.getAttribute('data-nik');
                            return state.checkboxStates[nik];
                        });
                    checkAllBox.checked = allChecked;

                    // Update pagination info
                    paginationInfo.textContent = filteredRows.length ?
                        `${start + 1}–${end} dari ${filteredRows.length}` :
                        '0–0 dari 0';

                    // Update pagination buttons
                    prevPageBtn.classList.toggle('disabled', state.currentPage <= 1);
                    nextPageBtn.classList.toggle('disabled', end >= filteredRows.length);

                    return filteredRows;
                }

                // Event Handlers
                function setupEventListeners() {
                    // Checkbox "Select All" handler
                    checkAllBox.addEventListener('change', () => {
                        const isChecked = checkAllBox.checked;
                        const visibleRows = Array.from(tableBody.querySelectorAll('tr[style=""]'));

                        visibleRows.forEach(row => {
                            const nik = row.getAttribute('data-nik');
                            const checkbox = row.querySelector('.contact-chkbox');
                            checkbox.checked = isChecked;
                            state.checkboxStates[nik] = isChecked;
                        });

                        updateKorongStatus();
                    });

                    // Individual checkbox handler
                    tableBody.addEventListener('change', (e) => {
                        if (e.target.classList.contains('contact-chkbox')) {
                            const row = e.target.closest('tr');
                            const nik = row.getAttribute('data-nik');
                            const korongName = row.getAttribute('data-korong');

                            state.checkboxStates[nik] = e.target.checked;

                            updateKorongStatus();

                            // Update "Check All" status
                            const visibleRows = Array.from(tableBody.querySelectorAll('tr[style=""]'));
                            checkAllBox.checked = visibleRows.length > 0 &&
                                visibleRows.every(row => {
                                    const rowNik = row.getAttribute('data-nik');
                                    return state.checkboxStates[rowNik];
                                });
                        }
                    });

                    // Search handler
                    searchInput.addEventListener('input', () => {
                        state.currentPage = 1;
                        filterAndDisplay();
                    });

                    // Rows per page handler
                    rowsPerPageSelect.addEventListener('change', () => {
                        state.rowsPerPage = parseInt(rowsPerPageSelect.value);
                        state.currentPage = 1;
                        filterAndDisplay();
                    });

                    // Pagination handlers
                    prevPageBtn.addEventListener('click', () => {
                        if (state.currentPage > 1) {
                            state.currentPage--;
                            filterAndDisplay();
                        }
                    });

                    nextPageBtn.addEventListener('click', () => {
                        const filteredRows = filterAndDisplay();
                        if (state.currentPage * state.rowsPerPage < filteredRows.length) {
                            state.currentPage++;
                            filterAndDisplay();
                        }
                    });

                    // Korong filter handler
                    korongFilters.addEventListener('click', (e) => {
                        if (e.target.hasAttribute('data-korong')) {
                            // Update active button
                            korongFilters.querySelectorAll('button').forEach(btn =>
                                btn.classList.remove('active'));
                            e.target.classList.add('active');

                            // Update filter and reset pagination
                            state.selectedKorong = e.target.getAttribute('data-korong');
                            state.currentPage = 1;
                            filterAndDisplay();
                        }
                    });
                }

                // Initialize
                initializeState();
                setupEventListeners();
                filterAndDisplay();
            });
        </script>
    @endif
@endsection
