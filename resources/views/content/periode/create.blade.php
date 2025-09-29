@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Tambah Data Periode Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Data Periode</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link position-relative rounded-0 active d-flex align-items-center justify-content-center bg-transparent fs-3 py-4"
                    id="pills-account-tab" data-bs-toggle="pill" data-bs-target="#pills-account" type="button"
                    role="tab" aria-controls="pills-account" aria-selected="true">
                    <i class="ti ti-user-circle me-2 fs-6"></i>
                    <span class="d-none d-md-block">Data</span>
                </button>
            </li>
        </ul>
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-account" role="tabpanel"
                    aria-labelledby="pills-account-tab" tabindex="0">
                    <form id="userForm" action="{{ route('periode-store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">

                            <!-- Detail Pengguna Baru -->
                            <div class="col-12">
                                <div class="card w-100 position-relative overflow-hidden mb-0">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Detail Data Periode Bantuan</h5>
                                        <div class="row">
                                            <div class="col-lg-6 mb-3">

                                                <label for="exampleInputtext4" class="form-label">Nama
                                                    Periode</label>
                                                <input type="text" class="form-control" name="nama_periode"
                                                    placeholder="Juli-Desember 20xx" id="exampleInputtext4" placeholder="">
                                            </div>
                                            <div class="col-lg-6 mb-3">

                                                <label for="exampleInputtext1" class="form-label">Kuota Penerima
                                                    Bantuan (Keluarga)</label>
                                                <input type="number" class="form-control" name="kuota"
                                                    id="exampleInputtext1" placeholder="10" required>
                                            </div>

                                        </div>
                                        <div class="row">

                                            <div class="col-lg-3 mb-3">
                                                <label for="exampleInputtext" class="form-label">Tanggal
                                                    Mulai</label>
                                                <input type="date" class="form-control" name="tgl_mulai"
                                                    id="exampleInputtext" required>
                                            </div>
                                            <div class="col-lg-3 mb-3">
                                                <label for="exampleInputtext" class="form-label">Tanggal
                                                    Selesai</label>
                                                <input type="date" class="form-control" name="tgl_selesai"
                                                    id="exampleInputtext" required>
                                            </div>
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Nama Bantuan</label>
                                                <select class="form-select" name="id_bantuan" required>
                                                    <option value="" selected>--Pilih--</option>
                                                    @foreach ($bantuan as $index => $item)
                                                        <option value="{{ $item->id }}">{{ $item->nama_bantuan }} - {{ \Carbon\Carbon::parse($item->created_at)->format('Y') }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <h6 class="fw-semibold">Distribusi Kuota per Korong</h6>
                                                <p class="text-muted small">Total yang didistribusikan: <span
                                                        id="totalKuota">0</span> dari <span
                                                        id="maxKuota"></span> keluarga
                                                </p>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Nama Korong</th>
                                                                <th width="200">Jumlah Kuota (Keluarga)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($korongs as $korong)
                                                                <tr>
                                                                    <td>{{ $korong->nama_korong }}</td>
                                                                    <td>
                                                                        <input type="number"
                                                                            class="form-control kuota-korong"
                                                                            name="kuota_korong[{{ $korong->id }}]"
                                                                            value="0" min="0"
                                                                            data-korong="{{ $korong->id }}">
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div>
                                                    <label for="exampleInputtext4" class="form-label">Keterangan</label>
                                                    <textarea class="form-control" name="keterangan" id="exampleInputtext4" placeholder="Jelaskan Periode Bantuan"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center justify-content-end mt-4 gap-6">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                <button type="button" class="btn bg-danger-subtle text-danger"
                                                    onclick="window.location.reload()">Batal</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const kuotaInput = document.querySelector('input[name="kuota"]');
                const kuotaKorongInputs = document.querySelectorAll('.kuota-korong');
                const totalKuotaSpan = document.getElementById('totalKuota');
                const maxKuotaSpan = document.getElementById('maxKuota');

                // Update max kuota when kuota input changes
                kuotaInput.addEventListener('input', function() {
                    maxKuotaSpan.textContent = this.value;
                    validateTotalKuota();
                });

                // Set initial max kuota value
                maxKuotaSpan.textContent = kuotaInput.value;

                // Calculate total kuota
                function calculateTotalKuota() {
                    let total = 0;
                    kuotaKorongInputs.forEach(input => {
                        total += parseInt(input.value) || 0;
                    });
                    return total;
                }

                // Validate that total kuota doesn't exceed max kuota
                function validateTotalKuota() {
                    const totalKuota = calculateTotalKuota();
                    const maxKuota = parseInt(kuotaInput.value) || 0;

                    totalKuotaSpan.textContent = totalKuota;

                    if (totalKuota > maxKuota) {
                        totalKuotaSpan.classList.add('text-danger');
                        document.querySelector('button[type="submit"]').disabled = true;
                    } else {
                        totalKuotaSpan.classList.remove('text-danger');
                        document.querySelector('button[type="submit"]').disabled = false;
                    }
                }

                // Add event listeners to all korong kuota inputs
                kuotaKorongInputs.forEach(input => {
                    input.addEventListener('input', validateTotalKuota);
                });

                // Initial validation
                validateTotalKuota();
            });
        </script>
    @endpush
@endsection
