@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body p-4">
            <div class="d-md-flex align-items-center justify-content-between mb-3">
                <h4 class="fw-semibold mb-3 mb-md-0">Data Penilaian Metode TOPSIS</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Beranda</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Metode TOPSIS</li>
                    </ol>
                </nav>
            </div>

            <form id="filter-form" method="GET" action="{{ route('topsis-show', ['id' => $id_periode]) }}">
                <div class="row">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label for="select-periode" class="form-label">Periode</label>
                        <input type="text" class="form-control" name="nama_periode" value="{{$periode->nama_periode }}" readonly>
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

                    @if ($isDataSaved)
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('topsis-cetak', ['id_periode' => $id_periode, 'id_korong' => $id_korong]) }}"
                                class="btn btn-success" target="_blank">
                                <i class="ti ti-printer me-1"></i>Cetak Hasil
                            </a>
                        </div>
                        @if(auth()->user()->role == 'Wali Korong')
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <a href="{{ route('maut-show', [$periode->id]) }}" class="btn btn-primary">
                                <i class="fas fa-arrow-right me-1"></i> Lihat Hasil Penilaian MAUT
                            </a>
                        </div>
                        @endif
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Matriks Keputusan Awal -->
    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Matriks Keputusan Awal</h5>
                        </div>

                        @if ($id_periode && $id_korong)
                            @if ($isPenilaianKosong)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Penilaian Kandidat belum dilakukan untuk periode dan korong yang dipilih.
                                </div>
                            @elseif (count($kandidat) > 0)
                                <div class="table-responsive">
                                    <table id="tabel-penilaian"
                                        class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle" style="width: 50px">No
                                                </th>
                                                <th rowspan="2" class="align-middle">NIK</th>
                                                <th rowspan="2" class="align-middle">Nama Penerima</th>
                                                <th colspan="{{ count($kriteria) }}" class="text-center">Kriteria</th>
                                            </tr>
                                            <tr>
                                                @foreach ($kriteria as $item)
                                                    <th class="text-center">{{ $item->nama_kriteria }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kandidat as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->warga->nik }}</td>
                                                    <td>{{ $item->warga->nama }}</td>
                                                    @foreach ($kriteria as $key => $kr)
                                                        <td class="text-center">
                                                            @if (isset($item->penilaian[$key]))
                                                                @foreach ($kr->subkriteria as $sk)
                                                                    @if ($sk->id == $item->penilaian[$key]->id_subkriteria)
                                                                        {{ $sk->nilai }}
                                                                    @endif
                                                                @endforeach
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-primary">
                                                <td colspan="3" class="text-end"><strong>Bobot (W)</strong></td>
                                                @foreach ($kriteria as $kr)
                                                    <td class="text-center"><strong>{{ $kr->bobot }}</strong></td>
                                                @endforeach
                                            </tr>
                                            <tr class="table-info">
                                                <td colspan="3" class="text-end"><strong>Jenis Kriteria</strong></td>
                                                @foreach ($kriteria as $kr)
                                                    <td class="text-center"><strong>{{ ucfirst($kr->jenis) }}</strong></td>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <div class="mt-3">
                                        <p><strong>Keterangan:</strong></p>
                                        <ul>
                                            @foreach ($kriteria as $kr)
                                                <li><strong>{{ $kr->kode_kriteria }} - {{ $kr->nama_kriteria }}</strong>-
                                                    @if ($kr->jenis == 'benefit')
                                                        Semakin banyak semakin diprioritaskan ({{ ucfirst($kr->jenis) }})
                                                    @elseif ($kr->jenis == 'cost')
                                                        Semakin sedikit semakin diprioritaskan ({{ ucfirst($kr->jenis) }})
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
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

    <!-- Matriks Keputusan Ternormalisasi -->
    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Matriks Keputusan Ternormalisasi</h5>
                        </div>
                        <div class="alert alert-info">
                            <strong>Rumus Normalisasi TOPSIS:</strong><br>
                            r<sub>ij</sub> = x<sub>ij</sub> / √(Σ x<sub>ij</sub>²)
                        </div>

                        @if ($id_periode && $id_korong)
                            @if ($isPenilaianKosong)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Penilaian Kandidat belum dilakukan untuk periode dan korong yang dipilih.
                                </div>
                            @elseif (count($kandidat) > 0)
                                <div class="table-responsive">
                                    <table id="tabel-normalisasi"
                                        class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle" style="width: 50px">No
                                                </th>
                                                <th rowspan="2" class="align-middle">NIK</th>
                                                <th rowspan="2" class="align-middle">Nama Penerima</th>
                                                <th colspan="{{ count($kriteria) }}" class="text-center">Kriteria</th>
                                            </tr>
                                            <tr>
                                                @foreach ($kriteria as $item)
                                                    <th class="text-center">{{ $item->nama_kriteria }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kandidat as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->warga->nik }}</td>
                                                    <td>{{ $item->warga->nama }}</td>
                                                    @foreach ($kriteria as $key => $kr)
                                                        <td class="text-center">
                                                            @if (isset($normalisasi[$item->id][$kr->id]))
                                                                {{ number_format($normalisasi[$item->id][$kr->id], 4) }}
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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

    <!-- Matriks Keputusan Ternormalisasi Terbobot -->
    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Matriks Keputusan Ternormalisasi Terbobot</h5>
                        </div>
                        <div class="alert alert-info">
                            <strong>Rumus Normalisasi Terbobot:</strong><br>
                            y<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub>
                        </div>

                        @if ($id_periode && $id_korong)
                            @if ($isPenilaianKosong)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Penilaian Kandidat belum dilakukan untuk periode dan korong yang dipilih.
                                </div>
                            @elseif (count($kandidat) > 0)
                                <div class="table-responsive">
                                    <table id="tabel-normalisasi-terbobot"
                                        class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle" style="width: 50px">
                                                    No
                                                </th>
                                                <th rowspan="2" class="align-middle">NIK</th>
                                                <th rowspan="2" class="align-middle">Nama Penerima</th>
                                                <th colspan="{{ count($kriteria) }}" class="text-center">Kriteria</th>
                                            </tr>
                                            <tr>
                                                @foreach ($kriteria as $item)
                                                    <th class="text-center">{{ $item->nama_kriteria }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kandidat as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->warga->nik }}</td>
                                                    <td>{{ $item->warga->nama }}</td>
                                                    @foreach ($kriteria as $kr)
                                                        <td class="text-center">
                                                            @if (isset($terbobot[$item->id][$kr->id]))
                                                                {{ number_format($terbobot[$item->id][$kr->id], 4) }}
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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

    <!-- Solusi Ideal Positif dan Negatif -->
    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Solusi Ideal Positif (A+) dan Negatif (A-)</h5>
                        </div>
                        <div class="alert alert-info">
                            <strong>Rumus Solusi Ideal:</strong><br>
                            - A+ = (y<sub>1</sub>+, y<sub>2</sub>+, ..., y<sub>n</sub>+) di mana:<br>
                            y<sub>j</sub>+ = max(y<sub>ij</sub>) jika j adalah atribut benefit<br>
                            y<sub>j</sub>+ = min(y<sub>ij</sub>) jika j adalah atribut cost<br>
                            <br>
                            - A- = (y<sub>1</sub>-, y<sub>2</sub>-, ..., y<sub>n</sub>-) di mana:<br>
                            y<sub>j</sub>- = min(y<sub>ij</sub>) jika j adalah atribut benefit<br>
                            y<sub>j</sub>- = max(y<sub>ij</sub>) jika j adalah atribut cost
                        </div>

                        @if ($id_periode && $id_korong)
                            @if ($isPenilaianKosong)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Penilaian Kandidat belum dilakukan untuk periode dan korong yang dipilih.
                                </div>
                            @elseif (count($kandidat) > 0)
                                <div class="table-responsive">
                                    <table id="tabel-solusi-ideal"
                                        class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="align-middle">Solusi Ideal</th>
                                                @foreach ($kriteria as $item)
                                                    <th class="text-center">{{ $item->nama_kriteria }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-success">
                                                <td><strong>Solusi Ideal Positif (A+)</strong></td>
                                                @foreach ($kriteria as $kr)
                                                    <td class="text-center">
                                                        @if (isset($solusiIdealPositif[$kr->id]))
                                                            {{ number_format($solusiIdealPositif[$kr->id], 4) }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr class="table-danger">
                                                <td><strong>Solusi Ideal Negatif (A-)</strong></td>
                                                @foreach ($kriteria as $kr)
                                                    <td class="text-center">
                                                        @if (isset($solusiIdealNegatif[$kr->id]))
                                                            {{ number_format($solusiIdealNegatif[$kr->id], 4) }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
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

    <!-- Jarak Alternatif -->
    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Jarak Alternatif dengan Solusi Ideal</h5>
                        </div>
                        <div class="alert alert-info">
                            <strong>Rumus Jarak:</strong><br>
                            - D<sub>i</sub>+ = √(Σ (y<sub>ij</sub> - y<sub>j</sub>+)²) = Jarak ke solusi ideal positif<br>
                            - D<sub>i</sub>- = √(Σ (y<sub>ij</sub> - y<sub>j</sub>-)²) = Jarak ke solusi ideal negatif
                        </div>

                        @if ($id_periode && $id_korong)
                            @if ($isPenilaianKosong)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Penilaian Kandidat belum dilakukan untuk periode dan korong yang dipilih.
                                </div>
                            @elseif (count($kandidat) > 0)
                                <div class="table-responsive">
                                    <table id="tabel-jarak" class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-center" style="width: 50px">No</th>
                                                <th>NIK</th>
                                                <th>Nama Penerima</th>
                                                <th class="text-center">Jarak ke Solusi Ideal Positif (D<sub>i</sub>+)</th>
                                                <th class="text-center">Jarak ke Solusi Ideal Negatif (D<sub>i</sub>-)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kandidat as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->warga->nik }}</td>
                                                    <td>{{ $item->warga->nama }}</td>
                                                    <td class="text-center">
                                                        @if (isset($jarakPositif[$item->id]))
                                                            {{ number_format($jarakPositif[$item->id], 4) }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if (isset($jarakNegatif[$item->id]))
                                                            {{ number_format($jarakNegatif[$item->id], 4) }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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

    <!-- Hasil Perhitungan Akhir -->
    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Hasil Perhitungan Akhir</h5>
                        </div>
                        <div class="alert alert-info">
                            <strong>Rumus Nilai Preferensi:</strong><br>
                            V<sub>i</sub> = D<sub>i</sub>- / (D<sub>i</sub>- + D<sub>i</sub>+)
                        </div>

                        @if ($id_periode && $id_korong)
                            @if ($isPenilaianKosong)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Penilaian Kandidat belum dilakukan untuk periode dan korong yang dipilih.
                                </div>
                            @elseif (count($kandidat) > 0)
                                <div class="table-responsive">
                                    <table id="tabel-hasil" class="table border table-striped table-bordered text-nowrap">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-center" style="width: 50px">No</th>
                                                <th>NIK</th>
                                                <th>Nama Penerima</th>
                                                <th class="text-center">Nilai Preferensi</th>
                                                <th class="text-center">Peringkat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $sortedPreferensi = $preferensi;
                                                arsort($sortedPreferensi);
                                                $rank = 1;
                                            @endphp
                                            @foreach ($sortedPreferensi as $id_kandidat => $nilai)
                                                @php
                                                    $kandidatItem = $kandidat->firstWhere('id', $id_kandidat);
                                                @endphp
                                                @if ($kandidatItem)
                                                    <tr>
                                                        <td class="text-center">{{ $rank }}</td>
                                                        <td>{{ $kandidatItem->warga->nik }}</td>
                                                        <td>{{ $kandidatItem->warga->nama }}</td>
                                                        <td class="text-center">{{ number_format($nilai, 4) }}</td>
                                                        <td class="text-center">{{ $rank }}</td>
                                                    </tr>
                                                    @php $rank++; @endphp
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if (count($kandidat) > 0 && count($kriteria) > 0 && !$isPenilaianKosong)
                                    <div class="mt-4 d-flex gap-2">
                                        @if (!$isDataSaved)
                                            @if (auth()->user()->role === 'Wali Korong')
                                                <form action="{{ route('topsis-save') }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="id_periode" value="{{ $id_periode }}">
                                                    <input type="hidden" name="id_korong" value="{{ $id_korong }}">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#confirm-simpan-modal">
                                                        <i class="ti ti-device-floppy me-1"></i>Simpan
                                                    </button>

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
                                                                    <button type="button"
                                                                        class="btn-close btn-close-white"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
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
                                                                        sebelum
                                                                        melanjutkan.
                                                                    </p>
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
                                                    Data Perhitungan Belum Disimpan
                                                </div>
                                            @endif
                                        @else
                                            <div class="alert alert-success">
                                                <i class="ti ti-check me-1"></i>
                                                Data Perhitungan Sudah Tersimpan
                                            </div>
                                            
                                        @endif
                                    </div>
                                @endif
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
@endsection
