@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Data Anggota Keluarga <span
                    class="text-primary fst-italic">{{ $warga->nama }}</span></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Data Anggota Keluarga</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link position-relative rounded-0 active d-flex align-items-center justify-content-center bg-transparent fs-3 py-4"
                    id="pills-account-tab" data-bs-toggle="pill" data-bs-target="#pills-account" type="button"
                    role="tab" aria-controls="pills-account" aria-selected="true">
                    <i class="ti ti-user-circle me-2 fs-6"></i>
                    <span class="d-none d-md-block">Data</span>
                </button>
            </li>
        </ul>
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-account" role="tabpanel"
                    aria-labelledby="pills-account-tab" tabindex="0">
                    <form id="userForm" action="{{ route('warga-store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Upload Foto Profil -->
                            <div class="col-lg-4 d-flex align-items-stretch">
                                <div class="card w-100 position-relative overflow-hidden">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Foto Warga</h5>
                                        <div class="text-center">
                                            <img id="previewImage" src="{{ asset('template/images/profile/user-1.jpg') }}"
                                                alt="" class="img-fluid rounded-circle" width="120"
                                                height="120">
                                            <div class="d-flex align-items-center justify-content-center my-4 gap-6">
                                                <input type="file" id="fileUpload" class="d-none" name="foto"
                                                    accept=".jpg, .jpeg, .png" onchange="previewFile()">
                                                <button class="btn btn-primary"
                                                    onclick="document.getElementById('fileUpload').click(); return false;">Upload</button>
                                                <button class="btn bg-danger-subtle text-danger" type="reset"
                                                    onclick="resetPreview()">Reset</button>
                                            </div>
                                            <p class="mb-0">Format JPG, JPEG dan PNG. Maks.Ukuran 1MB</p>
                                            @error('foto')
                                                <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Atur Password Baru -->
                            <div class="col-lg-8 d-flex align-items-stretch">
                                <div class="card w-100 position-relative overflow-hidden">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Data Diri Warga</h5>
                                        <div class="mb-3">
                                            <label for="exampleInputname1" class="form-label">Nama Kepala Keluaga</label>
                                            <input type="text" class="form-control" name="nama" id="exampleInputname1"
                                                placeholder="Budi Saputra">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputnik" class="form-label">Nomor Induk Kependudukan
                                                (NIK)</label>
                                            <input type="text" class="form-control" name="nik" id="exampleInputnik"
                                                placeholder="12345678910">
                                        </div>
                                        <div>
                                            <label for="exampleInputnkk" class="form-label">Nomor Kartu Keluarga</label>
                                            <input type="text" class="form-control" name="no_kk" id="exampleInputnkk"
                                                value="{{ $warga->no_kk }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                                    <input type="hidden" name="status" value="atur">

                            <!-- Detail Pengguna Baru -->
                            <div class="col-12">
                                <div class="card w-100 position-relative overflow-hidden mb-0">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Detail Data Warga</h5>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Jenis Kelamin</label>
                                                    <select class="form-select" name="jekel" required>
                                                        <option value="" selected>--Pilih--</option>
                                                        <option value="laki-laki">Laki-laki</option>
                                                        <option value="perempuan">Perempuan</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputtext" class="form-label">Tanggal Lahir</label>
                                                    <input type="date" class="form-control" name="tgl_lahir"
                                                        id="exampleInputtext" required>
                                                </div>

                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="exampleInputtext1" class="form-label">Tempat Lahir</label>
                                                    <input type="text" class="form-control" name="tmp_lahir"
                                                        id="exampleInputtext1" placeholder="Padang" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputtext3" class="form-label">Telepon</label>
                                                    <input type="text" class="form-control" name="telepon"
                                                        id="exampleInputtext3" placeholder="Telepon">
                                                </div>
                                                @if (in_array(auth()->user()->role, ['Sekretaris Nagari']))
                                                    <div class="mb-3">
                                                        <label class="form-label">Korong</label>
                                                        <select class="form-select" name="id_korong" required>
                                                            <option value="" selected>--Pilih--</option>
                                                            @foreach ($korong as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ $item->nama_korong }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputtext4" class="form-label">Alamat</label>
                                                <textarea class="form-control" name="alamat" id="exampleInputtext4" placeholder="" rows="3"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center justify-content-end mt-4 gap-6">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <button type="button" class="btn bg-danger-subtle text-danger"
                                                        onclick="window.location.reload()">Batal</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        // Preview Image dan Validasi
        function previewFile() {
            const file = document.getElementById('fileUpload').files[0];
            const preview = document.getElementById('previewImage');
            const reader = new FileReader();

            if (file) {
                // Validasi ukuran file (2MB = 2097152 bytes)
                if (file.size > 2097152) {
                    showStyledAlert('error', 'Ukuran foto tidak boleh melebihi 2MB!');
                    document.getElementById('fileUpload').value = '';
                    return;
                }

                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    showStyledAlert('error', 'Format foto harus JPG, JPEG, atau PNG!');
                    document.getElementById('fileUpload').value = '';
                    return;
                }

                reader.addEventListener("load", function() {
                    preview.src = reader.result;
                }, false);
                reader.readAsDataURL(file);
            }
        }

        function resetPreview() {
            const preview = document.getElementById('previewImage');
            preview.src = "{{ asset('template/images/profile/user-10.jpg') }}";
            document.getElementById('fileUpload').value = '';
        }
    </script>
@endsection
