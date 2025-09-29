@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Ubah Data Pengguna Sistem</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Ubah Data Pengguna</li>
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
                    <span class="d-none d-md-block">Account</span>
                </button>
            </li>
        </ul>
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-account" role="tabpanel"
                    aria-labelledby="pills-account-tab" tabindex="0">
                    <form id="userForm" action="{{ route('profile-update', $users->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Upload Tanda Tangan -->
                            <div class="col-lg-6 d-flex align-items-stretch">
                                <div class="card w-100 position-relative overflow-hidden">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Tanda Tangan</h5>
                                        <div class="text-center">
                                            <img id="previewImage" src="{{ url('images/private/users/' . $users->ttd) }}"
                                                alt="" class="img-fluid" width="120"
                                                height="120">
                                            <div class="d-flex align-items-center justify-content-center my-4 gap-6">
                                                <input type="file" id="fileUpload" class="d-none" name="ttd"
                                                    accept=".jpg, .jpeg, .png" onchange="previewFile()">
                                                <button class="btn btn-primary"
                                                    onclick="document.getElementById('fileUpload').click(); return false;">Upload</button>
                                                <button class="btn bg-danger-subtle text-danger" type="reset"
                                                    onclick="resetPreview()">Reset</button>
                                            </div>
                                            <p class="mb-0">Format JPG, JPEG dan PNG. Maks.Ukuran 2MB</p>
                                            @error('ttd')
                                                <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Atur Password Baru -->
                            <div class="col-lg-6 d-flex align-items-stretch">
                                <div class="card w-100 position-relative overflow-hidden">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Ubah Password</h5>
                                        <div class="mb-3 form-group">
                                            <label class="form-label">Password Lama</label>
                                            <div class="controls">
                                                <input type="password" name="old_password" class="form-control"
                                                    placeholder="********" />
                                            </div>
                                        </div>
                                        <div class="mb-3 form-group">
                                            <label class="form-label">Password Baru</label>
                                            <div class="controls">
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="********" />
                                            </div>
                                        </div>
                                        <div class="mb-3 form-group">
                                            <label class="form-label">Konfirmasi Password Baru</label>
                                            <div class="controls">
                                                <input type="password" name="password2" placeholder="********"
                                                    data-validation-match-match="password" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail Pengguna -->
                            <div class="col-12">
                                <div class="card w-100 position-relative overflow-hidden mb-0">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Detail Pengguna</h5>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="exampleInputtext" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" name="nama"
                                                        id="exampleInputtext" placeholder="Budi Saputra"
                                                        value="{{ $users->nama }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Role</label>
                                                    <select class="form-select" name="role" id="role" required>
                                                        <option value="" {{ $users->role == '' ? 'selected' : '' }}>
                                                            --Pilih--</option>
                                                        <option value="Sekretaris Nagari"
                                                            {{ $users->role == 'Sekretaris Nagari' ? 'selected' : '' }}>Sekretaris Nagari</option>
                                                        <option value="Wali Nagari"
                                                            {{ $users->role == 'Wali Nagari' ? 'selected' : '' }}>Wali Nagari
                                                        </option>
                                                        <option value="Wali Korong"
                                                            {{ $users->role == 'Wali Korong' ? 'selected' : '' }}>Wali Korong
                                                        </option>
                                                        <option value="Kasi Kesejahteraan"
                                                            {{ $users->role == 'Kasi Kesejahteraan' ? 'selected' : '' }}>Kasi Kesejahteraan
                                                        </option>
                                                    </select>
                                                </div>
                                                <!-- Dropdown Korong -->
                                                <div class="mb-3" id="korongField"
                                                    style="display: {{ $users->role == 'Wali Korong' ? 'block' : 'none' }};">
                                                    <label for="id_korong" class="form-label">Pilih Korong</label>
                                                    <select class="form-select" name="id_korong" id="id_korong"
                                                        {{ $users->role == 'Wali Korong' ? 'required' : '' }}>
                                                        <option value="" selected>--Pilih Korong--</option>
                                                        @foreach ($korongs as $korong)
                                                            <option value="{{ $korong->id }}"
                                                                {{ $users->id_korong == $korong->id ? 'selected' : '' }}>
                                                                {{ $korong->nama_korong }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('id_korong')
                                                        <div class="text-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="exampleInputtext1" class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                        id="exampleInputtext1" placeholder="info@example.com"
                                                        value="{{ $users->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputtext3" class="form-label">Telepon</label>
                                                    <input type="text" class="form-control" name="telepon"
                                                        id="exampleInputtext3" placeholder="Telepon"
                                                        value="{{ $users->telepon }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status Akun</label>
                                                    <select class="form-select" name="status" id="status" required>
                                                        <option value="" {{ $users->status == '' ? 'selected' : '' }}>
                                                            --Pilih Status--</option>
                                                        <option value="0" {{ $users->status == '0' ? 'selected' : '' }}>
                                                            Belum Diaktifkan</option>
                                                        <option value="1" {{ $users->status == '1' ? 'selected' : '' }}>
                                                            Ditangguhkan</option>
                                                        <option value="2" {{ $users->status == '2' ? 'selected' : '' }}>
                                                            Aktif</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="exampleInputtext4" class="form-label">Alamat</label>
                                                    <input type="text" class="form-control" name="alamat"
                                                        id="exampleInputtext4" placeholder=""
                                                        value="{{ $users->alamat }}">
                                                </div>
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
                    showStyledAlert('error', 'Ukuran Tanda Tangan tidak boleh melebihi 2MB!');
                    document.getElementById('fileUpload').value = '';
                    return;
                }

                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    showStyledAlert('error', 'Format Tanda Tangan harus JPG, JPEG, atau PNG!');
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
            preview.src = "{{ url('images/private/users/' . $users->ttd) }}";
            document.getElementById('fileUpload').value = '';
        }

        // Dropdown Korong
        document.getElementById('role').addEventListener('change', function() {
            const korongField = document.getElementById('korongField');
            const korongSelect = document.getElementById('id_korong');
            if (this.value === 'Wali Korong') {
                korongField.style.display = 'block';
                korongSelect.setAttribute('required', 'required');
            } else {
                korongField.style.display = 'none';
                korongSelect.removeAttribute('required');
                korongSelect.value = ''; // Reset pilihan korong
            }
        });
    </script>
@endsection