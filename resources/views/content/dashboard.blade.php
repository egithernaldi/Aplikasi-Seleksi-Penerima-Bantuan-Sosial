@extends('app')

@section('content')
    <!-- Welcome Section -->
    <section class="welcome">
        <div class="row">
            <div class="col-lg-12 col-xl-8 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body position-relative">
                        <div>
                            <h5 class="mb-1 fw-bold">
                                Selamat Datang, {{ $user->nama }}
                            </h5>
                            <p class="fs-3 mb-3 pb-1">
                                Dashboard Sistem Bantuan Sosial - {{ $user->role }}
                                @if ($user_korong)
                                    <span class="badge bg-primary-subtle text-primary border-primary border ms-2">
                                        {{ $user_korong->nama_korong }}
                                    </span>
                                @endif
                            </p>
                            <div class="d-flex gap-2">
                                @if ($user_role === 'Wali Korong')
                                    <a href="{{ route('warga-index') }}" class="btn btn-outline-primary rounded-pill"
                                        type="button">
                                        <i class="ti ti-users me-1"></i> Kelola Warga
                                    </a>
                                @endif
                            </div>
                        </div>
                        <!-- Alur Kerja Aplikasi (2 Kolom) -->
                        <div class="alur-kerja d-none d-sm-block mt-4">
                            <h6 class="fw-bold mb-3">Alur Kerja Aplikasi</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="timeline-list list-unstyled mb-0" style="font-size: 0.97rem;">
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-primary me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-user-plus text-white"></i>
                                            </span>
                                            <span>
                                                <b>Pendaftaran</b><br>
                                                Warga didaftarkan oleh Wali Korong.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-info me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-calendar-plus text-white"></i>
                                            </span>
                                            <span>
                                                <b>Periode Bantuan</b><br>
                                                Wali Nagari Membuat Periode Baru.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-warning me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-list-details text-white"></i>
                                            </span>
                                            <span>
                                                <b>Kriteria Bantuan</b><br>
                                                Kasi Kesejahteraan Mengatur Kriteria Bantuan.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-success me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-users text-white"></i>
                                            </span>
                                            <span>
                                                <b>Pengajuan Calon Penerima</b><br>
                                                Wali Korong Mengajukan Calon Penerima.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-secondary me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-user-check text-white"></i>
                                            </span>
                                            <span>
                                                <b>Verifikasi Calon Penerima</b><br>
                                                Wali Nagari Melakukan Verifikasi Calon Penerima.
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="timeline-list list-unstyled mb-0" style="font-size: 0.97rem;">
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-primary-subtle me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-clipboard-list text-primary"></i>
                                            </span>
                                            <span>
                                                <b>Penilaian Calon Penerima</b><br>
                                                Wali Korong Melakukan Penilaian.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-warning me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-calculator text-white"></i>
                                            </span>
                                            <span>
                                                <b>Perhitungan &amp; Pemeringkatan</b><br>
                                                Menggunakan metode SAW, TOPSIS, dan MAUT.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-success-subtle me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-bulb text-primary"></i>
                                            </span>
                                            <span>
                                                <b>Hasil Rekomendasi</b><br>
                                                Aplikasi Menghasilkan Rekomendasi Calon Penerima.
                                            </span>
                                        </li>
                                        <li class="mb-3 d-flex align-items-start">
                                            <span class="timeline-icon bg-danger me-3 flex-shrink-0" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                                                <i class="ti ti-award text-white"></i>
                                            </span>
                                            <span>
                                                <b>Penetapan Penerima</b><br>
                                                Wali Nagari menetapkan penerima bantuan.
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-xl-4">
                <div class="row">
                    <div class="col-sm-6 col-xl-12 d-flex align-items-stretch mb-3">
                        <div class="card warning-card overflow-hidden text-bg-primary w-100">
                            <div class="card-body p-4">
                                <div class="mb-7">
                                    <i class="ti ti-users fs-8 fw-lighter"></i>
                                </div>
                                <h5 class="text-white fw-bold fs-14 text-nowrap">
                                    {{ number_format($totalWarga) }}
                                    <span class="fs-2 fw-light">Warga</span>
                                </h5>
                                <p class="opacity-50 mb-0">Total Warga Terdaftar</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-12 d-flex align-items-stretch">
                        <div class="card danger-card overflow-hidden text-bg-success w-100">
                            <div class="card-body p-4">
                                <div class="mb-7">
                                    <i class="ti ti-gift fs-8 fw-lighter"></i>
                                </div>
                                <h5 class="text-white fw-bold fs-14">
                                    {{ number_format($totalBantuan) }}
                                    <span class="fs-2 fw-light">Program</span>
                                </h5>
                                <p class="opacity-50 mb-0">Program Bantuan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-12 d-flex align-items-stretch">
                        <div class="card info-card overflow-hidden text-bg-info w-100">
                            <div class="card-body p-4">
                                <div class="mb-7">
                                    <i class="ti ti-building-community fs-8 fw-lighter"></i>
                                </div>
                                <h5 class="text-white fw-bold fs-14 text-nowrap">
                                    {{ number_format($totalKorong) }}
                                </h5>
                                <p class="opacity-50 mb-0">Total Korong</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="mt-3">
        <div class="row">
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card overflow-hidden text-bg-warning w-100">
                    <div class="card-body p-4">
                        <div class="mb-7">
                            <i class="ti ti-calendar fs-8 fw-lighter text-white"></i>
                        </div>
                        <h5 class="text-white fw-bold fs-14 text-nowrap">
                            {{ number_format($periodeAktif) }}
                        </h5>
                        <p class="opacity-50 mb-0">Periode Aktif</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card overflow-hidden text-bg-danger w-100">
                    <div class="card-body p-4">
                        <div class="mb-7">
                            <i class="ti ti-trophy fs-8 fw-lighter"></i>
                        </div>
                        <h5 class="text-white fw-bold fs-14 text-nowrap">
                            {{ number_format($top_penerima->count()) }}
                        </h5>
                        <p class="opacity-50 mb-0">Penerima Bantuan</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card overflow-hidden text-bg-secondary w-100">
                    <div class="card-body p-4">
                        <div class="mb-7">
                            <i class="ti ti-chart-bar fs-8 fw-lighter"></i>
                        </div>
                        <h5 class="text-white fw-bold fs-14 text-nowrap">
                            {{ number_format($rata_nilai->avg_gabungan ?? 0, 2) }}
                        </h5>
                        <p class="opacity-50 mb-0">Rata-rata Nilai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Charts Section -->
    <section class="mt-4">
        <div class="row">
            <div class="col-lg-12 col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex mb-4 justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">Distribusi Penerima Bantuan per Korong</h5>
                            <div class="dropdown">
                                <button id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false"
                                    class="rounded-circle btn-transparent rounded-circle btn-sm px-1 btn shadow-none">
                                    <i class="ti ti-dots-vertical fs-7 d-block"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li><a class="dropdown-item" href="#">Export PDF</a></li>
                                    <li><a class="dropdown-item" href="#">Export Excel</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <canvas id="chartPenerimaKorong" style="height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-xl-4 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <div class="d-flex mb-4 justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">Status Periode</h5>
                        </div>
                        <div class="text-center">
                            <canvas id="chartStatusPeriode" style="height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Penerima Section -->
    <section class="mt-4">
        <div class="row">
            <div class="col-lg-12 col-xl-8 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <div class="d-flex mb-4 justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">Top 5 Penerima Bantuan</h5>
                            <div class="dropdown">
                                <button id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false"
                                    class="rounded-circle btn-transparent rounded-circle btn-sm px-1 btn shadow-none">
                                    <i class="ti ti-dots-vertical fs-7 d-block"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item" href="#">Lihat Semua</a></li>
                                    <li><a class="dropdown-item" href="#">Export Data</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="table-responsive" data-simplebar>
                            <table class="table table-borderless align-middle text-nowrap">
                                <thead>
                                    <tr>
                                        <th scope="col">Rank</th>
                                        <th scope="col">Penerima</th>
                                        <th scope="col">Korong</th>
                                        <th scope="col">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($top_penerima as $index => $penerima)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($index == 0)
                                                        <span class="badge bg-warning text-dark fs-2 me-2">🏆</span>
                                                    @elseif($index == 1)
                                                        <span class="badge bg-secondary text-white fs-2 me-2">🥈</span>
                                                    @elseif($index == 2)
                                                        <span class="badge bg-warning text-dark fs-2 me-2">🥉</span>
                                                    @else
                                                        <span
                                                            class="badge bg-light text-dark fs-2 me-2">{{ $index + 1 }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-4">
                                                        <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center"
                                                            style="width: 40px; height: 40px;">
                                                            <i class="ti ti-user text-primary"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 fw-bolder">{{ $penerima->nama }}</h6>
                                                        <p class="fs-3 mb-0 text-muted">{{ $penerima->nik }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info-subtle text-info border-info border fs-2">
                                                    {{ $penerima->nama_korong }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-2">
                                                        <div class="progress" style="width: 80px; height: 8px;">
                                                            <div class="progress-bar bg-success"
                                                                style="width: {{ ($penerima->nilai_gabungan / 1) * 100 }}%">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <span
                                                        class="fw-bold">{{ number_format($penerima->nilai_gabungan, 3) }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4 fw-bold">Program Bantuan Terbaru</h5>
                        @foreach ($bantuan_terbaru as $bantuan)
                            <div class="d-flex mb-4 pb-3 border-bottom">
                                <div class="p-2 bg-primary-subtle rounded-3 me-3">
                                    <i class="ti ti-gift text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fs-4 mb-1 fw-bold">{{ $bantuan->nama_bantuan }}</h6>
                                    <p class="fs-3 mb-1">{{ $bantuan->besar_bantuan }} {{ $bantuan->satuan }}</p>
                                    <div class="d-flex align-items-center">
                                        <span
                                            class="badge bg-{{ $bantuan->status == 'Aktif' ? 'success' : ($bantuan->status == 'Proses' ? 'warning' : 'secondary') }}-subtle 
                                                     text-{{ $bantuan->status == 'Aktif' ? 'success' : ($bantuan->status == 'Proses' ? 'warning' : 'secondary') }} 
                                                     border-{{ $bantuan->status == 'Aktif' ? 'success' : ($bantuan->status == 'Proses' ? 'warning' : 'secondary') }} 
                                                     border fs-2">
                                            {{ $bantuan->status }}
                                        </span>
                                        <small class="text-muted ms-2">{{ $bantuan->kuota }} kuota</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($user_role === 'Wali Korong' && $korong_stats)
        <!-- Korong Stats Section -->
        <section class="mt-4">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4 fw-bold">Statistik Korong {{ $user_korong->nama_korong }}</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-info-subtle rounded-3">
                                        <i class="ti ti-users fs-1 text-info mb-2"></i>
                                        <h4 class="fw-bold text-info">{{ number_format($korong_stats['total_warga']) }}
                                        </h4>
                                        <p class="mb-0">Total Warga</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-warning-subtle rounded-3">
                                        <i class="ti ti-user-check fs-1 text-warning mb-2"></i>
                                        <h4 class="fw-bold text-warning">
                                            {{ number_format($korong_stats['total_kandidat']) }}</h4>
                                        <p class="mb-0">Kandidat Penerima</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-success-subtle rounded-3">
                                        <i class="ti ti-trophy fs-1 text-success mb-2"></i>
                                        <h4 class="fw-bold text-success">
                                            {{ number_format($korong_stats['total_penerima']) }}</h4>
                                        <p class="mb-0">Penerima Bantuan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data untuk chart
        const penerimaKorongData = @json($penerima_per_korong);
        const statusPeriodeData = @json($status_periode);

        // Chart Penerima per Korong
        const ctx1 = document.getElementById('chartPenerimaKorong').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: penerimaKorongData.map(item => item.nama_korong),
                datasets: [{
                    label: 'Jumlah Penerima',
                    data: penerimaKorongData.map(item => item.total),
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Chart Status Periode
        const ctx2 = document.getElementById('chartStatusPeriode').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: statusPeriodeData.map(item => item.status),
                datasets: [{
                    data: statusPeriodeData.map(item => item.total),
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0'
                    ]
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
    </script>
@endsection
