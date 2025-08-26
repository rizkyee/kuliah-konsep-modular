<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>404 - Page Not Found</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Chango" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/error.css') }}">
</head>
<body>
<div id="notfound">
    <div class="notfound">
        <div>
            <div class="notfound-404"><h1>!</h1></div>
            <h2>Error<br> 404</h2>
        </div>
        <p>
            Halaman yang kamu cari mungkin telah dihapus atau telah berganti nama. Silakan hubungi administrator<br>
            <a href="{{ url('/') }}">Kembali ke Beranda</a>
        </p>
    </div>
</div>
</body>
</html>
