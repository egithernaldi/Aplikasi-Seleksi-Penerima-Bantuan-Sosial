<div class="modal fade" id="addContactModal" tabindex="-1" role="dialog" aria-labelledby="addContactModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">Tambah Data Bantuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="notes-box">
                    <div class="notes-content">
                        <form action="{{ route('bantuan-store') }}" method="POST" enctype="multipart/form-data" id="addContactForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <input type="text" name="nama_bantuan" class="form-control" placeholder="Nama Bantuan" required />
                                    @error('nama_bantuan')
                                        <span class="validation-text text-danger">{{ $message }}</span>
                                    @enderror
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <input type="number" name="besar_bantuan" class="form-control" placeholder="Besar Bantuan" required />
                                    @error('besar_bantuan')
                                        <span class="validation-text text-danger">{{ $message }}</span>
                                    @enderror
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <input type="text" name="satuan" class="form-control" placeholder="Satuan" required />
                                    @error('satuan')
                                        <span class="validation-text text-danger">{{ $message }}</span>
                                    @enderror
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <input type="text" name="keterangan" class="form-control" placeholder="Keterangan" />
                                    @error('keterangan')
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
                    <button type="button" class="btn bg-danger-subtle text-danger rounded-pill" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>