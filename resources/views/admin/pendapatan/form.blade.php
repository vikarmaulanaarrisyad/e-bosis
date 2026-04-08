<x-modal data-backdrop="static" data-keyboard="false" size="modal-lg">
    <x-slot name="title">
        <div class="d-flex align-items-center">
            <i class="fas fa-folder-plus text-primary mr-2"></i>
            <span>Tambah Kategori / Pendapatan</span>
        </div>
    </x-slot>

    @method('POST')

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="nama_pendapatan" class="font-weight-semibold">
                    Nama Pendapatan <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_pendapatan" id="nama_pendapatan" class="form-control"
                    placeholder="Contoh: Sumbangan BOS" autocomplete="off">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="nominal" class="font-weight-semibold">
                    Nominal <span class="text-danger">*</span>
                </label>
                <input type="text" name="nominal" id="nominal" class="form-control" placeholder="Contoh: 2500000"
                    autocomplete="off" onkeyup="format_uang(this)">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="keterangan" class="font-weight-semibold">
                    Keterangan
                </label>
                <textarea id="keterangan" name="keterangan" class="form-control" rows="3"
                    placeholder="Tulis keterangan pendapatan..."></textarea>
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
