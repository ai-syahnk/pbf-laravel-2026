<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog Sederhana</title>
</head>

<body>
    <header>
        <h2>Master Blog Simple Laravel</h2>
        <nav>
            <a href="/blog">Beranda</a>
            <a href="/tentang">Tentang</a>
            <a href="/kontak">Kontak</a>
        </nav>
    </header>
    <hr>
    <p align="right">
        <font color="gray">@yield('judul')</font>
    </p>

    @yield('konten')
    <br><br><br>
    <hr>
    <footer>
        <p align="center">
            <font color="gray">Copyright &copy; 2026 Politeknik Negeri Cilacap</font>
        </p>
    </footer>

</body>

</html>