@extends('app')

@section('content')
    <div class="card shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <h4 class="fw-semibold mb-0">Tambah Pengguna Baru</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Pengguna Baru</li>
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
                    <form id="userForm" action="{{ route('profile-store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Upload Tanda Tangan -->
                            <div class="col-lg-6 d-flex align-items-stretch">
                                <div class="card w-100 position-relative overflow-hidden">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Tanda Tangan</h5>
                                        <div class="text-center">
                                            <img
                                                id="previewImage"
                                                alt="" class="img-fluid" width="120"
                                                height="120"
                                                @if(old('ttd')) src="{{ old('ttd') }}" @endif
                                            >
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
                                        <h5 class="card-title fw-semibold">Atur Password Baru</h5>
                                        <div class="mb-3 form-group">
                                            <label class="form-label">Password</label>
                                            <div class="controls">
                                                <input type="password" name="password" class="form-control" placeholder="********" required
                                                    data-validation-required-message="This field is required" />
                                            </div>
                                        </div>
                                        <div class="mb-3 form-group">
                                            <label class="form-label">Konfirmasi Password</label>
                                            <div class="controls">
                                                <input type="password" name="password2" placeholder="********"
                                                    data-validation-match-match="password" class="form-control" required />
                                                @error('password2')
                                                    <div class="text-danger mt-2">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail Pengguna Baru -->
                            <div class="col-12">
                                <div class="card w-100 position-relative overflow-hidden mb-0">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-semibold">Detail Pengguna Baru</h5>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                
                                                <div class="mb-3">
                                                    <label for="exampleInputtext" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" name="nama"
                                                        id="exampleInputtext" placeholder="Budi Saputra" required
                                                        value="{{ old('nama') }}">
                                                    @error('nama')
                                                        <div class="text-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Role</label>
                                                    <select class="form-select" name="role" id="role" required>
                                                        <option value="" @if(old('role') == '') selected @endif>--Pilih--</option>
                                                        <option value="Sekretaris Nagari" @if(old('role') == 'Sekretaris Nagari') selected @endif>Sekretaris Nagari</option>
                                                        <option value="Wali Nagari" @if(old('role') == 'Wali Nagari') selected @endif>Wali Nagari</option>
                                                        <option value="Wali Korong" @if(old('role') == 'Wali Korong') selected @endif>Wali Korong</option>
                                                        <option value="Kasi Kesejahteraan" @if(old('role') == 'Kasi Kesejahteraan') selected @endif>Kasi Kesejahteraan</option>
                                                    </select>
                                                    @error('role')
                                                        <div class="text-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <!-- Dropdown Korong -->
                                                <div class="mb-3" id="korongField" style="display: none;">
                                                    <label for="id_korong" class="form-label">Pilih Korong</label>
                                                    <select class="form-select" name="id_korong" id="id_korong">
                                                        <option value="" @if(old('id_korong') == '') selected @endif>--Pilih Korong--</option>
                                                        @foreach ($korongs as $korong)
                                                            <option value="{{ $korong->id }}" @if(old('id_korong') == $korong->id) selected @endif>{{ $korong->nama_korong }}</option>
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
                                                        id="exampleInputtext1" placeholder="info@example.com" required
                                                        value="{{ old('email') }}">
                                                    @error('email')
                                                        <div class="text-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputtext3" class="form-label">Telepon</label>
                                                    <input type="text" class="form-control" name="telepon"
                                                        id="exampleInputtext3" placeholder="Telepon"
                                                        value="{{ old('telepon') }}">
                                                    @error('telepon')
                                                        <div class="text-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="exampleInputtext4" class="form-label">Alamat</label>
                                                    <input type="text" class="form-control" name="alamat"
                                                        id="exampleInputtext4" placeholder=""
                                                        value="{{ old('alamat') }}">
                                                    @error('alamat')
                                                        <div class="text-danger mt-2">{{ $message }}</div>
                                                    @enderror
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

        

        // Dropdown Korong
        function toggleKorongField() {
            const korongField = document.getElementById('korongField');
            const korongSelect = document.getElementById('id_korong');
            const roleValue = document.getElementById('role').value;
            if (roleValue === 'Wali Korong') {
                korongField.style.display = 'block';
                korongSelect.setAttribute('required', 'required');
            } else {
                korongField.style.display = 'none';
                korongSelect.removeAttribute('required');
                korongSelect.value = ''; // Reset pilihan korong
            }
        }

        document.getElementById('role').addEventListener('change', toggleKorongField);

        // On page load, set korong field visibility based on old value
        document.addEventListener('DOMContentLoaded', function() {
            toggleKorongField();
        });
    </script>
@endsection