@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data Warga</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Data Warga</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="datatables">
        <!-- basic table -->
        <div class="row">
            <div class="col-12">
                <!-- start Zero Configuration -->
                <div class="card">
                    <div class="card-body">
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Nagari','Kasi Kesejahteraan']))
                                <form method="GET" action="{{ route('warga-index') }}" class="mb-0">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-12">
                                            <select name="id_korong" id="id_korong" class="form-select"
                                                onchange="this.form.submit()">
                                                <option value="">-- Semua Korong --</option>
                                                @foreach ($korongs as $korong)
                                                    <option value="{{ $korong->id }}"
                                                        {{ request('id_korong') == $korong->id ? 'selected' : '' }}>
                                                        {{ $korong->nama_korong }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            @endif
                            <div class="ms-auto d-flex align-items-center gap-3">
                                @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Korong']))
                                    <div class="d-flex">
                                        <a href="{{ route('warga-create') }}" class="btn btn-primary me-1">Tambah Data</a>
                                        <button type="button" class="btn btn-success rounded-circle round-48 px-2"
                                            data-bs-toggle="modal" data-bs-target="#samedata-modal"><i
                                                class="fs-7 ti ti-file-description"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config"
                                class="table border table-striped table-bordered text-nowrap align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Korong</th>
                                        <th>Telepon</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($warga as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-6">
                                                    @if ($item->foto)
                                                        <img src="{{ url('images/private/warga/' . $item->foto) }}"
                                                            width="45" class="rounded-circle" />
                                                    @else
                                                        @php
                                                            $colors = [
                                                                'bg-primary',
                                                                'bg-secondary',
                                                                'bg-success',
                                                                'bg-danger',
                                                                'bg-warning',
                                                                'bg-info',
                                                                'bg-dark',
                                                            ];
                                                            $randomColor = $colors[array_rand($colors)];
                                                        @endphp
                                                        <div class="rounded-circle {{ $randomColor }} text-white d-flex align-items-center justify-content-center"
                                                            style="width: 45px; height: 45px;">
                                                            <span>{{ strtoupper(substr($item->nama, 0, 1)) }}</span>
                                                        </div>
                                                    @endif
                                                    <h6 class="mb-0">{{ $item->nama }}</h6>
                                                </div>
                                            </td>
                                            <td>{{ $item->nik }}</td>
                                            <td>{{ $item->korong->nama_korong }}</td>
                                            <td>{{ $item->telepon }}</td>
                                            <td>
                                                <div class="action-btn">
                                                    <a href="{{ route('warga-show', $item->nik) }}"
                                                        class="text-primary edit">
                                                        <i class="ti ti-eye fs-7"></i>
                                                    </a>
                                                    @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Korong']))
                                                        <a href="{{ route('warga-edit', $item->nik) }}"
                                                            class="text-warning edit">
                                                            <i class="ti ti-edit fs-7"></i>
                                                        </a>
                                                    
                                                        <a href="{{ route('warga-delete', $item->nik) }}"
                                                            data-url="{{ route('warga-delete', $item->nik) }}"
                                                            class="btn-delete text-dark delete edit">
                                                            <i class="ti ti-trash fs-7"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
                <!-- end Zero Configuration -->
            </div>
        </div>
        <div class="modal fade" id="samedata-modal" tabindex="-1" aria-labelledby="exampleModalLabel1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header d-flex align-items-center">
                        <h4 class="modal-title" id="exampleModalLabel1">
                            Export/Import File Excel
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('warga-import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="control-label">Unduh Template Excel:</label>
                                <a href="{{ route('warga-export') }}" class="btn btn-success" download>
                                    <i class="fas fa-download me-2"></i> Unduh
                                </a>
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="control-label">Upload File Excel:</label>
                                <input type="file" class="form-control" name="file" />
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">
                                    Import
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
