@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data Kandidat Penerima Bantuan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Kandidat Penerima Bantuan</li>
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
                            <h5 class="mb-0">Data Kandidat Penerima Bantuan</h5>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config"
                                class="table border table-striped table-bordered text-nowrap align-middle">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Periode</th>
                                        <th>Tanggal Pelaksanaan</th>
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
                                            <td>{{ \Carbon\Carbon::parse($item->tgl_mulai)->format('d F Y') }} -
                                                {{ \Carbon\Carbon::parse($item->tgl_selesai)->format('d F Y') }}</td>
                                            <td>{{ $item->bantuan->nama_bantuan }}</td>
                                            <td>{{ ucfirst($item->status) }}</td>
                                            <td>
                                                <div class="action-btn">
                                                    @if (in_array(auth()->user()->role, ['Wali Korong']))
                                                        {{-- Tampilkan icon + hanya jika belum ada kandidat --}}
                                                            <a href="{{ route('kandidat-show', $item->id) }}"
                                                                class="text-primary edit">
                                                                <i class="ti ti-plus fs-7"></i>
                                                            </a>
                                                        
                                                    @endif
                                                    @if (in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Nagari', 'Wali Korong']))
                                                        {{-- Tampilkan icon mata hanya jika ada kandidat --}}
                                                        @if ($periodeWithKandidats[$item->id])
                                                            @if ($idKorong)
                                                                <a href="{{ route('kandidat-detail', ['id' => $item->id, 'id_korong' => $idKorong]) }}"
                                                                    class="text-success edit">
                                                                    <i class="ti ti-eye fs-7"></i>
                                                                </a>
                                                            @else
                                                                <a href="{{ route('kandidat-detail', $item->id) }}"
                                                                    class="text-success edit">
                                                                    <i class="ti ti-eye fs-7"></i>
                                                                </a>
                                                            @endif
                                                        @endif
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
