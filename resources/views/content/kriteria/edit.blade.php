<div class="modal fade" id="editKriteriaModal" tabindex="-1" role="dialog" aria-labelledby="editKriteriaModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">Edit Data Kriteria Bantuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editKriteriaForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="edit-contact-box">
                        <div class="edit-contact-content">
                            <input type="hidden" id="edit-id" name="id">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Kriteria</label>
                                        <input type="text" name="nama_kriteria" class="form-control"
                                            placeholder="Nama Kriteria" id="edit-nama_kriteria" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Bantuan</label>
                                        <select name="jenis" class="form-select" id="edit-jenis" required>
                                            <option value="">Pilih Jenis</option>
                                            <option value="benefit">Benefit</option>
                                            <option value="cost">Cost</option>
                                        </select>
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
