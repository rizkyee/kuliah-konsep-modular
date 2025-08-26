<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mdata;
use Illuminate\Http\JsonResponse;

class ControllerUtama extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function beranda()
    {
        $md = new Mdata;
        $dtx = $md->getRekap();
        return view('pages.beranda', [
            'hal' => 'beranda',
            'rekapitulasi' => $dtx
        ]);
    }


    public function pasaran()
    {
        return view('pages.formpasaran');
    }

    public function zodiak()
    {
        return view('pages.zodiak-calkulator');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function arron()
    {
        return view('pages.arron');
    }

    public function buku()
    {
        if (request()->ajax()) {
            $md = new Mdata();
            $dt = $md->getBuku();

            $data = [];

            foreach ($dt as $k) {

                $kodeBuku = htmlspecialchars($k->Kode_Buku); // Amankan Kode_Buku untuk HTML

                $tombolKelola = '
                    <button type="button" class="btn btn-primary btn-sm mr-1 mb-1" data-kode="' . $kodeBuku . '" onclick="filter(this)">
                        <i class="fas fa-pencil-alt"></i> </button>
                    <button type="button" class="btn btn-danger btn-sm mb-1" data-kode="' . $kodeBuku . '" onclick="hapus(this)">
                        <i class="fas fa-trash-alt"></i> </button>
                ';

                $data[] = [
                    $tombolKelola,
                    $k->Kode_Buku,
                    $k->Judul,
                    $k->Nama_Pengarang,
                    $k->Nama_Penerbit,
                    $k->Tahun_Terbit,
                    $k->ISBN,
                ];
            }

            return response()->json(['data' => $data]);
        }

        $md = new Mdata();
        $dtpengarang = $md->getPengarang();
        $dtpenerbit = $md->getPenerbit();


        return view('pages.buku', [
            "hal" => "buku",
            "dtpn" => $dtpengarang,
            "dtpr" => $dtpenerbit
        ]);
    }


    public function tambahBuku(Request $z)
    {
        $kode = $z->input("kode");
        $judul = $z->input("judul");
        $id_pengarang = $z->input("pengarang");
        $id_penerbit = $z->input("penerbit");
        $tahun = $z->input("tahun");
        $rak = $z->input("rak");
        $isbn = $z->input("isbn");

        $mx = new Mdata();
        $proses = $mx->addData($kode, $judul, $id_pengarang, $id_penerbit, $isbn, $tahun, $rak);

        if ($proses) {
            return response()->json(["kode" => "1", "pesan" => "Data Berhasil ditambahkan"]); // Menggunakan response()->json()
        } else {
            return response()->json(["kode" => "0", "pesan" => "Data Gagal ditambahkan, periksa kembali isian Anda atau database"]); // Menggunakan response()->json()
        }
    }

    public function filterBuku(Request $z)
    {
        $status = false;
        $kode = $z->input('kode');

        $mx = new Mdata();
        $sdt = $mx->filterData($kode);
        // Memeriksa apakah $sdt adalah array dan tidak kosong
        if (is_array($sdt) && count($sdt) > 0) {
            $status = true;

            foreach ($sdt as $x) {
                $judul = $x->Judul;
                $idpenerbit = $x->ID_Penerbit;
                $idpengarang = $x->ID_Pengarang;
                $isbn = $x->ISBN;
                $tahun_terbit = $x->Tahun_Terbit;
                $rak = $x->Rak;
            }
        }

        if ($status) {
            $response = sprintf(
                '{"kode":"1", "pesan":"Data Tersedia", "judul":"%s", "id_penerbit":"%s", "id_pengarang":"%s", "isbn":"%s", "tahun_terbit":"%s", "rak":"%s"}',
                $judul,
                $idpenerbit,
                $idpengarang,
                $isbn,
                $tahun_terbit,
                $rak
            );
            return $response;
        } else {
            // Respons jika data tidak ditemukan
            return '{"kode":"0", "pesan":"Data Tidak di Temukan"}';
        }
    }

    public function updateBuku(Request $z)
    {
        $kode = $z->input("kode");
        $judul = $z->input("judul");
        $pengarang = $z->input("pengarang");
        $penerbit = $z->input("penerbit");
        $tahun = $z->input("tahun");
        $rak = $z->input("rak");
        $isbn = $z->input("isbn");

        $mx = new Mdata();
        $proses = $mx->updateData($kode, $judul, $pengarang, $penerbit, $isbn, $tahun, $rak);

        // Perbaikan: Cek hasil boolean dari Mdata::updateData
        if ($proses) {
            return response()->json(["kode" => "1", "pesan" => "Data Berhasil di Update"]);
        } else {
            return response()->json(["kode" => "0", "pesan" => "Data Gagal di Update, periksa kembali isian Anda atau tidak ada perubahan data"]);
        }
    }

    public function deleteBuku(Request $z)
    {
        $kode = $z->input("kode");
        $mx = new Mdata();
        $proses = $mx->deleteData($kode);

        // PERBAIKAN: Cukup periksa nilai boolean dari $proses
        if ($proses) {
            return response()->json(["kode" => "1", "pesan" => "Data Berhasil di Hapus"]);
        } else {
            return response()->json(["kode" => "0", "pesan" => "Data Gagal di Hapus, periksa kembali kode buku atau terjadi masalah database"]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
