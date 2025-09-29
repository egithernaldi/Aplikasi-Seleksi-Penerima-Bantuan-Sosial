@extends('app')

@section('content')
<div class="card shadow-none mb-4">
    <div class="card-body d-flex justify-content-between align-items-center p-4">
        <h4 class="fw-semibold mb-0">Lihat Penilaian Penerima Bantuan</h4>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-muted">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('penilaian-index') }}" class="text-muted">Penilaian</a></li>
                <li class="breadcrumb-item" aria-current="page">Lihat Penilaian</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Korong: {{ $korong->nama_korong }} | Periode: {{ $periode->nama_periode }}</h5>

        {{-- Kondisi 1: Kriteria belum ditetapkan --}}
        @if($periodeKriteria->isEmpty())
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div>
                    <strong>Kriteria Belum Ditetapkan!</strong><br>
                    Kriteria belum ditetapkan untuk periode ini. Silakan hubungi Kasi Kesejahteraan untuk mengatur kriteria terlebih dahulu.
                </div>
            </div>
            <div class="text-center">
                <a href="javascript:history.back()" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        @endif

        {{-- Kondisi 2: Kandidat belum diajukan --}}
        @if(!$periodeKriteria->isEmpty() && $kandidat->isEmpty())
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <div>
                    <strong>Kandidat Belum Diajukan!</strong><br>
                    Belum ada kandidat yang diajukan untuk periode ini di korong {{ $korong->nama_korong }}. Silakan ajukan kandidat terlebih dahulu.
                </div>
            </div>
            <div class="text-center">
                <a href="{{ route('penilaian-index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        @endif

        {{-- Kondisi 3: Ada kandidat yang sudah dinilai --}}
        @if(!$periodeKriteria->isEmpty() && !$kandidat->isEmpty())
            {{-- Status Progress --}}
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
                            <h3 class="text-info">{{ $total_kandidat > 0 ? number_format(($total_kandidat_dinilai/$total_kandidat)*100) : 0 }}%</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kandidat yang sudah dinilai --}}
            @if($kandidatSudahDinilai->count() > 0)
                <h6 class="mb-3">Kandidat yang Sudah Dinilai ({{ $kandidatSudahDinilai->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">Peringkat</th>
                                <th style="width: 10%;">NIK</th>
                                <th style="width: 25%;">Nama Calon</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kandidatSudahDinilai as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->warga->nik }}</td>
                                    <td>{{ $item->warga->nama }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#penilaian-{{ $item->id }}"
                                            aria-expanded="false" aria-controls="penilaian-{{ $item->id }}">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>

                                <!-- Baris tersembunyi dengan animasi collapse -->
                                <tr>
                                    <td colspan="5">
                                        <div id="penilaian-{{ $item->id }}" class="collapse">
                                            <div class="p-3 border rounded">
                                                <div class="row">
                                                    @foreach ($periodeKriteria as $pk)
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">
                                                                {{ $pk->kriteria->nama_kriteria }} (Bobot: {{ $pk->bobot }})
                                                            </label>
                                                            @if(isset($item->penilaian[$pk->id]))
                                                                @php
                                                                    $subkriteria = $pk->kriteria->subkriteria->where('id', $item->penilaian[$pk->id])->first();
                                                                @endphp
                                                                <div class="form-control-plaintext bg-light p-2 rounded">
                                                                    {{ $subkriteria ? $subkriteria->nama_sub . ' (' . $subkriteria->nilai . ')' : 'Data tidak ditemukan' }}
                                                                </div>
                                                            @else
                                                                <div class="form-control-plaintext bg-light p-2 rounded text-muted">
                                                                    Belum dinilai
                                                                </div>
                                                            @endif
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
            @endif

            {{-- Kandidat yang belum dinilai --}}
            @if($kandidatBelumDinilai->count() > 0)
                <h6 class="mb-3 mt-4">Kandidat yang Belum Dinilai Lengkap ({{ $kandidatBelumDinilai->count() }})</h6>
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
                            @foreach ($kandidatBelumDinilai as $index => $item)
                                @php
                                    $totalKriteria = count($periodeKriteria);
                                    $jumlahTerisi = isset($item->penilaian) ? count($item->penilaian) : 0;
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->warga->nik }}</td>
                                    <td>{{ $item->warga->nama }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">⚠️ Penilaian belum lengkap ({{ $jumlahTerisi }}/{{ $totalKriteria }})</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#penilaian-{{ $item->id }}"
                                            aria-expanded="false" aria-controls="penilaian-{{ $item->id }}">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>

                                <!-- Baris tersembunyi dengan animasi collapse -->
                                <tr>
                                    <td colspan="5">
                                        <div id="penilaian-{{ $item->id }}" class="collapse">
                                            <div class="p-3 border rounded">
                                                <div class="row">
                                                    @foreach ($periodeKriteria as $pk)
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">
                                                                {{ $pk->kriteria->nama_kriteria }} (Bobot: {{ $pk->bobot }})
                                                            </label>
                                                            @if(isset($item->penilaian[$pk->id]))
                                                                @php
                                                                    $subkriteria = $pk->kriteria->subkriteria->where('id', $item->penilaian[$pk->id])->first();
                                                                @endphp
                                                                <div class="form-control-plaintext bg-light p-2 rounded">
                                                                    {{ $subkriteria ? $subkriteria->nama_sub . ' (' . $subkriteria->nilai . ')' : 'Data tidak ditemukan' }}
                                                                </div>
                                                            @else
                                                                <div class="form-control-plaintext bg-light p-2 rounded text-muted">
                                                                    Belum dinilai
                                                                </div>
                                                            @endif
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
            @endif

            <div class="text-center mt-4">
                <a href="{{ route('penilaian-index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ route('saw-show', [$periode->id]) }}" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> Lihat Hasil Penilaian
                </a>
            </div>
        @endif
    </div>
</div>
@endsection