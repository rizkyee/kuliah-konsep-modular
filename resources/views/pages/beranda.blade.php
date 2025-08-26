@extends('layouts.app')

@section('content')
    <?php
    if (is_array($rekapitulasi)) {
        if (count($rekapitulasi)) {
            foreach ($rekapitulasi as $k) {
                $jmlbuku = $k->jumlah_buku;
                $jmlpenerbit = $k->jumlah_penerbit;
                $jmlpengarang = $k->jumlah_pengarang;
                $toppenerbit = $k->penerbit_terbanyak;
            }
        }
    }

    ?>

    <div class="bg-gradient-to-r from-blue-100 via-blue-200 to-blue-300 py-12 shadow-lg">
        <div class="px-6 md:px-12">
            <h2 class="text-4xl md:text-5xl text-blue-900 font-extrabold mb-3">Beranda</h2>
            <p class="text-blue-800/80 text-sm md:text-base font-medium">Halaman Beranda Informasi Sistem</p>
        </div>
    </div>

    <div class="bg-white min-h-screen p-6 md:p-10 text-black">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div
                class="rounded-2xl p-6 shadow-2xl bg-gradient-to-br from-sky-400 to-sky-600 hover:scale-105 hover:shadow-2xl transition-all duration-300 ease-in-out transform">
                <h3 class="text-lg font-semibold mb-2 text-blue-900">Jumlah Buku</h3>
                <p class="text-3xl font-bold text-blue-800">{{ $jmlbuku }}</p>
            </div>

            <!-- Card 2 -->
            <div
                class="rounded-2xl p-6 shadow-2xl bg-gradient-to-br from-green-300 to-green-500 hover:scale-105 hover:shadow-2xl transition-all duration-300 ease-in-out transform">
                <h3 class="text-lg font-semibold mb-2 text-green-900">Jumlah Penerbit</h3>
                <p class="text-3xl font-bold text-green-800">{{ $jmlpenerbit }}</p>
            </div>

            <!-- Card 3  -->
            <div
                class="rounded-2xl p-6 shadow-2xl bg-gradient-to-br from-orange-400 to-orange-500 hover:scale-105 hover:shadow-2xl transition-all duration-300 ease-in-out transform">
                <h3 class="text-lg font-semibold mb-2 text-orange-900">Jumlah Pengarang</h3>
                <p class="text-3xl font-bold text-orange-800">{{ $jmlpengarang }}</p>
            </div>

            <!-- Card 4  -->
            <div
                class="rounded-2xl p-6 shadow-2xl bg-gradient-to-br from-purple-300 to-purple-500 hover:scale-105 hover:shadow-2xl transition-all duration-300 ease-in-out transform">
                <h3 class="text-lg font-semibold mb-2 text-purple-900">Penerbit Terbanyak</h3>
                <p class="text-3xl font-bold text-purple-800">{{ $toppenerbit }}</p>
            </div>
        </div>
    </div>
    <script>
        $("#mnhome").addClass("active");
    </script>
@endsection
