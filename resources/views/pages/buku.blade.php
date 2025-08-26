@extends('layouts.app')
@section('content')
    <div class="panel-header bg-primary-gradient">
        <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <div>
                    <h2 class="text-white pb-2 fw-bold">Data Buku</h2>
                    <h5 class="text-white op-7 mb-2">Halaman Pengeloalaan Buku</h5>
                </div>
                <div class="ml-md-auto py-2 py-md-0">
                    <button class="btn btn-success btn-round mr-1" data-toggle="modal" data-target='#modaltambah'
                            data-backdrop="static" data-keyboard="false">Tambah
                    </button>
                    <button class="btn btn-danger btn-round" onclick="location.reload()">Refresh Data</button>
                </div>
            </div>
        </div>
    </div>
    <div class="page-inner mt--5">
        <div class="row mt--2">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tblbuku" class="display table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th style="width: 10%;">Operasi</th>
                                    <th style="width: 10%;">Kode</th>
                                    <th style="width: 20%;">Judul</th>
                                    <th style="width: 20%;">Pengarang</th>
                                    <th style="width: 20%;">Penerbit</th>
                                    <th style="width: 7%;">Tahun</th>
                                    <th style="width: 13%;">ISBN</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="modaltambah" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Buku</h4></div>
                    <div class="modal-body">
                        <form id="formTambahBuku">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Kode Buku</label>
                                    <input type="text" class="form-control foret" id="txtkode"
                                           placeholder="Masukkan Kode Buku" maxlength="6" autocomplete="off">
                                </div>
                                <div class="form-group col-4">
                                    <label>Tahun Terbit</label>
                                    <input type="text" class="form-control foret" id="txttahun"
                                           placeholder="Masukkan Tahun Terbit" maxlength="4" autocomplete="off">
                                </div>
                                <div class="form-group col-4">
                                    <label>ISBN</label>
                                    <input type="text" class="form-control foret" id="txtisbn"
                                           placeholder="Masukkan ISBN" autocomplete="off">
                                </div>
                                <div class="form-group col-9">
                                    <label>Judul Buku</label>
                                    <input type="text" class="form-control foret" id="txtjudul"
                                           placeholder="Masukkan Judul Buku" autocomplete="off">
                                </div>
                                <div class="form-group col-3">
                                    <label>Rak</label>
                                    <input type="text" class="form-control foret" id="txtrak" placeholder="Masukkan Rak"
                                           maxlength="3" autocomplete="off">
                                </div>
                                <div class="form-group col-6">
                                    <label>Pengarang*</label>
                                    <select class="form-control formt" id="cbpengarang" style="width: 100%;">
                                        <option value=''>-- Pilih Salah Satu --</option>
                                        @php
                                            if(isset($dtpn) && is_array($dtpn) && count($dtpn) > 0){
                                                foreach($dtpn as $k){
                                                    $id = $k->ID_Pengarang;
                                                    $nama = $k->Nama_Pengarang;
                                                    echo "<option value='$id'>$nama</option>";
                                                }
                                            }
                                        @endphp
                                    </select>
                                </div>
                                <div class="form-group col-6">
                                    <label>Penerbit*</label>
                                    <select class="form-control formt" id="cbpenerbit" style="width: 100%;">
                                        <option value=''>-- Pilih Salah Satu --</option>
                                        @php
                                            if(isset($dtpr) && is_array($dtpr) && count($dtpr) > 0){
                                                foreach($dtpr as $k){
                                                    $id = $k->ID_Penerbit;
                                                    $nama = $k->Nama_Penerbit;
                                                    echo "<option value='$id'>$nama</option>";
                                                }
                                            }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="button" class="btn btn-danger waves-effect waves-light"
                                onclick="$('#formTambahBuku')[0].reset();">Reset
                        </button>
                        <button type="button" class="btn btn-primary waves-effect waves-light" onclick="tambah()">
                            Tambah
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="modalupdate" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Form Update Data</h4></div>
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" id="txtkodee" readonly>
                            <div class="form-group col-4">
                                <label>Tahun Terbit</label>
                                <input type="text" class="form-control forme" id="txttahune"
                                       placeholder="Masukkan Tahun Terbit" maxlength="4" autocomplete="off">
                            </div>
                            <div class="form-group col-4">
                                <label>ISBN</label>
                                <input type="text" class="form-control forme" id="txtisbne" placeholder="Masukkan ISBN"
                                       autocomplete="off">
                            </div>
                            <div class="form-group col-9">
                                <label>Judul Buku</label>
                                <input type="text" class="form-control forme" id="txtjudule"
                                       placeholder="Masukkan Judul Buku" autocomplete="off">
                            </div>
                            <div class="form-group col-3">
                                <label>Rak*</label>
                                <input type="text" class="form-control forme" id="txtrake" placeholder="Masukkan Rak"
                                       autocomplete="off">
                            </div>
                            <div class="form-group col-6">
                                <label>Pengarang*</label>
                                <select class="form-control forme" id="cbpengarange" style="width: 100%;">
                                    <option value=''>-- Pilih Salah Satu --</option>
                                    @php
                                        if(isset($dtpn) && is_array($dtpn) && count($dtpn) > 0){
                                            foreach($dtpn as $k){
                                                $id = $k->ID_Pengarang;
                                                $nama = $k->Nama_Pengarang;
                                                echo "<option value='$id'>$nama</option>";
                                            }
                                        }
                                    @endphp
                                </select>
                            </div>
                            <div class="form-group col-6">
                                <label>Penerbit*</label>
                                <select class="form-control forme" id="cbpenerbite" style="width: 100%;">
                                    <option value=''>-- Pilih Salah Satu --</option>
                                    @php
                                        if(isset($dtpr) && is_array($dtpr) && count($dtpr) > 0){
                                            foreach($dtpr as $k){
                                                $id = $k->ID_Penerbit;
                                                $nama = $k->Nama_Penerbit;
                                                echo "<option value='$id'>$nama</option>";
                                            }
                                        }
                                    @endphp
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="button" class="btn btn-primary waves-effect waves-light" onclick="update()">
                            Simpan Perubahan
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $("#mnbuku").addClass("active");

        let table = $("#tblbuku").DataTable({
            ajax: "{{ url('buku') }}",
            columns: [
                {
                    data: 0,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return data;
                    }
                },
                {data: 1}, // Kode Buku
                {data: 2}, // Judul
                {data: 3}, // Pengarang
                {data: 4}, // Penerbit
                {data: 5}, // Tahun
                {data: 6}  // ISBN
            ]
        });


        function tambah() {
            let kode = $("#txtkode").val();
            let judul = $("#txtjudul").val();
            let pengarang = $("#cbpengarang").val();
            let penerbit = $("#cbpenerbit").val();
            let isbn = $("#txtisbn").val();
            let tahun = $("#txttahun").val();
            let rak = $("#txtrak").val();

            // Validasi sisi klien
            if (kode == "" || judul == "" || isbn == "" || pengarang == "" || penerbit == "" || tahun == "" || rak == "") {
                swal("Gagal", "Ada Isian Yang Masih Kosong", "error");
                return;
            }

            $.ajax({
                url: "{{ URL::to('/tambahbuku') }}",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    kode: kode,
                    judul: judul,
                    isbn: isbn,
                    pengarang: pengarang,
                    penerbit: penerbit,
                    tahun: tahun,
                    rak: rak
                },
                cache: "false",
                success: function (response) {
                    let data = response;

                    if (data.kode == "1") {
                        swal("Berhasil", data.pesan, "success");
                        $('#formTambahBuku')[0].reset();
                        $('#modaltambah').modal('hide');
                        table.ajax.reload(null, false);
                    } else {
                        swal("Gagal", data.pesan, "error");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error: ", textStatus, errorThrown, jqXHR.responseText);
                    swal("Gagal", "Mekanisme Simpan Ada Yang Bermasalah. Silakan periksa konsol browser untuk detail.", "error");
                }
            });
        }

        function filter(el) {
            let kode = $(el).data("kode");

            $.ajax({
                url: "{{ URL::to('/filterbuku') }}",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    kode: kode
                },
                cache: "false",
                success: function (respon) {
                    let data = JSON.parse(respon);

                    if (data.kode === "1") {
                        $("#txtkodee").val(kode);
                        $("#txtjudule").val(data.judul);
                        $("#cbpengarange").val(data.id_pengarang).change();
                        $("#cbpenerbite").val(data.id_penerbit).change();
                        $("#txtisbne").val(data.isbn);
                        $("#txttahune").val(data.tahun_terbit);
                        $("#txtrake").val(data.rak);

                        // Menampilkan modal update
                        $("#modalupdate").modal({backdrop: "static", keyboard: false});
                    } else {
                        // Menampilkan pesan error jika data tidak ditemukan
                        swal({title: "Gagal", text: data.pesan, icon: "error"});
                    }
                },
                error: function () {
                    // Penanganan error AJAX umum
                    swal({title: "Gagal", text: "Mekanisme Filter Ada Yang Bermasalah", icon: "error"});
                }
            });
        }

        function update() {
            let kode = $("#txtkodee").val();
            let judul = $("#txtjudule").val();
            let pengarang = $("#cbpengarange").val();
            let penerbit = $("#cbpenerbite").val();
            let isbn = $("#txtisbne").val();
            let tahun = $("#txttahune").val();
            let rak = $("#txtrake").val();

            if (kode === "" || judul === "" || isbn === "" || pengarang === "" || penerbit === "" || tahun === "" || rak === "") {
                swal({title: "Gagal", text: "Ada Isian Yang Masih Kosong", icon: "error"});
                return;
            }

            $.ajax({
                url: "{{ URL::to('/updatebuku') }}",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    kode: kode,
                    judul: judul,
                    isbn: isbn,
                    pengarang: pengarang,
                    penerbit: penerbit,
                    tahun: tahun,
                    rak: rak
                },
                cache: "false",
                success: function (response) {
                    let data = response;

                    if (data.kode === "1") {
                        swal({title: "Berhasil", text: data.pesan, icon: "success"});

                        $('#modalupdate .forme').val('');
                        $('#cbpengarange').val('').change();
                        $('#cbpenerbite').val('').change();
                        table.ajax.reload(null, false);

                        $("#modalupdate").modal('hide');
                    } else {
                        swal({title: "Gagal", text: data.pesan, icon: "error"});
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error: ", textStatus, errorThrown, jqXHR.responseText);
                    swal({
                        title: "Gagal",
                        text: "Mekanisme Update Ada Yang Bermasalah. Detail: " + textStatus,
                        icon: "error"
                    });
                }
            });
        }

        function hapus(el) {
            let kode = $(el).data("kode");

            swal({
                title: "Hapus Buku",
                text: "Anda Yakin Ingin Menghapus Buku Ini?",
                icon: "warning",
                buttons: {
                    confirm: { text: "Yakin", className: "btn-success" },
                    cancel: { visible: true, text: "Tidak", className: "btn-danger" }
                }
            }) .then((Hapuss) => {
                if (Hapuss) {
                    $.ajax({
                        url: "{{ URL::to('/deletebuku') }}",
                        method: "POST",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            kode: kode
                        },
                        cache: "false",
                        success: function(response) {
                            let data = response;

                            if (data.kode === "1") {
                                swal({title: "Berhasil", text: data.pesan, icon: "success"});
                                table.ajax.reload(null, false);
                            } else {
                                swal({title: "Gagal", text: data.pesan, icon: "error"});
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error("AJAX Error: ", textStatus, errorThrown, jqXHR.responseText);
                            swal.close();
                            swal({title: "Gagal", text: "Mekanisme Hapus Ada Yang Bermasalah. Detail: " + textStatus, icon: "error"});
                        }
                    });
                }
            });
        }
    </script>
@endsection
