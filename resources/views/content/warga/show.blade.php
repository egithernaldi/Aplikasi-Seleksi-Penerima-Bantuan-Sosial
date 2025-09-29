@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Detail Data Warga</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Detail Data Warga</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link position-relative rounded-0 active d-flex align-items-center justify-content-center bg-transparent fs-3 py-4"
                    id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button"
                    role="tab" aria-controls="pills-profile" aria-selected="true">
                    <i class="ti ti-user-circle me-2 fs-6"></i>
                    <span class="d-none d-md-block">Profile</span>
                </button>
            </li>
        </ul>
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-profile" role="tabpanel"
                    aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="row">
                        <!-- Foto Profil -->
                        <div class="col-lg-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-semibold">Foto Profil</h5>
                                    <div class="text-center">
                                        @if ($warga->foto && file_exists(public_path('images/private/warga/' . $warga->foto)))
                                            <img src="{{ url('images/private/warga/' . $warga->foto) }}"
                                                alt="Foto {{ $warga->nama }}" class="img-fluid rounded-circle" width="120"
                                                height="120">
                                        
                                        @else
                                            <img src="{{ asset('template/images/profile/user-1.jpg') }}"
                                                alt="Foto {{ $warga->nama }}" class="img-fluid rounded-circle" width="120"
                                                height="120">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Diri Warga -->
                        <div class="col-lg-8 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-semibold">Data Diri Warga</h5>
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <tbody>
                                                <tr>
                                                    <td width="40%" class="ps-0">Nama</td>
                                                    <td>: {{ $warga->nama }}  @if($warga->status == 'perwakilan')
                                                        <span class="badge bg-success">Perwakilan</span>
                                                    @elseif($warga->status == 'bukan perwakilan')
                                                        <span class="badge bg-danger">Bukan Perwakilan</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst($warga->status) }}</span>
                                                    @endif</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="ps-0">Nomor Induk Kependudukan (NIK)</td>
                                                    <td>: {{ $warga->nik }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="ps-0">Nomor Kartu Keluarga</td>
                                                    <td>: {{ $warga->no_kk }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Informasi Warga -->
                        <div class="col-12">
                            <div class="card w-100 position-relative overflow-hidden mb-0">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-semibold">Detail Informasi Warga</h5>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="table-responsive">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="40%" class="ps-0">Jenis Kelamin</td>
                                                            <td>: {{ ucfirst($warga->jekel) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="ps-0">Tanggal Lahir</td>
                                                            <td>: {{ date('d-m-Y', strtotime($warga->tgl_lahir)) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="ps-0">Alamat</td>
                                                            <td>: {{ $warga->alamat }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="table-responsive">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="40%" class="ps-0">Tempat Lahir</td>
                                                            <td>: {{ $warga->tmp_lahir }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="ps-0">Telepon</td>
                                                            <td>: {{ $warga->telepon }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="ps-0">Korong</td>
                                                            <td>: {{ $warga->korong->nama_korong }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center justify-content-end mt-4 gap-6">
                                                @if(auth()->user()->role === 'Wali Korong')
                                                    <a href="{{ route('warga-edit', $warga->nik) }}" class="btn btn-primary">Edit</a>
                                                @endif
                                                <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
                                            </div>
                                            <div class="mt-2 text-start">
                                                <small class="text-danger">
                                                    <i class="ti ti-info-circle me-1"></i>
                                                    Jika terjadi sesuatu pada warga ini yang menyebabkan tidak dapat lagi menjadi perwakilan keluarga, silakan pilih pengganti pada tabel anggota keluarga di bawah.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card w-100 position-relative overflow-hidden mb-0">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title fw-semibold mb-0">Data Anggota Keluarga</h5>
                                        @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Korong']))
                                            <a href="{{ route('warga-keluarga', $warga->nik) }}" class="btn btn-primary">Tambah Data</a>
                                        @endif
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>NIK</th>
                                                    <th>Jenis Kelamin</th>
                                                    <th>Tempat Lahir</th>
                                                    <th>Tanggal Lahir</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                                @forelse($anggotaKeluarga as $i => $anggota)
                                                    <tr>
                                                        <td>{{ $i+1 }}</td>
                                                        <td>{{ $anggota->nama }}</td>
                                                        <td>{{ $anggota->nik }}</td>
                                                        <td>{{ ucfirst($anggota->jekel) }}</td>
                                                        <td>{{ $anggota->tmp_lahir }}</td>
                                                        <td>{{ date('d-m-Y', strtotime($anggota->tgl_lahir)) }}</td>
                                                        <td>
                                                            @if($anggota->status == 'perwakilan')
                                                                <span class="badge bg-success">Perwakilan</span>
                                                            @elseif($anggota->status == 'bukan perwakilan')
                                                                <span class="badge bg-danger">Bukan Perwakilan</span>
                                                            @else
                                                                <span class="badge bg-secondary">{{ ucfirst($anggota->status) }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('warga-edit', $anggota->nik) }}"
                                                                class="text-warning edit">
                                                                <i class="ti ti-edit fs-7"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center">Tidak ada data anggota keluarga.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection