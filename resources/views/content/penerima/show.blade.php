@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body p-4">
            <div class="d-md-flex align-items-center justify-content-between mb-3">
                <h4 class="fw-semibold mb-3 mb-md-0">Data Penerima Bantuan</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Beranda</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Penerima Bantuan</li>
                    </ol>
                </nav>
            </div>

            <form id="filter-form" method="GET" action="{{ route('penerima-bantuan-show', ['id' => $id_periode]) }}">
                <div class="row">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label for="select-periode" class="form-label">Periode</label>
                        <input type="text" class="form-control" name="nama_periode" value="{{ $periode->nama_periode }}"
                            readonly></label>
                    </div>
                    @if (auth()->user()->role !== 'Wali Korong')
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label for="select-korong" class="form-label">Korong</label>
                            <select class="form-select" id="select-korong" name="id_korong" required>
                                <option value="">Pilih Korong</option>
                                @foreach ($korong as $item)
                                    <option value="{{ $item->id }}" {{ $id_korong == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_korong }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                        </div>
                    @endif
                    @if ($isDataSaved && $id_periode && auth()->user()->role !== 'Wali Korong')
                        <div class="col-md-2 d-flex align-items-end dropdown">
                            <button class="btn btn-info dropdown-toggle" type="button" id="dropdownCetak"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-printer me-1"></i>Cetak
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownCetak">
                                @if ($id_korong)
                                    <li>
                                        <a class="dropdown-item" href="#"
                                            onclick="checkAndPrint('{{ $id_periode }}', '{{ $id_korong }}')">
                                            <i class="ti ti-printer me-1"></i>Cetak Korong Ini
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="#"
                                        onclick="checkAndPrint('{{ $id_periode }}', '')">
                                        <i class="ti ti-printer me-1"></i>Cetak Semua Korong
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Hasil Akhir Penerima Bantuan</h5>
                            <div class="d-flex gap-2">
                                @if ($id_periode && $id_korong && $kuotaKorong > 0)
                                    <div class="alert alert-info mb-0 py-2">
                                        <i class="ti ti-info-circle me-1"></i>
                                        <strong>Kuota Korong: {{ $kuotaKorong }} orang</strong>
                                    </div>
                                @endif
                                {{-- Tombol Grafik Visual --}}
                                @if ($id_periode && $id_korong && count($kandidat) > 0 && $isCalculationComplete)
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#chartModal">
                                        <i class="ti ti-chart-bar me-1"></i>Lihat Grafik Visual
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if ($id_periode && $id_korong)
                            @if (!$isCalculationComplete)
                                <div class="alert alert-warning">
                                    <i class="ti ti-alert-triangle me-1"></i>
                                    Metode Perhitungan untuk Periode dan Korong Belum Disimpan oleh Wali Korong.
                                </div>
                            @elseif (count($kandidat) > 0)
                                {{-- Informasi Statistik --}}
                                @if ($kuotaKorong > 0)
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Total Kandidat</h6>
                                                    <h3 class="text-primary">{{ count($kandidat) }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Direkomendasikan</h6>
                                                    <h3 class="text-success">{{ min($kuotaKorong, count($kandidat)) }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Tidak Direkomendasikan</h6>
                                                    <h3 class="text-danger">{{ max(0, count($kandidat) - $kuotaKorong) }}
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table id="tabel-hasil" class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-center" style="width: 50px">No</th>
                                                <th>NIK</th>
                                                <th>Nama Penerima</th>
                                                <th class="text-center">Nilai SAW</th>
                                                <th class="text-center">Nilai TOPSIS</th>
                                                <th class="text-center">Nilai MAUT</th>
                                                <th class="text-center">Nilai Gabungan</th>
                                                <th class="text-center">Peringkat</th>
                                                <th class="text-center">Status Rekomendasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kandidat as $index => $item)
                                                <tr
                                                    class="{{ $item->status_rekomendasi == 'Direkomendasikan' ? 'table-success' : 'table-danger' }}">
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td>{{ $item->warga->nik }}</td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($item->status_rekomendasi == 'Direkomendasikan')
                                                                <i class="ti ti-check-circle text-success me-2"></i>
                                                            @else
                                                                <i class="ti ti-x-circle text-danger me-2"></i>
                                                            @endif
                                                            {{ $item->warga->nama }}
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $item->nilai_saw !== null ? number_format($item->nilai_saw, 4) : '-' }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $item->nilai_topsis !== null ? number_format($item->nilai_topsis, 4) : '-' }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $item->nilai_maut !== null ? number_format($item->nilai_maut, 4) : '-' }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($item->nilai_gabungan !== null)
                                                            <span
                                                                class="badge bg-primary">{{ number_format($item->nilai_gabungan, 4) }}</span>
                                                        @else
                                                            <span class="badge bg-secondary">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-success">{{ $item->ranking }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge {{ $item->badge_class }}">
                                                            {{ $item->status_rekomendasi }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        @if ($isDataSaved)
                                            @if (auth()->user()->role === 'Wali Nagari')
                                                <tfoot>
                                                    <tr class="table-primary">
                                                        <td colspan="3" class="text-center"></td>
                                                        <td colspan="1" class="text-center">
                                                            <strong>
                                                                <a href="{{ route('saw-cetak', ['id_periode' => $id_periode, 'id_korong' => $id_korong]) }}"
                                                                    target="_blank"
                                                                    class="link-offset-2 text-decoration-underline link-underline link-underline-opacity-100">
                                                                    Lampiran
                                                                </a>
                                                            </strong>
                                                        </td>
                                                        <td colspan="1" class="text-center">
                                                            <strong>
                                                                <a href="{{ route('topsis-cetak', ['id_periode' => $id_periode, 'id_korong' => $id_korong]) }}"
                                                                    target="_blank"
                                                                    class="link-offset-2 text-decoration-underline link-underline link-underline-opacity-100">
                                                                    Lampiran
                                                                </a>
                                                            </strong>
                                                        </td>
                                                        <td colspan="1" class="text-center">
                                                            <strong>
                                                                <a href="{{ route('maut-cetak', ['id_periode' => $id_periode, 'id_korong' => $id_korong]) }}"
                                                                    target="_blank"
                                                                    class="link-offset-2 text-decoration-underline link-underline link-underline-opacity-100">
                                                                    Lampiran
                                                                </a>
                                                            </strong>
                                                        </td>
                                                        <td colspan="3" class="text-end"></td>
                                                    </tr>
                                                </tfoot>
                                            @endif
                                        @endif
                                    </table>
                                </div>

                                {{-- Keterangan --}}
                                @if ($kuotaKorong > 0)
                                    <div class="mt-4">
                                        <div class="alert alert-info">
                                            <h6><i class="ti ti-info-circle me-1"></i> Keterangan:</h6>
                                            <ul class="mb-0">
                                                <li>
                                                    <strong>{{ min($kuotaKorong, count($kandidat)) }} orang
                                                        teratas</strong>
                                                    dengan nilai gabungan tertinggi mendapat status
                                                    <span class="badge bg-success">Direkomendasikan</span>
                                                </li>
                                                @if (count($kandidat) > $kuotaKorong)
                                                    <li>
                                                        <strong>{{ count($kandidat) - $kuotaKorong }} orang</strong>
                                                        dengan nilai gabungan terendah mendapat status
                                                        <span class="badge bg-danger">Tidak Direkomendasikan</span>
                                                    </li>
                                                @endif
                                                <li>Kuota korong periode ini adalah <strong>{{ $kuotaKorong }}
                                                        orang</strong></li>
                                            </ul>
                                        </div>
                                    </div>
                                @endif

                                {{-- Tambahkan tombol cetak setelah tombol simpan --}}
                                <div class="mt-4 d-flex gap-2">
                                    {{-- Tombol Simpan (jika data belum tersimpan) --}}
                                    @if (!$isDataSaved)
                                        @if (auth()->user()->role === 'Wali Nagari')
                                            <form action="{{ route('penerima-bantuan-save') }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <input type="hidden" name="id_periode" value="{{ $id_periode }}">
                                                <input type="hidden" name="id_korong" value="{{ $id_korong }}">
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#confirm-simpan-modal">
                                                    <i class="ti ti-device-floppy me-1"></i>Simpan
                                                </button>

                                                {{-- Modal Konfirmasi Simpan --}}
                                                <div id="confirm-simpan-modal" class="modal fade" tabindex="-1"
                                                    aria-labelledby="confirm-simpan-modalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div
                                                                class="modal-header modal-colored-header bg-primary text-white">
                                                                <h4 class="modal-title text-white"
                                                                    id="confirm-simpan-modalLabel">
                                                                    Konfirmasi Penyimpanan
                                                                </h4>
                                                                <button type="button" class="btn-close btn-close-white"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <h5 class="mt-0">Perhatian!</h5>
                                                                <p>
                                                                    Apakah Anda yakin ingin menyimpan Perhitungan Hasil
                                                                    Akhir ini? Penerima Bantuan
                                                                    yang telah memperoleh Hasil Akhir tidak dapat diubah
                                                                    lagi setelah tersimpan.
                                                                </p>
                                                                <p>
                                                                    Pastikan semua penilaian sudah diisi dengan benar
                                                                    sebelum melanjutkan.
                                                                </p>
                                                                @if ($kuotaKorong > 0)
                                                                    <div class="alert alert-warning">
                                                                        <strong>Ringkasan:</strong><br>
                                                                        - Total Kandidat: {{ count($kandidat) }} orang<br>
                                                                        - Kuota Korong: {{ $kuotaKorong }} orang<br>
                                                                        - Direkomendasikan:
                                                                        {{ min($kuotaKorong, count($kandidat)) }} orang<br>
                                                                        - Tidak Direkomendasikan:
                                                                        {{ max(0, count($kandidat) - $kuotaKorong) }} orang
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light"
                                                                    data-bs-dismiss="modal">
                                                                    Batal
                                                                </button>
                                                                <button type="submit" class="btn btn-primary">
                                                                    Ya, Simpan Hasil Akhir
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        @else
                                            <div class="alert alert-warning">
                                                <i class="ti ti-alert-triangle me-1"></i>
                                                Hasil Perhitungan Belum Disimpan
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-success">
                                            <i class="ti ti-check me-1"></i>
                                            Data hasil perhitungan sudah tersimpan
                                        </div>
                                    @endif
                                    @if ($isDataSaved && $id_periode && auth()->user()->role == 'Wali Korong')
                                        <div class="text-center mt-2">
                                            <a href="#"
                                                onclick="checkAndPrint('{{ $id_periode }}', '{{ $id_korong }}')"
                                                class="btn btn-success">
                                                <i class="ti ti-printer me-1"></i>Cetak Laporan
                                            </a>
                                        </div>
                                    @endif

                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Tidak ada data kandidat untuk periode dan korong yang dipilih.
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info">
                                <i class="ti ti-info-circle me-1"></i>
                                Silakan pilih periode dan korong terlebih dahulu untuk menampilkan data.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Grafik Visual - FIXED VERSION --}}
    @if ($id_periode && $id_korong && count($kandidat) > 0 && $isCalculationComplete)
        <div class="modal fade" id="chartModal" tabindex="-1" aria-labelledby="chartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="chartModalLabel">
                            <i class="ti ti-chart-bar me-2"></i>Visualisasi Data Penerima Bantuan
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Statistik Overview -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white text-center">
                                    <div class="card-body">
                                        <h6>Total Kandidat</h6>
                                        <h3>{{ count($kandidat) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white text-center">
                                    <div class="card-body">
                                        <h6>Direkomendasikan</h6>
                                        <h3>{{ min($kuotaKorong, count($kandidat)) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white text-center">
                                    <div class="card-body">
                                        <h6>Tidak Direkomendasikan</h6>
                                        <h3>{{ max(0, count($kandidat) - $kuotaKorong) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white text-center">
                                    <div class="card-body">
                                        <h6>Kuota Korong</h6>
                                        <h3>{{ $kuotaKorong }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Grafik -->
                        <div class="row">
                            <!-- Status Rekomendasi -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-pie me-2"></i>Status Rekomendasi</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="statusChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Perbandingan Metode -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-bar me-2"></i>Rata-rata Nilai per Metode</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="methodChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Distribusi Nilai Gabungan -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-histogram me-2"></i>Distribusi Nilai Gabungan</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="distributionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Top 10 Kandidat -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-trophy me-2"></i>Top 10 Kandidat</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="top10Chart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CHART BARU: Perbandingan Skor Detail per Metode -->
                            <div class="col-12 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-line me-2"></i>Perbandingan Skor Akhir per Metode (Top 15
                                            Kandidat)</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 400px; width: 100%;">
                                            <canvas id="scoreComparisonChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Analisis Metode -->
                        <div class="card bg-light mt-4">
                            <div class="card-body">
                                <h6><i class="ti ti-analyze me-2"></i>Analisis Perbandingan Metode</h6>
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div class="border rounded p-3">
                                            <h6>SAW (Simple Additive Weighting)</h6>
                                            <p class="text-muted small">Rata-rata: <span id="avgSAW">0</span></p>
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" id="sawProgress" style="width: 0%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="border rounded p-3">
                                            <h6>TOPSIS</h6>
                                            <p class="text-muted small">Rata-rata: <span id="avgTOPSIS">0</span></p>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" id="topsisProgress"
                                                    style="width: 0%"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="border rounded p-3">
                                            <h6>MAUT</h6>
                                            <p class="text-muted small">Rata-rata: <span id="avgMAUT">0</span></p>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" id="mautProgress" style="width: 0%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal untuk Input No Surat Single (untuk semua korong dalam periode) --}}
    @if (auth()->user()->role == 'Wali Nagari')
        <div id="modal-no-surat" class="modal fade" tabindex="-1" aria-labelledby="modal-no-surat-label"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header modal-colored-header bg-warning text-white">
                        <h4 class="modal-title text-white" id="modal-no-surat-label">
                            Nomor Surat Periode
                        </h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="ti ti-info-circle me-1"></i>
                            <strong>Informasi:</strong> Nomor Surat yang dimasukkan tidak dapat diubah lagi.
                        </div>
                        <div class="alert alert-warning">
                            <i class="ti ti-alert-triangle me-1"></i>
                            Nomor surat untuk periode ini belum diisi. Silakan masukkan nomor surat terlebih dahulu.
                        </div>
                        <form id="form-no-surat">
                            <div class="mb-3">
                                <label for="no-surat-input" class="form-label">Nomor Surat <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="no-surat-input" name="no_surat" required
                                    placeholder="Contoh: 001/WN/2024" maxlength="50">
                                <input type="hidden" id="periode-id-input" name="id_periode">
                                <div class="form-text">
                                    Nomor surat ini akan digunakan untuk semua korong dalam periode yang sama.
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-warning" onclick="saveNoSurat()">
                            <i class="ti ti-device-floppy me-1"></i>Simpan & Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div id="modal-no-surat" class="modal fade" tabindex="-1" aria-labelledby="modal-no-surat-label"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header modal-colored-header bg-warning text-white">
                        <h4 class="modal-title text-white" id="modal-no-surat-label">
                            Nomor Surat Belum Diatur
                        </h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger">
                            <i class="ti ti-alert-triangle me-1"></i>
                            Nomor surat belum diatur. Silakan hubungi Wali Nagari untuk mengatur nomor surat periode ini.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Include Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Modal Grafik Visual - LENGKAP DENGAN CHART PERBANDINGAN SKOR --}}
    @if ($id_periode && $id_korong && count($kandidat) > 0 && $isCalculationComplete)
        <div class="modal fade" id="chartModal" tabindex="-1" aria-labelledby="chartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="chartModalLabel">
                            <i class="ti ti-chart-bar me-2"></i>Visualisasi Data Penerima Bantuan
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Statistik Overview -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white text-center">
                                    <div class="card-body">
                                        <h6>Total Kandidat</h6>
                                        <h3>{{ count($kandidat) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white text-center">
                                    <div class="card-body">
                                        <h6>Direkomendasikan</h6>
                                        <h3>{{ min($kuotaKorong, count($kandidat)) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white text-center">
                                    <div class="card-body">
                                        <h6>Tidak Direkomendasikan</h6>
                                        <h3>{{ max(0, count($kandidat) - $kuotaKorong) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white text-center">
                                    <div class="card-body">
                                        <h6>Kuota Korong</h6>
                                        <h3>{{ $kuotaKorong }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Grafik -->
                        <div class="row">
                            <!-- Status Rekomendasi -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-pie me-2"></i>Status Rekomendasi</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="statusChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Perbandingan Metode -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-bar me-2"></i>Rata-rata Nilai per Metode</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="methodChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Distribusi Nilai Gabungan -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-histogram me-2"></i>Distribusi Nilai Gabungan</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="distributionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Top 10 Kandidat -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-trophy me-2"></i>Top 10 Kandidat</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 250px; width: 100%;">
                                            <canvas id="top10Chart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CHART BARU: Perbandingan Skor Detail per Metode -->
                            <div class="col-12 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="ti ti-chart-line me-2"></i>Perbandingan Skor Akhir per Metode (Top 15
                                            Kandidat)</h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container"
                                            style="position: relative; height: 400px; width: 100%;">
                                            <canvas id="scoreComparisonChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Analisis Metode -->
                        <div class="card bg-light mt-4">
                            <div class="card-body">
                                <h6><i class="ti ti-analyze me-2"></i>Analisis Perbandingan Metode</h6>
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div class="border rounded p-3">
                                            <h6>SAW (Simple Additive Weighting)</h6>
                                            <p class="text-muted small">Rata-rata: <span id="avgSAW">0</span></p>
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" id="sawProgress" style="width: 0%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="border rounded p-3">
                                            <h6>TOPSIS</h6>
                                            <p class="text-muted small">Rata-rata: <span id="avgTOPSIS">0</span></p>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" id="topsisProgress"
                                                    style="width: 0%"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="border rounded p-3">
                                            <h6>MAUT</h6>
                                            <p class="text-muted small">Rata-rata: <span id="avgMAUT">0</span></p>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" id="mautProgress" style="width: 0%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Include Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Fixed JavaScript for Chart Initialization
        let currentPrintUrl = '';

        // Data untuk grafik dari PHP/Laravel
        @if ($id_periode && $id_korong && count($kandidat) > 0 && $isCalculationComplete)
            const kandidatData = {!! json_encode(
                $kandidat->map(function ($item) {
                    return [
                        'nama' => $item->warga->nama,
                        'saw' => $item->nilai_saw ?? 0,
                        'topsis' => $item->nilai_topsis ?? 0,
                        'maut' => $item->nilai_maut ?? 0,
                        'gabungan' => $item->nilai_gabungan ?? 0,
                        'status' => $item->status_rekomendasi ?? 'Tidak Direkomendasikan',
                    ];
                }),
            ) !!};

            const kuotaKorong = {{ $kuotaKorong }};
            const totalKandidat = {{ count($kandidat) }};

            console.log('Kandidat Data:', kandidatData); // Debug log

            // Initialize charts when modal is shown
            document.getElementById('chartModal').addEventListener('shown.bs.modal', function() {
                console.log('Modal shown, initializing charts...'); // Debug log
                // Add small delay to ensure DOM is ready
                setTimeout(function() {
                    initCharts();
                }, 100);
            });

            function initCharts() {
                try {
                    console.log('Starting chart initialization...'); // Debug log

                    // Clear any existing charts first
                    Chart.getChart('statusChart')?.destroy();
                    Chart.getChart('methodChart')?.destroy();
                    Chart.getChart('distributionChart')?.destroy();
                    Chart.getChart('top10Chart')?.destroy();
                    Chart.getChart('scoreComparisonChart')?.destroy();

                    // 1. Status Rekomendasi Chart (Pie Chart)
                    initStatusChart();

                    // 2. Method Comparison Chart (Bar Chart)
                    initMethodChart();

                    // 3. Distribution Chart (Histogram)
                    initDistributionChart();

                    // 4. Top 10 Chart (Horizontal Bar)
                    initTop10Chart();

                    // 5. Score Comparison Chart (Line Chart) - FIXED VERSION
                    initScoreComparisonChart();

                } catch (error) {
                    console.error('Error initializing charts:', error);
                }
            }

            function initStatusChart() {
                const statusCtx = document.getElementById('statusChart');
                if (!statusCtx) {
                    console.error('Status chart canvas not found');
                    return;
                }

                const ctx = statusCtx.getContext('2d');
                const direkomendasikan = Math.min(kuotaKorong, totalKandidat);
                const tidakDirekomendasikan = Math.max(0, totalKandidat - kuotaKorong);

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Direkomendasikan', 'Tidak Direkomendasikan'],
                        datasets: [{
                            data: [direkomendasikan, tidakDirekomendasikan],
                            backgroundColor: ['#28a745', '#dc3545'],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            function initMethodChart() {
                const methodCtx = document.getElementById('methodChart');
                if (!methodCtx) {
                    console.error('Method chart canvas not found');
                    return;
                }

                const ctx = methodCtx.getContext('2d');
                const avgSAW = kandidatData.reduce((sum, item) => sum + parseFloat(item.saw || 0), 0) / kandidatData.length;
                const avgTOPSIS = kandidatData.reduce((sum, item) => sum + parseFloat(item.topsis || 0), 0) / kandidatData
                    .length;
                const avgMAUT = kandidatData.reduce((sum, item) => sum + parseFloat(item.maut || 0), 0) / kandidatData
                    .length;

                // Update text displays
                const avgSAWElement = document.getElementById('avgSAW');
                const avgTOPSISElement = document.getElementById('avgTOPSIS');
                const avgMAUTElement = document.getElementById('avgMAUT');

                if (avgSAWElement) avgSAWElement.textContent = avgSAW.toFixed(4);
                if (avgTOPSISElement) avgTOPSISElement.textContent = avgTOPSIS.toFixed(4);
                if (avgMAUTElement) avgMAUTElement.textContent = avgMAUT.toFixed(4);

                // Update progress bars
                const sawProgress = document.getElementById('sawProgress');
                const topsisProgress = document.getElementById('topsisProgress');
                const mautProgress = document.getElementById('mautProgress');

                if (sawProgress) sawProgress.style.width = (avgSAW * 100) + '%';
                if (topsisProgress) topsisProgress.style.width = (avgTOPSIS * 100) + '%';
                if (mautProgress) mautProgress.style.width = (avgMAUT * 100) + '%';

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['SAW', 'TOPSIS', 'MAUT'],
                        datasets: [{
                            label: 'Rata-rata Nilai',
                            data: [avgSAW, avgTOPSIS, avgMAUT],
                            backgroundColor: ['#007bff', '#28a745', '#ffc107'],
                            borderColor: ['#0056b3', '#1e7e34', '#d39e00'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 1
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            function initDistributionChart() {
                const distributionCtx = document.getElementById('distributionChart');
                if (!distributionCtx) {
                    console.error('Distribution chart canvas not found');
                    return;
                }

                const ctx = distributionCtx.getContext('2d');

                // Create bins for histogram
                const bins = [0, 0.2, 0.4, 0.6, 0.8, 1.0];
                const binCounts = new Array(bins.length - 1).fill(0);

                kandidatData.forEach(item => {
                    const value = parseFloat(item.gabungan || 0);
                    for (let i = 0; i < bins.length - 1; i++) {
                        if (value >= bins[i] && value < bins[i + 1]) {
                            binCounts[i]++;
                            break;
                        }
                    }
                });

                const binLabels = bins.slice(0, -1).map((bin, i) =>
                    `${bin.toFixed(1)} - ${bins[i + 1].toFixed(1)}`
                );

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: binLabels,
                        datasets: [{
                            label: 'Jumlah Kandidat',
                            data: binCounts,
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            function initTop10Chart() {
                const top10Ctx = document.getElementById('top10Chart');
                if (!top10Ctx) {
                    console.error('Top 10 chart canvas not found');
                    return;
                }

                const ctx = top10Ctx.getContext('2d');
                const top10Data = kandidatData.slice(0, 10);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: top10Data.map((item, index) =>
                            `${index + 1}. ${item.nama.substring(0, 15)}${item.nama.length > 15 ? '...' : ''}`),
                        datasets: [{
                            label: 'Nilai Gabungan',
                            data: top10Data.map(item => parseFloat(item.gabungan || 0)),
                            backgroundColor: top10Data.map((item, index) =>
                                index < kuotaKorong ? '#28a745' : '#dc3545'
                            ),
                            borderColor: top10Data.map((item, index) =>
                                index < kuotaKorong ? '#1e7e34' : '#a71e2a'
                            ),
                            borderWidth: 2
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 1
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            function initScoreComparisonChart() {
                console.log('Initializing score comparison chart...'); // Debug log

                const scoreCtx = document.getElementById('scoreComparisonChart');
                if (!scoreCtx) {
                    console.error('Score comparison chart canvas not found');
                    return;
                }

                const ctx = scoreCtx.getContext('2d');

                // Validate data
                if (!kandidatData || kandidatData.length === 0) {
                    console.error('No kandidat data available for score comparison chart');
                    return;
                }

                const top15Data = kandidatData.slice(0, Math.min(15, kandidatData.length));
                console.log('Top 15 Data for score chart:', top15Data); // Debug log

                // Prepare data with proper validation
                const labels = top15Data.map((item, index) => {
                    const nama = item.nama || 'N/A';
                    return `${index + 1}. ${nama.substring(0, 10)}${nama.length > 10 ? '...' : ''}`;
                });

                const sawScores = top15Data.map(item => {
                    const score = parseFloat(item.saw || 0);
                    return isNaN(score) ? 0 : score;
                });

                const topsisScores = top15Data.map(item => {
                    const score = parseFloat(item.topsis || 0);
                    return isNaN(score) ? 0 : score;
                });

                const mautScores = top15Data.map(item => {
                    const score = parseFloat(item.maut || 0);
                    return isNaN(score) ? 0 : score;
                });

                const finalScores = top15Data.map(item => {
                    const score = parseFloat(item.gabungan || 0);
                    return isNaN(score) ? 0 : score;
                });

                console.log('Chart data prepared:', {
                    labels,
                    sawScores,
                    topsisScores,
                    mautScores,
                    finalScores
                }); // Debug log

                try {
                    const chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                    label: 'SAW',
                                    data: sawScores,
                                    borderColor: '#007bff',
                                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                                    borderWidth: 2,
                                    fill: false,
                                    tension: 0.1,
                                    pointRadius: 4,
                                    pointHoverRadius: 6
                                },
                                {
                                    label: 'TOPSIS',
                                    data: topsisScores,
                                    borderColor: '#28a745',
                                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                    borderWidth: 2,
                                    fill: false,
                                    tension: 0.1,
                                    pointRadius: 4,
                                    pointHoverRadius: 6
                                },
                                {
                                    label: 'MAUT',
                                    data: mautScores,
                                    borderColor: '#ffc107',
                                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                                    borderWidth: 2,
                                    fill: false,
                                    tension: 0.1,
                                    pointRadius: 4,
                                    pointHoverRadius: 6
                                },
                                {
                                    label: 'Skor Gabungan',
                                    data: finalScores,
                                    borderColor: '#dc3545',
                                    backgroundColor: 'rgba(220, 53, 69, 0.2)',
                                    borderWidth: 3,
                                    fill: true,
                                    tension: 0.1,
                                    pointRadius: 5,
                                    pointHoverRadius: 8,
                                    pointStyle: 'circle'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 1,
                                    title: {
                                        display: true,
                                        text: 'Nilai Skor'
                                    },
                                    ticks: {
                                        callback: function(value) {
                                            return value.toFixed(2);
                                        }
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Peringkat Kandidat'
                                    },
                                    ticks: {
                                        maxRotation: 45,
                                        minRotation: 45
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 20
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0,0,0,0.8)',
                                    titleColor: '#fff',
                                    bodyColor: '#fff',
                                    callbacks: {
                                        title: function(context) {
                                            const index = context[0].dataIndex;
                                            return `${index + 1}. ${top15Data[index].nama}`;
                                        },
                                        label: function(context) {
                                            const methodName = context.dataset.label;
                                            const value = context.parsed.y.toFixed(4);
                                            return `${methodName}: ${value}`;
                                        },
                                        afterBody: function(context) {
                                            const index = context[0].dataIndex;
                                            const item = top15Data[index];
                                            return [
                                                '',
                                                `Status: ${item.status}`,
                                                `Peringkat: ${index + 1}`
                                            ];
                                        }
                                    }
                                }
                            }
                        }
                    });

                    console.log('Score comparison chart created successfully:', chart); // Debug log

                } catch (error) {
                    console.error('Error creating score comparison chart:', error);
                }
            }
        @endif

        // Fungsi untuk print/cetak dokumen
        function checkAndPrint(id_periode, id_korong) {
            // Show loading
            showLoading();

            $.ajax({
                url: '{{ route('check-no-surat') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id_periode: id_periode,
                    id_korong: id_korong
                },
                success: function(response) {
                    hideLoading();

                    if (response.status === 'complete') {
                        // Langsung cetak jika sudah lengkap
                        if (id_korong) {
                            window.open('{{ route('penerima-bantuan-cetak') }}?id_periode=' + id_periode +
                                '&id_korong=' + id_korong, '_blank');
                        } else {
                            window.open('{{ route('penerima-bantuan-cetak') }}?id_periode=' + id_periode,
                                '_blank');
                        }
                    } else if (response.status === 'empty' || response.status === 'incomplete') {
                        // Show modal untuk input nomor surat
                        showNoSuratModal(id_periode, id_korong);
                    } else {
                        showError('Data arsip belum tersedia');
                    }
                },
                error: function(xhr) {
                    hideLoading();
                    showError('Terjadi kesalahan saat memeriksa data');
                }
            });
        }

        function showNoSuratModal(id_periode, id_korong) {
            $('#periode-id-input').val(id_periode);
            $('#no-surat-input').val('');

            // Set URL untuk cetak setelah simpan
            if (id_korong) {
                currentPrintUrl = '{{ route('penerima-bantuan-cetak') }}?id_periode=' + id_periode + '&id_korong=' +
                    id_korong;
            } else {
                currentPrintUrl = '{{ route('penerima-bantuan-cetak') }}?id_periode=' + id_periode;
            }

            $('#modal-no-surat').modal('show');
        }

        function saveNoSurat() {
            let formData = $('#form-no-surat').serialize();
            formData += '&_token={{ csrf_token() }}';

            // Validasi input
            let noSurat = $('#no-surat-input').val().trim();
            if (!noSurat) {
                showError('Nomor surat tidak boleh kosong');
                return;
            }

            showLoading();

            $.ajax({
                url: '{{ route('update-no-surat') }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    hideLoading();

                    if (response.status === 'success') {
                        $('#modal-no-surat').modal('hide');
                        showSuccess(response.message);

                        // Delay sebentar untuk memastikan modal tertutup, lalu cetak
                        setTimeout(function() {
                            window.open(currentPrintUrl, '_blank');
                        }, 500);
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr) {
                    hideLoading();
                    let errorMessage = 'Gagal menyimpan nomor surat';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors)[0][0];
                    }

                    showError(errorMessage);
                }
            });
        }

        function showLoading() {
            // Tambahkan loading spinner atau indikator
            if (!$('#loading-overlay').length) {
                $('body').append(`
                <div id="loading-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                     background: rgba(0,0,0,0.5); z-index: 9999; display: flex; justify-content: center; align-items: center;">
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `);
            }
        }

        function hideLoading() {
            $('#loading-overlay').remove();
        }

        function showError(message) {
            // Gunakan toast notification atau alert
            if (typeof toastr !== 'undefined') {
                toastr.error(message);
            } else {
                alert('Error: ' + message);
            }
        }

        function showSuccess(message) {
            // Gunakan toast notification atau alert
            if (typeof toastr !== 'undefined') {
                toastr.success(message);
            } else {
                alert('Success: ' + message);
            }
        }

        // Reset form ketika modal ditutup
        $('#modal-no-surat').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset();
        });

        // Validasi form sebelum submit
        $('#form-no-surat').on('submit', function(e) {
            e.preventDefault();
            saveNoSurat();
        });

        // Auto focus pada input ketika modal dibuka
        $('#modal-no-surat').on('shown.bs.modal', function() {
            $('#no-surat-input').focus();
        });
    </script>
@endsection
