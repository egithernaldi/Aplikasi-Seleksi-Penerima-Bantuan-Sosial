@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body p-4">
            <div class="d-md-flex align-items-center justify-content-between mb-3">
                <h4 class="fw-semibold mb-0">Periode {{ $periode->nama_periode }} - {{ $periode->bantuan->nama_bantuan }}
                </h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Kandidat Penerima Bantuan</li>
                    </ol>
                </nav>
            </div>

            <!-- Filter Korong - Wajib dipilih -->
            @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Nagari', 'Kasi Kesejahteraan']))
                <div class="row mb-4">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <label for="select-korong" class="form-label fw-semibold">Pilih Korong <span
                                class="text-danger">*</span></label>
                        <select name="id_korong" id="select-korong" class="form-select" required>
                            <option value="">-- Pilih Korong --</option>
                            @foreach ($korongs as $korong)
                                <option value="{{ $korong->id }}"
                                    {{ request('id_korong') == $korong->id ? 'selected' : '' }}>
                                    {{ $korong->nama_korong }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" id="btn-tampilkan" onclick="tampilkanKorong()" class="btn btn-primary">
                            <i class="ti ti-eye me-1"></i>Tampilkan
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body p-4">

            <!-- Tampilkan konten hanya jika korong sudah dipilih -->
            @if (request('id_korong') && $kandidat->count() > 0)
                @php
                    // Cek apakah semua kandidat sudah ditanggapi dan tersimpan di database
                    $allProcessed = $kandidat->every(function($item) {
                        return in_array($item->status, ['0', '2']);
                    });
                @endphp

                <!-- Alert untuk kandidat yang belum ditanggapi (hanya tampil jika ada yang belum ditanggapi) -->
                @if (!$allProcessed)
                    <div id="alert-belum-tanggap" class="alert alert-warning" role="alert">
                        <i class="ti ti-alert-triangle me-2"></i>
                        <strong>Perhatian!</strong> Masih ada <span id="count-belum-tanggap">{{ $kandidat->where('status', '1')->count() }}</span> kandidat yang belum ditanggapi. Silakan tanggapi semua kandidat terlebih dahulu.
                    </div>
                @endif

                <!-- Alert untuk data yang sudah diproses -->
                @if ($allProcessed)
                    <div class="alert alert-info" role="alert">
                        <i class="ti ti-check-circle me-2"></i>
                        <strong>Informasi!</strong> Semua kandidat telah ditanggapi dan data telah tersimpan.
                    </div>
                @endif

                <!-- Form hanya ditampilkan jika belum semua diproses -->
                @if (!$allProcessed && in_array(auth()->user()->role, ['Wali Nagari']))
                    <form id="status-form" action="{{ route('kandidat-status') }}" method="POST">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="id_periode" value="{{ $periode->id }}">
                            <input type="hidden" name="id_korong" value="{{ request('id_korong') }}">
                            <div class="col-md-5 mb-3 mb-md-0">
                                <div class="position-relative d-flex align-items-center gap-3">
                                    <div class="position-relative flex-grow-1">
                                        <input type="text" class="form-control search-chat py-2 ps-5" id="text-srh"
                                            placeholder="Cari Kandidat" />
                                        <i
                                            class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 d-flex align-items-end justify-content-end ms-auto">
                                <button type="submit" id="btn-simpan" class="btn btn-secondary w-100" disabled>Simpan Data</button>
                            </div>
                        </div>

                        <!-- Hidden inputs untuk menyimpan status kandidat -->
                        <div id="status-inputs">
                            @foreach ($kandidat as $item)
                                <input type="hidden" name="kandidat_status[{{ $item->nik }}]"
                                    id="status-{{ $item->nik }}"
                                    value="{{ $item->status == 2 ? 'iya' : ($item->status == 0 ? 'tidak' : '') }}">
                            @endforeach
                        </div>
                    </form>
                @else
                    <!-- Search bar tanpa form untuk view-only mode -->
                    <div class="row">
                        <div class="col-md-5 mb-3 mb-md-0">
                            <div class="position-relative d-flex align-items-center gap-3">
                                <div class="position-relative flex-grow-1">
                                    <input type="text" class="form-control search-chat py-2 ps-5" id="text-srh"
                                        placeholder="Cari Kandidat" />
                                    <i
                                        class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if (request('id_korong'))
        @if ($kandidat->count() > 0)
            <div class="card overflow-hidden chat-application">
                <div class="d-flex w-100">
                    <div class="min-width-340">
                        <div class="border-end user-chat-box h-100">
                            <div
                                class="p-9 py-3 border-bottom chat-meta-user d-flex align-items-center justify-content-between">
                                <h5 class="text-dark mb-0 fs-5">Kandidat Penerima Bantuan</h5>
                            </div>
                            <div class="app-chat">
                                <ul class="chat-users mh-n100" data-simplebar>
                                    @foreach ($kandidat as $index => $item)
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="px-4 py-3 bg-hover-light-black d-flex align-items-center chat-user"
                                                id="chat_user_{{ $index + 1 }}" data-user-id="{{ $index + 1 }}"
                                                data-nik="{{ $item->nik }}">

                                                <div class="position-relative">
                                                    <!-- Status Icon -->
                                                    <div class="status-icon position-absolute"
                                                        style="top: -5px; right: -5px; z-index: 10;">
                                                        @if ($item->status == '2')
                                                            <i class="ti ti-check text-success fs-5 bg-white rounded-circle p-1"
                                                                title="Diterima"></i>
                                                        @elseif($item->status == '0')
                                                            <i class="ti ti-x text-danger fs-5 bg-white rounded-circle p-1"
                                                                title="Ditolak"></i>
                                                        @else
                                                            <i class="ti ti-clock text-warning fs-5 bg-white rounded-circle p-1"
                                                                title="Belum Ditanggapi"></i>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="ms-3 d-inline-block w-75">
                                                    <h6 class="mb-1 fw-semibold chat-title"
                                                        data-username="{{ $item->warga->nama }}">
                                                        {{ $item->warga->nama }}
                                                    </h6>
                                                    <span class="fs-2 text-body-color d-block">{{ $item->nik }}</span>
                                                    <span class="fs-2 d-block">
                                                        @if ($item->status == '2')
                                                            <span class="badge bg-success">Diterima</span>
                                                        @elseif($item->status == '0')
                                                            <span class="badge bg-danger">Ditolak</span>
                                                        @else
                                                            <span class="badge bg-warning">Belum Ditanggapi</span>
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="ms-auto d-flex align-items-center">
                                                    <!-- Visual Status Indicators -->
                                                    <div class="d-flex align-items-center gap-2">
                                                        @if ($item->status == '2')
                                                            <i class="ti ti-check text-success fs-4" title="Diterima"></i>
                                                        @elseif($item->status == '0')
                                                            <i class="ti ti-x text-danger fs-4" title="Ditolak"></i>
                                                        @else
                                                            <i class="ti ti-clock text-warning fs-4"
                                                                title="Belum Ditanggapi"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="chat-container h-100 w-100">
                            <div class="chat-box-inner-part h-100">
                                <div class="chatting-box app-email-chatting-box">
                                    <div
                                        class="p-9 py-3 border-bottom chat-meta-user d-flex align-items-center justify-content-between">
                                        <h5 class="text-dark mb-0 fs-5">Detail Kandidat Penerima Bantuan</h5>
                                        <ul class="list-unstyled mb-0 d-flex align-items-center">
                                            <li class="position-relative me-2" data-bs-toggle="tooltip"
                                                data-bs-placement="top">
                                                <a href="#" id="edit-link"
                                                    class="d-block text-dark px-2 fs-2 bg-hover-primary nav-icon-hover position-relative z-index-5">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                            </li>

                                            @php
                                                // Cek apakah semua kandidat sudah ditanggapi dan tersimpan di database
                                                $allProcessed = $kandidat->every(function($item) {
                                                    return in_array($item->status, ['0', '2']);
                                                });
                                            @endphp

                                            @if (in_array(auth()->user()->role, ['Wali Nagari']) && !$allProcessed)
                                                <li class="position-relative me-2" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" title="Terima">
                                                    <button type="button" id="btn-terima"
                                                        onclick="updateStatus('terima')"
                                                        class="btn btn-success btn-sm px-3 py-1">
                                                        <i class="ti ti-check me-1"></i>Terima
                                                    </button>
                                                </li>
                                                <li class="position-relative" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" title="Tolak">
                                                    <button type="button" id="btn-tolak" onclick="updateStatus('tolak')"
                                                        class="btn btn-danger btn-sm px-3 py-1">
                                                        <i class="ti ti-x me-1"></i>Tolak
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="position-relative overflow-hidden">
                                        <div class="position-relative">
                                            <div class="chat-box email-box mh-n100 p-9" data-simplebar>
                                                @foreach ($kandidat as $index => $item)
                                                    <div class="chat-list chat {{ $index === 0 ? 'active-chat' : '' }}"
                                                        data-user-id="{{ $index + 1 }}"
                                                        data-nik="{{ $item->nik }}">
                                                        <div
                                                            class="hstack align-items-start mb-7 pb-1 align-items-center justify-content-between">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <div class="position-relative">
                                                                    <img src="{{ asset('template/images/profile/user-1.jpg') }}"
                                                                        alt="{{ $item->nama }}" width="72"
                                                                        height="72" class="rounded-circle">

                                                                </div>
                                                                <div>
                                                                    <h6 class="fw-semibold fs-4 mb-0">
                                                                        {{ $item->warga->nama }}
                                                                    </h6>
                                                                    <p class="mb-0">{{ $item->nik }}</p>
                                                                    <p class="mb-0">{{ $item->warga->jekel }}</p>
                                                                    <p class="mb-0 position-absolute">
                                                                        @if ($item->status == '2')
                                                                            <span class="badge bg-success">Diterima</span>
                                                                        @elseif($item->status == '0')
                                                                            <span class="badge bg-danger">Ditolak</span>
                                                                        @else
                                                                            @if (auth()->user()->role == 'Wali Nagari')
                                                                                <span class="badge bg-warning">Menunggu
                                                                                    Tanggapan
                                                                                    Anda</span>
                                                                            @else
                                                                                <span class="badge bg-warning">Menunggu
                                                                                    Tanggapan
                                                                                    Wali Nagari</span>
                                                                            @endif
                                                                        @endif
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6 mb-7">
                                                                <p class="mb-1 fs-2">Tempat Lahir</p>
                                                                <h6 class="fw-semibold mb-0">{{ $item->warga->tmp_lahir }}
                                                                </h6>
                                                            </div>
                                                            <div class="col-6 mb-7">
                                                                <p class="mb-1 fs-2">Tanggal Lahir</p>
                                                                <h6 class="fw-semibold mb-0">{{ $item->warga->tgl_lahir }}
                                                                    ({{ \Carbon\Carbon::parse($item->warga->tgl_lahir)->age }}
                                                                    tahun)
                                                                </h6>
                                                            </div>
                                                            <div class="col-6 mb-7">
                                                                <p class="mb-1 fs-2">Nomor Kartu Keluarga</p>
                                                                <h6 class="fw-semibold mb-0">{{ $item->warga->no_kk }}
                                                                </h6>
                                                            </div>
                                                            <div class="col-6 mb-7">
                                                                <p class="mb-1 fs-2">Nomor Telepon</p>
                                                                <h6 class="fw-semibold mb-0">{{ $item->warga->telepon }}
                                                                </h6>
                                                            </div>
                                                            <div class="col-6 mb-7">
                                                                <p class="mb-1 fs-2">Alamat</p>
                                                                <h6 class="fw-semibold mb-0">{{ $item->warga->alamat }}
                                                                </h6>
                                                            </div>
                                                            @if ($item->warga->id_korong)
                                                                <div class="col-6 mb-7">
                                                                    <p class="mb-1 fs-2">Korong</p>
                                                                    <h6 class="fw-semibold mb-0">
                                                                        {{ $item->warga->korong->nama_korong ?? '-' }}
                                                                    </h6>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="border-bottom mb-4 text-center"></div>
                                                        <div class="border-bottom mb-4 text-center pb-7">
                                                            <h4 class="fw-semibold mb-0">RIWAYAT SELEKSI PENERIMA BANTUAN
                                                            </h4>
                                                        </div>
                                                        <div class="table-responsive">
                                                            <table
                                                                class="table border table-striped table-bordered text-nowrap align-middle">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Periode</th>
                                                                        <th>Nama Perwakilan</th>
                                                                        <th>Nama Bantuan</th>
                                                                        <th>Nilai Akhir</th>
                                                                        <th>Peringkat</th>
                                                                        <th>Status Rekomendasi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (isset($riwayatData[$item->nik]) && $riwayatData[$item->nik]->count() > 0)
                                                                        @foreach ($riwayatData[$item->nik] as $index => $riwayat)
                                                                            <tr>
                                                                                <td>{{ $index + 1 }}</td>
                                                                                <td>{{ $riwayat->kandidatPenerima->periode->nama_periode }}
                                                                                </td>
                                                                                <td>{{ $riwayat->kandidatPenerima->warga->nama }}
                                                                                </td>
                                                                                <td>{{ $riwayat->kandidatPenerima->periode->bantuan->nama_bantuan }}
                                                                                </td>
                                                                                <td>{{ number_format($riwayat->nilai_gabungan, 4) }}
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <span
                                                                                        class="badge bg-primary">#{{ $riwayat->ranking }}</span>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <span
                                                                                        class="badge {{ $riwayat->status_rekomendasi == 'Direkomendasikan' ? 'bg-success' : 'bg-danger' }}">
                                                                                        {{ $riwayat->status_rekomendasi }}
                                                                                    </span>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @else
                                                                        <tr>
                                                                            <td colspan="7"
                                                                                class="text-center text-muted py-4">
                                                                                <i
                                                                                    class="ti ti-database-off fs-4 mb-2 d-block"></i>
                                                                                Belum ada riwayat penerima bantuan
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Pesan jika tidak ada kandidat untuk korong yang dipilih -->
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="ti ti-users-off text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="fw-semibold mb-3">Tidak Ada Kandidat</h4>
                    <p class="text-muted mb-0">
                        Tidak ada kandidat yang diajukan untuk korong yang dipilih pada periode ini.
                    </p>
                </div>
            </div>
        @endif
    @else
        <!-- Pesan untuk memilih korong terlebih dahulu -->
        <div class="card">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="ti ti-map-pin text-primary" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-semibold mb-3">Pilih Korong</h4>
                <p class="text-muted mb-0">
                    Silakan pilih korong terlebih dahulu untuk melihat daftar kandidat penerima bantuan.
                </p>
            </div>
        </div>
    @endif

    <script>
        let currentNik = null;
        let isDataProcessed = false; // Flag untuk menentukan apakah data sudah diproses

        // Fungsi untuk mengupdate status kandidat
        function updateStatus(action) {
            if (!currentNik) {
                alert('Silakan pilih kandidat terlebih dahulu!');
                return;
            }

            // Cek apakah data sudah diproses
            if (isDataProcessed) {
                return; // Jangan lakukan apa-apa jika sudah diproses
            }

            let status = '';
            if (action === 'terima') {
                status = 'iya';
            } else if (action === 'tolak') {
                status = 'tidak';
            }

            // Update visual status
            updateVisualStatus(currentNik, status);

            // Update button states
            updateButtonStates();

            console.log(`Status kandidat ${currentNik} diubah menjadi: ${status}`);
        }

        // Pindahkan fungsi ke global scope
        function updateEditLink(nik) {
            const editLink = document.getElementById('edit-link');
            if (editLink && nik) {
                editLink.href = `/warga-edit/${nik}`;
            }
        }

        function updateButtonStates() {
            if (!currentNik) return;

            const btnTerima = document.getElementById('btn-terima');
            const btnTolak = document.getElementById('btn-tolak');

            if (!btnTerima || !btnTolak) return; // Check if buttons exist

            // Jika data sudah diproses, sembunyikan tombol
            if (isDataProcessed) {
                return;
            }

            // Get current status from hidden input
            const statusInput = document.getElementById(`status-${currentNik}`);
            const currentStatus = statusInput ? statusInput.value : '';

            // Reset all button classes first
            btnTerima.className = 'btn btn-sm px-3 py-1';
            btnTolak.className = 'btn btn-sm px-3 py-1';

            if (currentStatus === 'iya') {
                btnTerima.classList.add('btn-outline-success');
                btnTolak.classList.add('btn-danger');
            } else if (currentStatus === 'tidak') {
                btnTolak.classList.add('btn-outline-danger');
                btnTerima.classList.add('btn-success');
            } else {
                btnTerima.classList.add('btn-success');
                btnTolak.classList.add('btn-danger');
            }
        }

        function updateVisualStatus(nik, status) {
            // Update hidden input
            const statusInput = document.getElementById(`status-${nik}`);
            if (statusInput) {
                statusInput.value = status;
            }

            // Update status di daftar kandidat
            const chatUser = document.querySelector(`[data-nik="${nik}"]`);
            if (chatUser) {
                const statusIcon = chatUser.querySelector('.status-icon i');
                const statusBadge = chatUser.querySelector('.badge');
                const rightIcon = chatUser.querySelector('.ms-auto i');

                if (status === 'iya') {
                    if (statusIcon) {
                        statusIcon.className = 'ti ti-check text-success fs-5 bg-white rounded-circle p-1';
                        statusIcon.title = 'Diterima';
                    }
                    if (statusBadge) {
                        statusBadge.className = 'badge bg-success';
                        statusBadge.textContent = 'Diterima';
                    }
                    if (rightIcon) {
                        rightIcon.className = 'ti ti-check text-success fs-4';
                        rightIcon.title = 'Diterima';
                    }
                } else if (status === 'tidak') {
                    if (statusIcon) {
                        statusIcon.className = 'ti ti-x text-danger fs-5 bg-white rounded-circle p-1';
                        statusIcon.title = 'Ditolak';
                    }
                    if (statusBadge) {
                        statusBadge.className = 'badge bg-danger';
                        statusBadge.textContent = 'Ditolak';
                    }
                    if (rightIcon) {
                        rightIcon.className = 'ti ti-x text-danger fs-4';
                        rightIcon.title = 'Ditolak';
                    }
                }
            }

            // Update status di detail
            const activeChat = document.querySelector('.chat-list.active-chat');
            if (activeChat) {
                const statusBadge = activeChat.querySelector('.badge');

                if (statusBadge) {
                    if (status === 'iya') {
                        statusBadge.className = 'badge bg-success';
                        statusBadge.textContent = 'Diterima';
                    } else if (status === 'tidak') {
                        statusBadge.className = 'badge bg-danger';
                        statusBadge.textContent = 'Ditolak';
                    }
                }
            }

            // Update status alert dan tombol simpan
            updateStatusAlert();
        }

        function updateStatusAlert() {
            // Jika data sudah diproses, tidak perlu update alert
            if (isDataProcessed) {
                return;
            }

            const allInputs = document.querySelectorAll('[id^="status-"]');
            let belumTanggap = 0;

            allInputs.forEach(input => {
                if (input.value === '') {
                    belumTanggap++;
                }
            });

            const alertElement = document.getElementById('alert-belum-tanggap');
            const countElement = document.getElementById('count-belum-tanggap');
            const btnSimpan = document.getElementById('btn-simpan');

            if (alertElement && countElement) {
                if (belumTanggap > 0) {
                    // Masih ada yang belum ditanggapi
                    alertElement.classList.remove('d-none');
                    countElement.textContent = belumTanggap;
                    
                    if (btnSimpan) {
                        btnSimpan.disabled = true;
                        btnSimpan.classList.remove('btn-primary');
                        btnSimpan.classList.add('btn-secondary');
                    }
                } else {
                    // Semua sudah ditanggapi
                    alertElement.classList.add('d-none');
                    
                    if (btnSimpan) {
                        btnSimpan.disabled = false;
                        btnSimpan.classList.remove('btn-secondary');
                        btnSimpan.classList.add('btn-primary');
                    }
                }
            }
        }

        function filterKorong() {
            const korong = document.getElementById('select-korong').value;
            const currentUrl = new URL(window.location);

            if (korong) {
                currentUrl.searchParams.set('id_korong', korong);
            } else {
                currentUrl.searchParams.delete('id_korong');
            }

            window.location.href = currentUrl.toString();
        }

        function tampilkanKorong() {
            const korongSelect = document.getElementById('select-korong');
            const selectedKorong = korongSelect.value;

            if (!selectedKorong) {
                alert('Silakan pilih korong terlebih dahulu!');
                korongSelect.focus();
                return;
            }

            filterKorong();
        }

        // Tambahkan validasi form submit
        function validateFormSubmit(e) {
            const allInputs = document.querySelectorAll('[id^="status-"]');
            let belumTanggap = 0;

            allInputs.forEach(input => {
                if (input.value === '') {
                    belumTanggap++;
                }
            });

            if (belumTanggap > 0) {
                e.preventDefault();
                alert(`Tidak dapat menyimpan! Masih ada ${belumTanggap} kandidat yang belum ditanggapi. Silakan tanggapi semua kandidat terlebih dahulu.`);
                return false;
            }

            return true;
        }

        // Fungsi untuk cek apakah semua data sudah diproses dari database
        function checkDataProcessedStatus() {
            const allInputs = document.querySelectorAll('[id^="status-"]');
            let allProcessed = true;

            allInputs.forEach(input => {
                const nik = input.id.replace('status-', '');
                const chatUser = document.querySelector(`[data-nik="${nik}"]`);
                
                if (chatUser) {
                    const statusBadge = chatUser.querySelector('.badge');
                    if (statusBadge && statusBadge.textContent === 'Belum Ditanggapi') {
                        allProcessed = false;
                    }
                }
            });

            isDataProcessed = allProcessed;
            return allProcessed;
        }

        // Fungsi untuk enable/disable tombol tampilkan berdasarkan pilihan korong
        document.addEventListener('DOMContentLoaded', function() {
            // Cek status data processed saat halaman dimuat
            checkDataProcessedStatus();

            const korongSelect = document.getElementById('select-korong');
            const btnTampilkan = document.getElementById('btn-tampilkan');

            if (korongSelect && btnTampilkan) {
                // Fungsi untuk update status tombol
                function updateButtonState() {
                    if (korongSelect.value) {
                        btnTampilkan.disabled = false;
                        btnTampilkan.classList.remove('btn-secondary');
                        btnTampilkan.classList.add('btn-primary');
                    } else {
                        btnTampilkan.disabled = true;
                        btnTampilkan.classList.remove('btn-primary');
                        btnTampilkan.classList.add('btn-secondary');
                    }
                }

                // Set initial state
                updateButtonState();

                // Update saat korong berubah
                korongSelect.addEventListener('change', updateButtonState);
            }

            // Tambahkan event listener untuk form submit (hanya jika form ada)
            const statusForm = document.getElementById('status-form');
            if (statusForm && !isDataProcessed) {
                statusForm.addEventListener('submit', validateFormSubmit);
            }

            // Hanya jalankan jika ada kandidat dan korong sudah dipilih
            if (document.querySelector('.chat-list.active-chat')) {
                // Inisialisasi - set link edit untuk warga pertama
                const firstWarga = document.querySelector('.chat-list.active-chat');
                if (firstWarga) {
                    const nik = firstWarga.getAttribute('data-nik');
                    updateEditLink(nik);
                    currentNik = nik;
                    
                    // Hanya update button states jika data belum diproses
                    if (!isDataProcessed) {
                        updateButtonStates();
                    }
                }

                // Event listener untuk klik pada daftar warga
                document.querySelectorAll('.chat-user').forEach(function(chatUser) {
                    chatUser.addEventListener('click', function(e) {
                        e.preventDefault();

                        const userId = this.getAttribute('data-user-id');
                        const nik = this.getAttribute('data-nik');

                        // Remove active class from all chat users
                        document.querySelectorAll('.chat-user').forEach(function(user) {
                            user.classList.remove('active-chat-user');
                        });

                        // Add active class to clicked user
                        this.classList.add('active-chat-user');

                        // Update active chat
                        document.querySelectorAll('.chat-list').forEach(function(chat) {
                            chat.classList.remove('active-chat');
                        });

                        const activeChat = document.querySelector(
                            `.chat-list[data-user-id="${userId}"]`);
                        if (activeChat) {
                            activeChat.classList.add('active-chat');
                        }

                        // Update link edit dan current nik
                        updateEditLink(nik);
                        currentNik = nik;
                        
                        // Hanya update button states jika data belum diproses
                        if (!isDataProcessed) {
                            updateButtonStates();
                        }

                        console.log(`Kandidat aktif: ${nik}`);
                    });
                });

                // Event listener untuk tombol terima dan tolak (hanya jika data belum diproses)
                if (!isDataProcessed) {
                    const btnTerima = document.getElementById('btn-terima');
                    const btnTolak = document.getElementById('btn-tolak');

                    if (btnTerima) {
                        btnTerima.addEventListener('click', function(e) {
                            e.preventDefault();
                            updateStatus('terima');
                        });
                    }

                    if (btnTolak) {
                        btnTolak.addEventListener('click', function(e) {
                            e.preventDefault();
                            updateStatus('tolak');
                        });
                    }
                }
            }

            // Initial check for processed status - update alert dan button
            if (!isDataProcessed) {
                updateStatusAlert();
            }
        });
    </script>
@endsection