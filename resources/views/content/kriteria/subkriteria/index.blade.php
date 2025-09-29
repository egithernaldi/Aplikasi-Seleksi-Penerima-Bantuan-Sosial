@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data SubKriteria Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href= "{{route('kriteria-index')}}">Kriteria</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">SubKriteria</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="px-4 py-3 border-bottom">
                    <h5 class="card-title fw-semibold mb-0">Tambah SubKategori</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('subkriteria-store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" value="{{ $kriteria->id }}" name="id_kriteria">
                        <div class="mb-3">
                            <label for="nama_sub" class="form-label">Nama SubKategori</label>
                            <input type="text" class="form-control" name="nama_sub" id="nama_sub">
                        </div>
                        <div class="mb-3">
                            <label for="nilai" class="form-label">Nilai SubKategori</label>
                            <input type="text" class="form-control" name="nilai" id="nilai">
                        </div>
                        <div class="center">
                            <div class="col-sm-3"></div>
                            <div class="col-sm-9 d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">Tambah</button>
                                <a href="{{ route('kriteria-index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <!-- basic table -->
            <div class="row">
                <div class="datatables">
                    <!-- start Zero Configuration -->
                    <div class="card">
                        <div class="px-4 py-3 border-bottom">
                            <h4 class="card-title fw-semibold mb-0">Data Kriteria: {{ $kriteria->nama_kriteria }}
                                ({{ $kriteria->jenis }})
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" style="overflow-x: auto; overflow-y: hidden;"">
                                <table id="zero_config"
                                    class="table border table-striped table-bordered text-nowrap align-middle">
                                    <thead>
                                        <!-- start row -->
                                        <tr>
                                            <th>No</th>
                                            <th>Nama SubKriteria</th>
                                            <th>Nilai SubKriteria</th>
                                            <th>Action</th>
                                        </tr>
                                        <!-- end row -->
                                    </thead>
                                    <tbody>
                                        @foreach ($subkriteria as $index => $item)
                                            <!-- start row -->
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $item->nama_sub }}</td>
                                                <td>{{ $item->nilai }}</td>

                                                <td>
                                                    <div class="action-btn">
                                                        {{-- <a href="{{ route('subkriteria-edit', $item->id) }}"
                                                            class="btn-edit text-warning edit">
                                                            <i class="ti ti-edit fs-7"></i>
                                                        </a> --}}

                                                        <a href="{{ route('subkriteria-delete', $item->id) }}"
                                                            data-url="{{ route('subkriteria-delete', $item->id) }}"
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
    </div>
    </div>
@endsection
