@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-100 via-blue-200 to-blue-300 px-4 relative overflow-hidden text-balance">

    <!-- Judul -->
    <div class="text-center mb-10 z-10">
        <h1 class="text-4xl md:text-5xl font-extrabold text-blue-900 drop-shadow-lg leading-tight">🔮 Cek Zodiak Kamu</h1>
        <p class="text-lg text-blue-800 mt-2">Masukkan tanggal lahirmu dan temukan ramalan bintangmu ✨</p>
    </div>

    <div class="w-full max-w-md bg-white/95 backdrop-blur-md backdrop-saturate-150 border border-blue-300 shadow-xl rounded-3xl p-8 space-y-6 text-gray-800 z-10 ring-1 ring-blue-200/50">

        <form id="formZodiak" class="space-y-4">
            <div>
                <label for="tanggal" class="block mb-2 text-sm font-semibold text-blue-900">Tanggal Lahir</label>
                <input type="date" id="tanggal" name="tanggal"
                       class="w-full rounded-xl bg-blue-50 px-4 py-2 text-blue-900 placeholder-blue-400 border border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-shadow duration-200"
                       required>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 transition-all duration-300 text-white font-bold rounded-xl shadow-lg hover:shadow-blue-700/50">
                🌟 Lihat Zodiakku
            </button>
        </form>

        <div id="hasilZodiak" class="text-center mt-6 hidden">
            <p class="text-sm text-blue-600">Zodiak kamu adalah:</p>
            <h2 id="zodiak" class="text-2xl font-bold text-blue-800 mt-2"></h2>
        </div>
    </div>

</div>

<script>
    $("#mnzodiak-calculator").addClass("active");

    $("#formZodiak").on("submit", function (e) {
        e.preventDefault(); // Hindari reload

        let zodiak = HitungZodiak(); // Hitung zodiak berdasarkan input

        if (!zodiak) {
            $("#zodiak").text("Tanggal tidak valid");
        } else {
            $("#zodiak").text(zodiak);
        }

        // Tampilkan hasil dengan animasi
        $("#hasilZodiak").removeClass("hidden").hide().fadeIn();
    });

    function HitungZodiak() {
        let x = $("#tanggal").val();
        if (!x) return "";

        let tgllahir = new Date(x);
        let tgl = tgllahir.getDate();
        let bln = tgllahir.getMonth() + 1;

        let zodiak = "";

        if ((tgl >= 21 && bln == 3) || (tgl <= 19 && bln == 4)) {
            zodiak = "Aries";
        } else if ((tgl >= 20 && bln == 4) || (tgl <= 20 && bln == 5)) {
            zodiak = "Taurus";
        } else if ((tgl >= 21 && bln == 5) || (tgl <= 20 && bln == 6)) {
            zodiak = "Gemini";
        } else if ((tgl >= 21 && bln == 6) || (tgl <= 22 && bln == 7)) {
            zodiak = "Cancer";
        } else if ((tgl >= 23 && bln == 7) || (tgl <= 22 && bln == 8)) {
            zodiak = "Leo";
        } else if ((tgl >= 23 && bln == 8) || (tgl <= 22 && bln == 9)) {
            zodiak = "Virgo";
        } else if ((tgl >= 23 && bln == 9) || (tgl <= 22 && bln == 10)) {
            zodiak = "Libra";
        } else if ((tgl >= 23 && bln == 10) || (tgl <= 21 && bln == 11)) {
            zodiak = "Scorpio";
        } else if ((tgl >= 22 && bln == 11) || (tgl <= 21 && bln == 12)) {
            zodiak = "Sagitarius";
        } else if ((tgl >= 22 && bln == 12) || (tgl <= 19 && bln == 1)) {
            zodiak = "Capricorn";
        } else if ((tgl >= 20 && bln == 1) || (tgl <= 18 && bln == 2)) {
            zodiak = "Aquarius";
        } else if ((tgl >= 19 && bln == 2) || (tgl <= 20 && bln == 3)) {
            zodiak = "Pisces";
        }

        return zodiak;
    }
</script>
@endsection
