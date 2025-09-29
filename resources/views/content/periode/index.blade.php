@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data Periode Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Periode Bantuan</li>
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
                            <h5 class="mb-0">Data Periode</h5>
                            @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Nagari']))
                                <a href="{{ route('periode-create') }}" class="btn btn-primary">Tambah Data</a>
                            @endif
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config"
                                class="table border table-striped table-bordered text-nowrap align-middle">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Periode</th>
                                        <th>Masa Periode</th>
                                        <th>Nama Bantuan</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    @foreach ($periode as $index => $item)
                                        <!-- start row -->
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->nama_periode }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tgl_mulai)->translatedFormat('d F Y') }} -
                                                {{ \Carbon\Carbon::parse($item->tgl_selesai)->translatedFormat('d F Y') }}
                                            </td>
                                            <td>{{ $item->bantuan->nama_bantuan }}</td>
                                            <td>{{ ucfirst($item->status) }}</td>
                                            <td>
                                                <div class="action-btn">
                                                    @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Kasi Kesejahteraan']))
                                                    <a href="{{ route('periode-kriteria', $item->id) }}"
                                                        class="text-primary edit">
                                                        <i class="ti ti-eye fs-7"></i>
                                                    </a>
                                                    @endif
                                                    @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Nagari']))
                                                        <a href="{{ route('periode-edit', $item->id) }}"
                                                            class="text-warning edit">
                                                            <i class="ti ti-edit fs-7"></i>
                                                        </a>

                                                        <a href="{{ route('periode-delete', $item->id) }}"
                                                            data-url="{{ route('periode-delete', $item->id) }}"
                                                            class="btn-delete text-dark delete edit">
                                                            <i class="ti ti-trash fs-7"></i>
                                                        </a>
                                                    @endif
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
@endsection
