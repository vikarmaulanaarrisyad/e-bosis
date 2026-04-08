<x-modal data-backdrop="static" data-keyboard="false" size="modal-lg">
    <x-slot name="title">
        <div class="d-flex align-items-center">
            <i class="fas fa-folder-plus text-primary mr-2"></i>
            <span>Tambah Kategori / Pendapatan</span>
        </div>
    </x-slot>

    @method('POST')
    {{--  <input type="hidden" name="pendapatan_id" value="{{ $pendapatan->id }}">  --}}

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="kegiatan_id" class="font-weight-semibold">
                    Pilih Kegiatan <span class="text-danger">*</span>
                </label>
                <select name="kegiatan_id" id="kegiatan_id" class="form-control select2" style="width: 100%;">
                    <option value="">-- Pilih Kegiatan --</option>
                </select>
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
