<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">Edit Data Bantuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editContactForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="edit-contact-box">
                        <div class="edit-contact-content">
                            <input type="hidden" id="edit-id" name="id">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Bantuan</label>
                                        <input type="text" id="edit-nama_bantuan" name="nama_bantuan"
                                            class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Besar Bantuan</label>
                                        <input type="number" id="edit-besar_bantuan" name="besar_bantuan" class="form-control"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Satuan</label>
                                        <input type="text" id="edit-satuan" name="satuan" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Keterangan</label>
                                        <input type="text" id="edit-keterangan" name="keterangan" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success rounded-pill">Save</button>
                    <button type="button" class="btn bg-danger-subtle text-danger rounded-pill"
                        data-bs-dismiss="modal">Discard</button>
                </div>
            </form>
        </div>
    </div>
</div>
