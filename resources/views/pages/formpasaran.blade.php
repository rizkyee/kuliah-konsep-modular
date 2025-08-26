@extends('layouts.app')

@section('content')

    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-100 via-blue-200 to-blue-300 px-4 py-10">

        <!-- Judul -->
        <div class="text-center mb-8">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 drop-shadow">📅 Hari Kelahiran & Pasaran</h2>
            <p class="text-base text-blue-800 mt-2">Masukkan tanggal lahirmu untuk mengetahui hari dan pasaran Jawa 🕊️</p>
        </div>

        <!-- Card -->
        <div class="w-full max-w-md bg-white/90 backdrop-blur-lg border border-blue-300 shadow-2xl rounded-2xl p-6 space-y-6 text-blue-900">

            <!-- Input -->
            <div>
                <label for="txttgllahir" class="block mb-1 text-sm font-semibold">Tanggal Lahir</label>
                <input type="date" id="txttgllahir"
                       class="w-full rounded-md bg-blue-50 px-3 py-2 text-blue-900 placeholder-blue-400 border border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400 transition duration-200 text-base">
                <small class="text-sm text-blue-600">Isi sesuai format yang muncul</small>
            </div>

            <!-- Tombol -->
            <div class="flex gap-4">
                <button type="button"
                        class="flex-1 py-2 bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-semibold rounded-lg shadow hover:shadow-lg transition"
                        onclick="tampil()">Tampilkan</button>
                <button type="button"
                        class="flex-1 py-2 bg-gradient-to-r from-red-500 to-red-700 hover:from-red-600 hover:to-red-800 text-white font-semibold rounded-lg shadow hover:shadow-lg transition"
                        onclick="kosong()">Reset</button>
            </div>

            <!-- Hasil -->
            <div class="text-center">
                <p id="blokhasil" class="text-lg text-yellow-700 font-semibold">Hari Kelahiran: <span class="font-bold">?????</span></p>
            </div>
        </div>

    </div>

    <script>
        function HitungHari(){
            let terjemahhari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
            let x = $("#txttgllahir").val();
            let tgllahir = new Date(x);
            return terjemahhari[tgllahir.getDay()];

        }
        $("#mnform").addClass("active");

        function HitungPasaran(){
            let terjemahpasar = ["Kliwon","Legi","Pahing","Pon","Wage"];
            let x = $("#txttgllahir").val();
            let tgllahir = new Date(x);
            let y = "1900-01-01";
            let tglawal = new Date(y);
            let selisih = (Date.parse(tgllahir.toGMTString())-Date.parse(tglawal.toGMTString()))/(1000*60*60*24);
            let hasil = Math.floor(selisih + 2) % 5;
            return terjemahpasar[hasil];
        }

        function tampil(){
            let hari = HitungHari();
            let pasaran = HitungPasaran();
            let hasil = `Hari Kelahiran: ${hari} ${pasaran}`;
            $("#blokhasil").html(hasil);
        }

        function kosong(){
            $("#txttgllahir").val("");
            $("#blokhasil").html("Hari Kelahiran: ?????");
        }


    </script>
@endsection
