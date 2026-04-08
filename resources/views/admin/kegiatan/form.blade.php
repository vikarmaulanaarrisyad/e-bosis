<x-modal data-backdrop="static" data-keyboard="false" size="modal-lg">
    <x-slot name="title">
        <div class="d-flex align-items-center">
            <i class="fas fa-folder-plus text-primary mr-2"></i>
            <span>Tambah Kategori</span>
        </div>
    </x-slot>

    @method('POST')

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="kode_kegiatan" class="font-weight-semibold">
                    Kode Kegiatan <span class="text-danger">*</span>
                </label>
                <input type="text" name="kode_kegiatan" id="kode_kegiatan" class="form-control"
                    placeholder="Contoh: 2.1.1" autocomplete="off">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="nama_kegiatan" class="font-weight-semibold">
                    Nama Kegiatan <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control"
                    placeholder="Contoh: Penyusunan Program Semester" autocomplete="off">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="deskripsi_kegiatan" class="font-weight-semibold">
                    Deskripsi
                </label>
                <textarea id="deskripsi_kegiatan" name="deskripsi_kegiatan" class="form-control" rows="6"
                    placeholder="Tulis deskripsi kegiatan..."></textarea>
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <div class="d-flex justify-content-between w-100">
            <small class="text-muted">
                Field bertanda <span class="text-danger">*</span> wajib diisi
            </small>

            <div>
                <button type="button" data-dismiss="modal" class="btn btn-sm btn-danger mr-2">
                    <i class="fas fa-times"></i> Batal
                </button>

                <button type="button" onclick="submitForm(this.form)" class="btn btn-sm btn-success" id="submitBtn">
                    <span id="spinner-border" class="spinner-border spinner-border-sm d-none"></span>
                    <i class="fas fa-save mr-1"></i>
                    Simpan
                </button>
            </div>
        </div>
    </x-slot>
</x-modal>
