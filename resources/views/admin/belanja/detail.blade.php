@extends('layouts.app')

@section('title', 'Rencana Belanja')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Belanja</li>
    <li class="breadcrumb-item active">@yield('title')</li>
@endsection

@push('css')
    <style>
        table#datatableid.dataTable {
            width: max-content !important;
        }

        /* ikut warna baris normal */
        table#datatableid.dataTable tbody tr td:last-child {
            position: sticky;
            right: 0;
            z-index: 5;
            background: white !important;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12 col-12 col-md-12">
            <x-card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center w-100">

                        {{-- KIRI: Tombol --}}
                        <div>
                            <button onclick="addForm(`{{ route('belanja-detail.store') }}`)" class="btn btn-sm btn-success">
                                <i class="fas fa-plus-circle"></i> Tambah Data
                            </button>

                            <a href="{{ route('belanja.index') }}" class="btn btn-warning btn-sm ml-2">
                                Kembali
                            </a>
                        </div>

                        {{-- KANAN: Nama Kegiatan --}}
                        <div class="text-end">
                            <small class="text-muted d-block">Kegiatan</small>
                            <span class="fw-bold">
                                {{ $belanja->kegiatan->nama_kegiatan ?? '-' }}
                            </span>
                        </div>

                    </div>
                </x-slot>
                <div style="overflow-x:auto; max-width:100%;">
                    <x-table id="datatableid">
                        <x-slot name="thead">
                            <tr>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    No
                                </th>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    Komponen
                                </th>
                                <th colspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    Koefisien 1
                                </th>
                                <th colspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    Koefisien 2
                                </th>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    Harga Satuan (Rupiah)
                                </th>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    Total Harga (Rupiah)
                                </th>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    Sumber Dana
                                </th>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; z-index:10;">
                                    AKB
                                </th>
                                <th rowspan="2"
                                    style="text-align:center; color:white;  position:sticky; top:0; right:0; z-index:20;background:#28a745;">
                                    Aksi
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align:center; color:white;  position:sticky; top:38px; z-index:10;">
                                    Target
                                </th>
                                <th style="text-align:center; color:white;  position:sticky; top:38px; z-index:10;">
                                    Satuan
                                </th>
                                <th style="text-align:center; color:white;  position:sticky; top:38px; z-index:10;">
                                    Target
                                </th>
                                <th style="text-align:center; color:white;  position:sticky; top:38px; z-index:10;">
                                    Satuan
                                </th>
                            </tr>
                        </x-slot>
                    </x-table>
                </div>
            </x-card>
        </div>
    </div>

    @include('admin.belanja.rencana')
@endsection

@include('includes.datatables')
@include('includes.select2')

@push('scripts')
    <script>
        let table;
        let modal = '#modal-form';
        let button = '#submitBtn';

        table = $('#datatableid').DataTable({
            processing: false,
            serverSide: true,
            autoWidth: false,
            responsive: false,
            scrollX: true, // 🔥 ini penting
            scrollY: true, // 🔥 ini penting
            ajax: {
                url: '{{ route('belanja-detail.data') }}',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'komponen',
                    orderable: false,
                    searchable: false,
                    width: '280px',
                    className: 'text-left'
                },
                {
                    data: 'koefisien_1_target',
                    name: 'koefisien_1_target',
                    className: 'text-center'
                },
                {
                    data: 'koefisien_1_satuan',
                    name: 'koefisien_1_satuan',
                    className: 'text-center'
                },

                {
                    data: 'koefisien_2_target',
                    name: 'koefisien_2_target',
                    className: 'text-center'
                },
                {
                    data: 'koefisien_2_satuan',
                    name: 'koefisien_2_satuan',
                    className: 'text-center'
                },

                {
                    data: 'harga_satuan',
                    name: 'harga_satuan',
                    width: '280px',
                    className: 'text-center'
                },
                {
                    data: 'subtotal',
                    name: 'subtotal',
                    width: '280px',
                    className: 'text-center'
                },
                {
                    data: 'sumber_dana',
                    name: 'sumber_dana',
                    width: '180px',
                    className: 'text-center'
                },
                {
                    data: 'akb',
                    name: 'akb',
                    width: '180px',
                },
                {
                    data: 'aksi',
                    orderable: false,
                    searchable: false,
                    width: '80px',
                    className: 'aksi-col'
                },
            ],
            dom: 'Brt',
            bSort: false,
        })

        function addForm(url, title = 'Rencana Belanja') {
            $(modal).modal('show');
            $(`${modal} .modal-title`).text(title);
            $(`${modal} form`).attr('action', url);
            $(`${modal} [name=_method]`).val('post');

            resetForm(`${modal} form`);
        }

        function editForm(url, title = 'Rencana Belanja') {
            Swal.fire({
                title: "Memuat...",
                text: "Mohon tunggu sebentar...",
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.get(url)
                .done(response => {
                    Swal.close();

                    let data = response.data;
                    console.log(data)
                    $(modal).modal('show');
                    $(`${modal} .modal-title`).text(title);
                    $(`${modal} form`).attr('action', url);
                    $(`${modal} [name=_method]`).val('put');

                    resetForm(`${modal} form`);

                    // =========================
                    // ISI FORM UTAMA
                    // =========================
                    $('[name=belanja_id]').val(data.belanja_id);
                    $('#subtotal').val(data.subtotal);
                    $('[name=pendapatan_id]').val(data.pendapatan_id);
                    $('[name=jenis_belanja_id]').val(data.jenis_belanja_id);
                    $('#terbilang').val(terbilang(data.subtotal) + " Rupiah");

                    $('[name=harga_satuan]').val(data.harga_satuan);
                    $('[name=koef_1_target]').val(data.koef_1_target);
                    $('[name=koef_2_target]').val(data.koef_2_target);
                    $('[name=koef_1_satuan]').val(data.koef_1_satuan);
                    $('[name=koef_2_satuan]').val(data.koef_2_satuan);

                    // ===============================
                    // Isi distribusi bulanan
                    // ===============================
                    if (response.data.bulans) {
                        response.data.bulans.forEach(b => {
                            // b.bulan = 1..12 dari backend
                            $(`input[name="bulans[${b.bulan}][target]"]`).val(b.target);
                        });
                    }

                    // =========================
                    // SELECT2 (contoh)
                    // =========================

                    // BELANJA
                    $('#belanja_id').val(null).trigger('change');
                    let belanjaOption = new Option(data.belanja?.nama_belanja, data.belanja_id, true, true);
                    $('#belanja_id').append(belanjaOption).trigger('change');

                    // JENIS BELANJA
                    $('#jenis_belanja_id').val(null).trigger('change');
                    let jenisOption = new Option(data.jenis_belanja?.nama_jenis_belanja, data.jenis_belanja_id, true,
                        true);
                    $('#jenis_belanja_id').append(jenisOption).trigger('change');

                    // PENDAPATAN
                    $('#pendapatan_id').val(null).trigger('change');
                    let pendapatanOption = new Option(data.pendapatan?.nama_pendapatan, data.pendapatan_id, true, true);
                    $('#pendapatan_id').append(pendapatanOption).trigger('change');

                })
                .fail(errors => {
                    Swal.close();

                    Swal.fire({
                        icon: 'error',
                        title: 'Oops! Gagal',
                        text: errors.responseJSON?.message || 'Terjadi kesalahan saat memuat data.',
                    });

                    if (errors.status == 422) {
                        loopErrors(errors.responseJSON.errors);
                    }
                });
        }

        function submitForm(originalForm) {
            $(button).prop('disabled', true);

            // Menampilkan Swal loading
            Swal.fire({
                title: 'Mohon Tunggu...',
                text: 'Sedang memproses data',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading(); // Menampilkan animasi loading
                }
            });

            $.ajax({
                url: $(originalForm).attr('action'),
                type: $(originalForm).attr('method') || 'POST', // Gunakan method dari form
                data: new FormData(originalForm),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response, textStatus, xhr) {
                    Swal.close(); // Tutup Swal Loading

                    if (xhr.status === 201 || xhr.status === 200) {
                        $(modal).modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 3000
                        }).then(() => {
                            $(button).prop('disabled', false);
                            table.ajax.reload(null, false);
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close(); // Tutup Swal Loading
                    $(button).prop('disabled', false);

                    let errorMessage = "Terjadi kesalahan!";
                    if (xhr.responseJSON?.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Oops! Gagal',
                        text: errorMessage,
                        showConfirmButton: false,
                        timer: 3000,
                    });

                    if (xhr.status === 422) {
                        loopErrors(xhr.responseJSON.errors);
                    }
                }
            });
        }

        function deleteData(url, name) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                },
                buttonsStyling: true,
            });

            swalWithBootstrapButtons.fire({
                title: 'Delete Data!',
                text: 'Apakah Anda yakin ingin menghapus ' + name +
                    ' ? Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Iya!',
                cancelButtonText: 'Batalkan',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan Swal loading sebelum menghapus
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        type: "DELETE",
                        url: url,
                        dataType: "json",
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 3000
                            }).then(() => {
                                table.ajax.reload(null, false);
                            });
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops! Gagal',
                                text: xhr.responseJSON ? xhr.responseJSON.message :
                                    'Terjadi kesalahan!',
                                showConfirmButton: true,
                            }).then(() => {
                                table.ajax.reload(null, false);
                            });
                        }
                    });
                }
            });
        }
    </script>
@endpush


@push('scripts')
    <script>
        $(document).ready(function() {
            $('#jenis_belanja_id').select2({
                placeholder: 'Pilih Jenis Belanja',
                allowClear: true,
                width: '100%',

                ajax: {
                    url: '/api/jenis-belanja-tersedia',
                    dataType: 'json',
                    delay: 300,

                    data: function(params) {
                        return {
                            search: params.term // kirim keyword ke backend
                        };
                    },

                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    }
                },

                minimumInputLength: 1 // mulai search setelah ketik 1 huruf
            });
        });
    </script>
    <script>
        const btnSimpan = document.getElementById('btnSimpan');

        // FORMAT RUPIAH
        function format_uang(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value === '') value = '0';
            input.value = parseInt(value).toLocaleString('id-ID');
        }

        // TERBILANG
        function terbilang(bilangan) {
            const angka = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan",
                "Sepuluh", "Sebelas"
            ];
            bilangan = parseInt(bilangan);
            if (bilangan < 12) return angka[bilangan];
            else if (bilangan < 20) return terbilang(bilangan - 10) + " Belas";
            else if (bilangan < 100) return terbilang(Math.floor(bilangan / 10)) + " Puluh " + terbilang(bilangan % 10);
            else if (bilangan < 200) return "Seratus " + terbilang(bilangan - 100);
            else if (bilangan < 1000) return terbilang(Math.floor(bilangan / 100)) + " Ratus " + terbilang(bilangan % 100);
            else if (bilangan < 2000) return "Seribu " + terbilang(bilangan - 1000);
            else if (bilangan < 1000000) return terbilang(Math.floor(bilangan / 1000)) + " Ribu " + terbilang(bilangan %
                1000);
            else if (bilangan < 1000000000) return terbilang(Math.floor(bilangan / 1000000)) + " Juta " + terbilang(
                bilangan % 1000000);
            else return "Terlalu besar";
        }

        // AMBIL KOEFISIEN
        function getKoef() {
            const k1 = parseFloat(document.getElementById('koef_1_target').value) || 0;
            const k2 = parseFloat(document.getElementById('koef_2_target').value) || 0;
            return {
                k1,
                k2
            };
        }

        // TOTAL BULAN
        function getTotalBulanan() {
            let total = 0;
            document.querySelectorAll('.bulan-input').forEach(el => {
                total += parseFloat(el.value) || 0;
            });
            return total;
        }

        // VALIDASI TOTAL KOEF & BULAN + DISABLE SIMPAN
        function validateBulanan() {
            const {
                k1,
                k2
            } = getKoef();
            const totalKoef = (k2 > 1) ? k1 * k2 : k1;
            const totalBulanan = getTotalBulanan();
            const info = document.getElementById('infoBulanan');

            if (totalKoef <= 0) {
                info.classList.remove('text-success', 'text-muted');
                info.classList.add('text-danger');
                info.innerText = `⚠ Total koefisien harus lebih dari 0`;
                btnSimpan.disabled = true;
            } else if (totalBulanan !== totalKoef) {
                info.classList.remove('text-success', 'text-muted');
                info.classList.add('text-danger');
                info.innerText = `⚠ Total bulan (${totalBulanan}) harus sama dengan total koef (${totalKoef})`;
                btnSimpan.disabled = true;
            } else {
                info.classList.remove('text-danger', 'text-muted');
                info.classList.add('text-success');
                info.innerText = `✔ Total bulan (${totalBulanan}) sesuai dengan total koef (${totalKoef})`;
                btnSimpan.disabled = false;
            }

            return totalKoef;
        }

        // HITUNG SUBTOTAL & TERBILANG
        function updateSubtotal() {
            const harga = parseFloat(document.getElementById('harga_satuan').value.replace(/\./g, '')) || 0;
            const {
                k1,
                k2
            } = getKoef();

            let subtotal = (k2 > 1) ? k1 * k2 * harga : k1 * harga;

            document.getElementById('subtotal').value = subtotal.toLocaleString('id-ID');
            document.getElementById('terbilang').value = terbilang(subtotal) + " Rupiah";

            validateBulanan();
        }

        // EVENT LISTENER
        document.getElementById('harga_satuan').addEventListener('keyup', updateSubtotal);
        document.getElementById('koef_1_target').addEventListener('input', updateSubtotal);
        document.getElementById('koef_2_target').addEventListener('input', updateSubtotal);
        document.querySelectorAll('.bulan-input').forEach(el => el.addEventListener('input', updateSubtotal));

        // Inisialisasi saat load page
        window.addEventListener('load', updateSubtotal);
    </script>
@endpush
