<x-modal data-backdrop="static" data-keyboard="false" size="modal-xl">
    <x-slot name="title">
        <div class="d-flex align-items-center">
            <i class="fas fa-folder-plus text-primary mr-2"></i>
            <span>Tambah Kategori / Pendapatan</span>
        </div>
    </x-slot>

    @method('POST')

    <div class="row">

        <input type="hidden" name="belanja_id" value="{{ $belanja->id }}">
        <input type="hidden" name="pendapatan_id" value="{{ $belanja->pendapatan_id }}">

        {{-- Jenis Belanja --}}
        <div class="col-lg-6">
            <div class="form-group">
                <label>Jenis Belanja <span class="text-danger">*</span></label>
                <select name="jenis_belanja_id" id="jenis_belanja_id" class="form-control select2">
                    <option value="">-- Pilih Jenis --</option>
                </select>
            </div>
        </div>

        {{-- Harga Satuan --}}
        <div class="col-lg-6">
            <div class="form-group">
                <label>Harga Satuan <span class="text-danger">*</span></label>
                <input type="text" name="harga_satuan" id="harga_satuan" class="form-control"
                    placeholder="Masukkan harga satuan" onkeyup="format_uang(this)">
            </div>
        </div>

        {{-- Koefisien --}}
        <div class="col-lg-3">
            <div class="form-group">
                <label>Koef 1 Target</label>
                <input type="number" id="koef_1_target" name="koef_1_target" class="form-control" value="0"
                    min="0">
            </div>
        </div>

        <div class="col-lg-3">
            <div class="form-group">
                <label>Satuan</label>
                <input type="text" id="koef_1_satuan" name="koef_1_satuan" class="form-control">
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <label>Koef 2 Target</label>
                <input type="number" id="koef_2_target" name="koef_2_target" class="form-control" value="0"
                    min="0">
            </div>
        </div>

        <div class="col-lg-3">
            <div class="form-group">
                <label>Koef 2 Satuan</label>
                <input type="text" id="koef_2_satuan" name="koef_2_satuan" class="form-control">
            </div>
        </div>

        {{-- TABEL BULAN --}}
        <div class="col-12">
            <label class="font-weight-bold">Distribusi Bulanan</label>
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>Jan</th>
                            <th>Feb</th>
                            <th>Mar</th>
                            <th>Apr</th>
                            <th>Mei</th>
                            <th>Jun</th>
                            <th>Jul</th>
                            <th>Agu</th>
                            <th>Sep</th>
                            <th>Okt</th>
                            <th>Nov</th>
                            <th>Des</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @for ($i = 1; $i <= 12; $i++)
                                <td>
                                    <input type="number" name="bulans[{{ $i }}][target]"
                                        class="form-control bulan-input text-center" value="0" min="0">

                                    <input type="hidden" name="bulans[{{ $i }}][bulan]"
                                        value="{{ $i }}">
                                </td>
                            @endfor
                        </tr>
                    </tbody>
                </table>
            </div>
            <small id="infoBulanan" class="text-muted">
                Total bulan harus sama dengan total koefisien
            </small>
        </div>

        {{-- SUBTOTAL --}}
        <div class="col-lg-6">
            <div class="form-group">
                <label>Subtotal</label>
                <input type="text" id="subtotal" class="form-control" readonly>
            </div>
        </div>

        {{-- TERBILANG --}}
        <div class="col-lg-6">
            <div class="form-group">
                <label>Terbilang</label>
                <input type="text" id="terbilang" class="form-control" readonly>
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
                    Batal
                </button>
                <button type="button" id="btnSimpan" onclick="submitForm(this.form)" class="btn btn-sm btn-success">
                    Simpan
                </button>
            </div>
        </div>
    </x-slot>
</x-modal>
