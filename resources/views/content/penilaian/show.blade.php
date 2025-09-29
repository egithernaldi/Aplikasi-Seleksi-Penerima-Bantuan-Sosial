@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Kuota Korong Penerima Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('penilaian-index') }}">Penilaian</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Korong</li>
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
                            <h5 class="mb-0">Data Kuota Korong Penerima Bantuan</h5>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config"
                                class="table border table-striped table-bordered text-nowrap align-middle">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Korong</th>
                                        <th>Kuota</th>
                                        <th>Action</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    @php
                                        $user = auth()->user();
                                    @endphp
                                    @foreach ($kuotakorong as $index => $item)
                                        @if ($user->role === 'Wali Korong')
                                            @if ($item->id_korong == $user->id_korong)
                                                <!-- start row -->
                                                <tr>
                                                    <td>1</td>
                                                    <td>{{ $item->korong->nama_korong }}</td>
                                                    <td>{{ $item->jumlah_kuota }}</td>
                                                    <td>
                                                        <div class="action-btn">
                                                            <a href="{{ route('penilaian-edit', ['id_periode' => $item->id_periode, 'id_korong' => $item->id_korong]) }}"
                                                                class="text-primary edit">
                                                                <i class="ti ti-eye fs-7"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @else
                                            <!-- start row -->
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $item->korong->nama_korong }}</td>
                                                <td>{{ $item->jumlah_kuota }}</td>
                                                <td>

                                                    <div class="action-btn">
                                                        @if ($user->role === 'Wali Korong')
                                                            <a href="{{ route('penilaian-edit', ['id_periode' => $item->id_periode, 'id_korong' => $item->id_korong]) }}"
                                                                class="text-warning edit">
                                                                <i class="ti ti-pencil fs-7"></i>
                                                            </a>
                                                        @endif
                                                        <a href="{{ route('penilaian-lihat', ['id_periode' => $item->id_periode, 'id_korong' => $item->id_korong]) }}"
                                                            class="text-primary edit">
                                                            <i class="ti ti-eye fs-7"></i>
                                                        </a>
                                                    </div>
                                                </td>

                                            </tr>
                                        @endif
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
