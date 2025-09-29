@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Manajemen Profil Pengguna</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Manajemen Profil Pengguna</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="mb-1">{{ $users->where('role', 'Wali Nagari')->count() }}</h4>
                    <p class="mb-0 text-muted">Wali Nagari</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="mb-1">{{ $users->where('role', 'Sekretaris Nagari')->count() }}</h4>
                    <p class="mb-0 text-muted">Sekretaris Nagari</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="mb-1">{{ $users->where('role', 'Wali Korong')->count() }}</h4>
                    <p class="mb-0 text-muted">Wali Korong</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="mb-1">{{ $users->where('role', 'Kasi Kesejahteraan')->count() }}</h4>
                    <p class="mb-0 text-muted">Kasi Kesejahteraan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <a href="{{ route('profile-create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Tambah Pengguna
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config" class="table border table-striped table-bordered text-nowrap align-middle">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="25%">Nama & Kontak</th>
                                        <th width="20%">Jabatan</th>
                                        <th width="15%">Wilayah Kerja</th>
                                        <th width="15%">Status</th>
                                        <th width="10%">TTD</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $index => $item)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            
                                            <!-- Nama & Kontak -->
                                            <td>
                                                <div>
                                                    <h6 class="mb-1 fw-semibold">{{ $item->nama }}</h6>
                                                    <div class="mb-1">
                                                        <small class="text-muted">{{ $item->email }}</small>
                                                    </div>
                                                    
                                                </div>
                                            </td>

                                            <!-- Jabatan -->
                                            <td>
                                                <div class="fw-semibold mb-1">{{ $item->role }}</div>
                                                <small class="text-muted">ID: {{ $item->id }}</small>
                                            </td>

                                            <!-- Wilayah Kerja -->
                                            <td>
                                                @if($item->role == 'Wali Korong')
                                                    @if($item->korong)
                                                        <div class="fw-semibold text-dark">{{ $item->korong->nama_korong }}</div>
                                                        <small class="text-muted">Korong</small>
                                                    @else
                                                        <div class="text-warning">Korong belum ditentukan</div>
                                                        <small class="text-muted">-</small>
                                                    @endif
                                                @else
                                                    <div class="fw-semibold text-dark">Nagari</div>
                                                    <small class="text-muted">Tingkat Nagari</small>
                                                @endif
                                            </td>

                                            <!-- Status -->
                                            <td class="text-center">
                                                @if ($item->status == 0)
                                                    <span class="badge bg-warning fs-3 px-1">Belum Aktif</span>
                                                @elseif($item->status == 1)
                                                    <span class="badge bg-danger fs-3 px-1">Ditangguhkan</span>
                                                @elseif($item->status == 2)
                                                    <span class="badge bg-success fs-3 px-1">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary fs-3 px-1">Tidak Diketahui</span>
                                                @endif
                                                <div class="mt-1">
                                                    <small class="text-muted">
                                                        {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                                    </small>
                                                </div>
                                            </td>

                                            <!-- Tanda Tangan -->
                                            <td class="text-center">
                                                @if($item->ttd)
                                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ttdModal{{ $item->id }}">
                                                        <i class="ti ti-eye"></i>
                                                    </button>
                                                    
                                                    <!-- Modal TTD -->
                                                    <div class="modal fade" id="ttdModal{{ $item->id }}" tabindex="-1">
                                                        <div class="modal-dialog modal-sm">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title">Tanda Tangan - {{ $item->nama }}</h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <img src="{{ asset('images/private/users/' . $item->ttd) }}" 
                                                                         alt="TTD {{ $item->nama }}" class="img-fluid rounded border">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            <!-- Aksi -->
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('profile-edit', $item->id) }}"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="ti ti-edit"></i>
                                                    </a>
                                                    <button data-url="{{ route('profile-delete', $item->id) }}"
                                                        class="btn-delete btn btn-danger btn-sm">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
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
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#zero_config').DataTable({
                "pageLength": 10,
                "responsive": true,
                "order": [[ 0, "asc" ]],
                "columnDefs": [
                    { "orderable": false, "targets": [5, 6] }, // TTD dan Action columns
                    { "searchable": false, "targets": [0, 5, 6] } // No, TTD, dan Action tidak bisa disearch
                ]
            });

            // Debug: Cek struktur tabel
            console.log('Total columns:', table.columns().count());
            table.columns().every(function(index) {
                console.log('Column ' + index + ':', $(this.header()).text());
            });
        });
    </script>
@endsection