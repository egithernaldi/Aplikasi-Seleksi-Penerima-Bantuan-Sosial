@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data Kriteria Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Kriteria Bantuan</li>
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
                            <h5 class="mb-0">Data Kriteria Bantuan</h5>
                            <a href="javascript:void(0)" class="btn btn-primary d-flex align-items-center px-3 gap-6"
                                id="btn-add-contact">
                                <span class="d-none d-md-block font-weight-medium fs-3">Tambah Data</span>
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config"
                                class="table border table-striped table-bordered text-nowrap align-middle">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kriteria</th>
                                        <th>Jenis Kriteria</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    @foreach ($kriteria as $index => $item)
                                        <!-- start row -->
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->nama_kriteria }}</td>
                                            <td>{{ ucfirst($item->jenis) }}</td>
                                            <td>
                                                @php
                                                    $hasSubkriteria =
                                                        \App\Models\SubKriteria::where(
                                                            'id_kriteria',
                                                            $item->id,
                                                        )->count() > 0;
                                                @endphp
                                                @if ($hasSubkriteria)
                                                    <span class="badge bg-success">Memiliki Subkriteria</span>
                                                @else
                                                    <span class="badge bg-warning">Belum Ada Subkriteria</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-btn">

                                                    <a href="{{ route('kriteria-show', $item->id) }}"
                                                        class="text-primary edit">
                                                        <i class="ti ti-eye fs-7"></i>
                                                    </a>
                                                    <a href="{{ route('kriteria-edit', $item->id) }}"
                                                        class="btn-edit text-warning edit">
                                                        <i class="ti ti-edit fs-7"></i>
                                                    </a>
                                                    <a href="{{ route('kriteria-delete', $item->id) }}"
                                                        data-url="{{ route('kriteria-delete', $item->id) }}"
                                                        class="btn-delete text-dark delete edit">
                                                        <i class="ti ti-trash fs-7"></i>
                                                    </a>

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <!-- end row -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- end Zero Configuration -->
            </div>
        </div>
    </div>
    @include('content.kriteria.create')
    @include('content.kriteria.edit')
@endsection
