@extends('app')

@section('content')
    <div class="card shadow-none mb-4">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
            <h4 class="fw-semibold mb-0">Penilaian Penerima Bantuan</h4>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-muted">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('penilaian-index') }}" class="text-muted">Penilaian</a></li>
                    <li class="breadcrumb-item" aria-current="page">Form Penilaian</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">Korong: {{ $korong->nama_korong }} | Periode: {{ $periode->nama_periode }}</h5>

            {{-- Kondisi 1: Kriteria belum ditetapkan --}}
            @if ($periodeKriteria->isEmpty())
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>
                        <strong>Kriteria Belum Ditetapkan!</strong><br>
                        Kriteria belum ditetapkan untuk periode ini. Silakan hubungi Kasi Kesejahteraan untuk mengatur
                        kriteria terlebih dahulu.
                    </div>
                </div>
                <div class="text-center">
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            @endif

            {{-- Kondisi 2: Kandidat belum diajukan --}}
            @if (!$periodeKriteria->isEmpty() && $kandidat->isEmpty())
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        <strong>Kandidat Belum Diajukan!</strong><br>
                        Belum ada kandidat yang diajukan untuk periode ini di korong {{ $korong->nama_korong }}. Silakan
                        ajukan kandidat terlebih dahulu.
                    </div>
                </div>
                <div class="text-center">
                    <a href="javascript:history.back()" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    @if (auth()->user()->role === 'Wali Korong')
                        <a href="{{ route('kandidat-show', [$periode->id]) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Ajukan Kandidat
                        </a>
                    @endif
                </div>
            @endif

            {{-- ss --}}
            @if (!$periodeKriteria->isEmpty() && $kandidat->whereNotIn('status', [2, 0])->isNotEmpty())
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        <strong>Kandidat Belum Diverifikasi oleh Wali Nagari!</strong><br>
                        Belum ada kandidat yang Diverifikasi oleh Wali Nagari untuk periode ini di korong
                        {{ $korong->nama_korong }}. Silakan Hubungi Wali Nagari.
                    </div>
                </div>
            @endif

            {{-- Kondisi 3: Penilaian telah dilakukan semua --}}
            @if (!$periodeKriteria->isEmpty() && !$kandidat->isEmpty() && $kandidatBelumDinilai->isEmpty())
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <div>
                        <strong>Penilaian Selesai!</strong><br>
                        Penilaian telah dilakukan untuk semua kandidat di korong {{ $korong->nama_korong }} pada periode
                        {{ $periode->nama_periode }}.
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5 class="card-title">Total Kandidat</h5>
                                <h3 class="text-primary">{{ $total_kandidat ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-clipboard-check fa-2x text-success mb-2"></i>
                                <h5 class="card-title">Sudah Dinilai</h5>
                                <h3 class="text-success">{{ $total_kandidat_dinilai ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-percent fa-2x text-info mb-2"></i>
                                <h5 class="card-title">Persentase</h5>
                                <h3 class="text-info">100%</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <a href="{{ route('penilaian-index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <a href="{{ route('saw-show', [$periode->id]) }}" class="btn btn-success">
                        <i class="fas fa-arrow-right me-1"></i> Lihat Hasil Penilaian
                    </a>
                </div>
            @endif

            {{-- Kondisi 4: Ada kandidat yang belum dinilai (form penilaian) --}}
            @php
                // Filter hanya kandidat dengan status == 2
                $kandidatBelumDinilaiStatus2 = $kandidatBelumDinilai->where('status', 2)->values();
            @endphp

            @if (!$periodeKriteria->isEmpty() && !$kandidat->isEmpty() && $kandidatBelumDinilaiStatus2->count() > 0)
                <form action="{{ route('penilaian-update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id_periode" value="{{ $periode->id }}">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 10%;">NIK</th>
                                    <th style="width: 25%;">Nama Calon</th>
                                    <th style="width: 20%;">Status</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kandidatBelumDinilaiStatus2 as $index => $item)
                                    @php
                                        $totalKriteria = count($periodeKriteria);
                                        $jumlahTerisi = isset($item->penilaian) ? count($item->penilaian) : 0;
                                        $sudahLengkap = $jumlahTerisi >= $totalKriteria;
                                    @endphp

                                    <!-- Baris utama -->
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $item->warga->nik }}</td>
                                        <td>{{ $item->warga->nama }}</td>
                                        <td id="penilaian-{{ $item->id }}-status">
                                            @if ($sudahLengkap)
                                                <span class="badge bg-success">✅ Penilaian sudah lengkap</span>
                                            @else
                                                <span class="badge bg-warning text-dark">⚠️ Penilaian belum lengkap (<span
                                                        id="jumlah-terisi-{{ $item->id }}">{{ $jumlahTerisi }}</span>/{{ $totalKriteria }})</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary toggle-penilaian-btn"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#penilaian-{{ $item->id }}"
                                                data-kandidat-id="{{ $item->id }}" aria-expanded="false"
                                                aria-controls="penilaian-{{ $item->id }}">
                                                <span class="btn-text">Lihat Penilaian</span>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Baris tersembunyi dengan animasi collapse -->
                                    <tr>
                                        <td colspan="5">
                                            <div id="penilaian-{{ $item->id }}" class="collapse penilaian-collapse">
                                                <div class="p-3 border rounded">
                                                    <div class="row">
                                                        @foreach ($periodeKriteria as $key => $pk)
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fw-semibold">
                                                                    {{ $pk->kriteria->nama_kriteria }} (Bobot:
                                                                    {{ $pk->bobot }})
                                                                </label>
                                                                <select name="id_subkriteria[{{ $item->id }}][]"
                                                                    class="form-select penilaian-select"
                                                                    data-kandidat-id="{{ $item->id }}"
                                                                    data-total-kriteria="{{ $totalKriteria }}" required>
                                                                    <option value="">-- Pilih --</option>
                                                                    @foreach ($pk->kriteria->subkriteria as $sk)
                                                                        <option value="{{ $sk->id }}"
                                                                            {{ isset($item->penilaian[$pk->id]) && $sk->id == $item->penilaian[$pk->id] ? 'selected' : '' }}>
                                                                            {{ $sk->nama_sub }} ({{ $sk->nilai }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('penilaian-index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#confirm-simpan-modal">
                            <i class="fas fa-save me-1"></i> Simpan Semua Penilaian
                        </button>
                    </div>

                    <!-- Modal Konfirmasi -->
                    <div class="modal fade" id="confirm-simpan-modal" tabindex="-1" aria-labelledby="confirmLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title" id="confirmLabel">Konfirmasi Penyimpanan</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Yakin ingin menyimpan semua penilaian?</p>
                                    <p><strong>Perhatian:</strong> Penilaian tidak dapat diubah setelah disimpan.</p>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Ya, Simpan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function untuk update status penilaian
            function updateStatusPenilaian(kandidatId, totalKriteria) {
                const selects = document.querySelectorAll(`select[data-kandidat-id="${kandidatId}"]`);
                let jumlahTerisi = 0;

                selects.forEach(select => {
                    if (select.value && select.value !== '') {
                        jumlahTerisi++;
                    }
                });

                const statusElement = document.getElementById(`penilaian-${kandidatId}-status`);
                const jumlahTerisiElement = document.getElementById(`jumlah-terisi-${kandidatId}`);

                if (jumlahTerisiElement) {
                    jumlahTerisiElement.textContent = jumlahTerisi;
                }

                if (statusElement) {
                    if (jumlahTerisi >= totalKriteria) {
                        statusElement.innerHTML = '<span class="badge bg-success">✅ Penilaian sudah lengkap</span>';
                    } else {
                        statusElement.innerHTML =
                            `<span class="badge bg-warning text-dark">⚠️ Penilaian belum lengkap (<span id="jumlah-terisi-${kandidatId}">${jumlahTerisi}</span>/${totalKriteria})</span>`;
                    }
                }
            }

            // Function untuk mengubah teks tombol
            function updateButtonText(button, isExpanded) {
                const btnText = button.querySelector('.btn-text');
                if (btnText) {
                    btnText.textContent = isExpanded ? 'Tutup Penilaian' : 'Lihat Penilaian';
                }
            }

            // Event listener untuk semua select penilaian
            const penilaianSelects = document.querySelectorAll('.penilaian-select');
            penilaianSelects.forEach(select => {
                select.addEventListener('change', function() {
                    const kandidatId = this.getAttribute('data-kandidat-id');
                    const totalKriteria = parseInt(this.getAttribute('data-total-kriteria'));
                    updateStatusPenilaian(kandidatId, totalKriteria);
                });
            });

            // Event listener untuk tombol toggle penilaian
            const toggleButtons = document.querySelectorAll('.toggle-penilaian-btn');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-bs-target');
                    const currentKandidatId = this.getAttribute('data-kandidat-id');

                    // Tutup semua collapse lainnya
                    const allCollapses = document.querySelectorAll('.penilaian-collapse');
                    const allButtons = document.querySelectorAll('.toggle-penilaian-btn');

                    allCollapses.forEach(collapse => {
                        if (collapse.id !== targetId.replace('#', '')) {
                            const bsCollapse = new bootstrap.Collapse(collapse, {
                                toggle: false
                            });
                            bsCollapse.hide();
                        }
                    });

                    // Update teks semua tombol
                    allButtons.forEach(btn => {
                        if (btn !== this) {
                            updateButtonText(btn, false);
                            btn.setAttribute('aria-expanded', 'false');
                        }
                    });

                    // Handle tombol yang diklik
                    const targetCollapse = document.querySelector(targetId);
                    const isCurrentlyExpanded = this.getAttribute('aria-expanded') === 'true';

                    // Update teks tombol yang diklik
                    updateButtonText(this, !isCurrentlyExpanded);
                });
            });

            // Event listener untuk mendeteksi kapan collapse selesai ditampilkan/disembunyikan
            const allCollapses = document.querySelectorAll('.penilaian-collapse');
            allCollapses.forEach(collapse => {
                collapse.addEventListener('shown.bs.collapse', function() {
                    // Ketika collapse dibuka
                    const relatedButton = document.querySelector(`[data-bs-target="#${this.id}"]`);
                    if (relatedButton) {
                        updateButtonText(relatedButton, true);
                        relatedButton.setAttribute('aria-expanded', 'true');
                    }
                });

                collapse.addEventListener('hidden.bs.collapse', function() {
                    // Ketika collapse ditutup
                    const relatedButton = document.querySelector(`[data-bs-target="#${this.id}"]`);
                    if (relatedButton) {
                        updateButtonText(relatedButton, false);
                        relatedButton.setAttribute('aria-expanded', 'false');
                    }
                });
            });

            // Inisialisasi status saat halaman dimuat
            const kandidatIds = [...new Set(Array.from(penilaianSelects).map(select => select.getAttribute(
                'data-kandidat-id')))];
            kandidatIds.forEach(kandidatId => {
                const firstSelect = document.querySelector(`select[data-kandidat-id="${kandidatId}"]`);
                if (firstSelect) {
                    const totalKriteria = parseInt(firstSelect.getAttribute('data-total-kriteria'));
                    updateStatusPenilaian(kandidatId, totalKriteria);
                }
            });
        });
    </script>
@endsection
