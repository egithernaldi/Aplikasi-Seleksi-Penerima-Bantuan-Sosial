<div class="modal fade" id="addContactModal" tabindex="-1" role="dialog" aria-labelledby="addContactModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center bg-primary">
                <h5 class="modal-title text-white">Tambah Data Kriteria Bantuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="notes-box">
                    <div class="notes-content">
                        <form action="{{ route('kriteria-store') }}" method="POST" enctype="multipart/form-data"
                            id="addContactForm">
                            @csrf
                            <div class="row">
        
                                
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Kriteria</label>
                                        <input type="text" name="nama_kriteria" class="form-control"
                                            placeholder="Nama Kriteria" required />
                                        @error('nama_kriteria')
                                            <span class="validation-text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Bantuan</label>
                                        <select name="jenis" class="form-select" required>
                                            <option value="">Pilih Jenis</option>
                                            <option value="benefit">Benefit</option>
                                            <option value="cost">Cost</option>
                                        </select>
                                        @error('jenis')
                                            <span class="validation-text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex gap-2 m-0">
                    <button type="submit" form="addContactForm" class="btn btn-success rounded-pill">Tambah</button>
                    <button type="button" class="btn bg-danger-subtle text-danger rounded-pill"
                        data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>
