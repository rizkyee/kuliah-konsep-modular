<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mdata extends Model
{
    public function getRekap()
    {
        $dt = DB::select("SELECT (SELECT COUNT(*) FROM buku ) AS jumlah_buku, (SELECT COUNT(*) FROM pengarang) AS jumlah_pengarang, (SELECT COUNT(*) FROM penerbit) AS jumlah_penerbit, (SELECT b.Nama_Penerbit FROM buku AS a JOIN penerbit AS b ON a.ID_Penerbit = b.ID_Penerbit GROUP BY b.Nama_Penerbit ORDER BY COUNT(*) DESC LIMIT 1) AS penerbit_terbanyak");
        return $dt;


    }
    public function getBuku()
    {
        $dt = DB::select("SELECT a.Kode_Buku, a.Judul, c.Nama_Pengarang, b.Nama_Penerbit, a.ISBN, a.Tahun_Terbit, a.Rak FROM buku AS a JOIN penerbit AS b ON a.ID_Penerbit = b.ID_Penerbit JOIN pengarang AS c ON a.ID_Pengarang = c.ID_Pengarang ORDER BY a.Tahun_Terbit");
        return $dt;


    }

    public function getPengarang()
    {
        $dt = DB::select("SELECT * FROM pengarang ORDER BY Nama_Pengarang");
        return $dt;
    }
    public function getPenerbit()
    {
        $dt = DB::select("SELECT * FROM penerbit ORDER BY Nama_Penerbit");
        return $dt;
    }

    public function addData($kode, $judul, $id_pengarang, $id_penerbit, $isbn, $tahun, $rak) // Ganti nama parameter
    {
        $dt = DB::insert("INSERT INTO buku (Kode_Buku, Judul, ID_Pengarang, ID_Penerbit, ISBN, Tahun_Terbit, Rak) VALUES(?, ?, ?, ?, ?, ?, ?)",
            [$kode, $judul, $id_pengarang, $id_penerbit, $isbn, $tahun, $rak]);
        return $dt;
    }

    public function filterData($kode)
    {
        $dt = DB::select("SELECT * FROM buku WHERE Kode_buku = '$kode'" );
        return $dt;
    }

    public function updateData($kode, $judul, $pengarang, $penerbit, $isbn, $tahun, $rak)
    {
        $updatedRows = DB::update(
            "UPDATE buku SET Judul=?, ID_Pengarang=?, ID_Penerbit=?, ISBN=?, Tahun_Terbit=?, Rak=? WHERE Kode_Buku=?",
            [$judul, $pengarang, $penerbit, $isbn, $tahun, $rak, $kode]
        );
        return $updatedRows > 0;
    }

    public function deleteData($kode)
    {
        $dt = DB::delete("DELETE FROM buku WHERE Kode_Buku='$kode'");
        return $dt;
    }
}
