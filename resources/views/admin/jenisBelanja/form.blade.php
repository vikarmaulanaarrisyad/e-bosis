<x-modal data-backdrop="static" data-keyboard="false" size="modal-lg">
    <x-slot name="title">
        <div class="d-flex align-items-center">
            <i class="fas fa-folder-plus text-primary mr-2"></i>
            <span>Tambah</span>
        </div>
    </x-slot>

    @method('POST')

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="kode_jenis_belanja" class="font-weight-semibold">
                    Kode Jenis Belanja <span class="text-danger">*</span>
                </label>
                <input type="text" name="kode_jenis_belanja" id="kode_jenis_belanja" class="form-control"
                    placeholder="Contoh: 2.1.1" autocomplete="off">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="nama_jenis_belanja" class="font-weight-semibold">
                    Nama Jenis Belanja <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_jenis_belanja" id="nama_jenis_belanja" class="form-control"
                    placeholder="Contoh: Penyusunan Program Semester" autocomplete="off">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="keterangan_jenis_belanja" class="font-weight-semibold">
                    Keterangan
                </label>
                <textarea id="keterangan_jenis_belanja" name="keterangan_jenis_belanja" class="form-control" rows="6"
                    placeholder="Tulis keterangan..."></textarea>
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
