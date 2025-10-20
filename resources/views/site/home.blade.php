<!DOCTYPE html>
<html lang="id">
<head>
    <title>Home - RSHP Unair</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="{{ url('/home') }}" class="active">Home</a></li>
                <li><a href="{{ url('/struktur-org') }}">Struktur Organisasi</a></li>
                <li><a href="{{ url('/layanan') }}">Layanan Umum</a></li>
                <li><a href="{{ url('/visi-misi') }}">Visi Misi dan Tujuan</a></li>
                <li style="float:right;"><a href="{{ url('/login') }}">Login</a></li>
            </ul>
        </nav>

        <div style="display:flex;align-items:center;justify-content:space-between;background:#fff;padding:10px 30px;">
            <img src="{{ asset('images/unair.webp') }}" alt="Logo UNAIR" style="height:120px;">
            <h1 style="font-size:2em;color:#303030;">RUMAH SAKIT HEWAN PENDIDIKAN</h1>
            <img src="{{ asset('images/rshp.png') }}" alt="Logo RSHP" style="height:120px;">
        </div>
    </header>

    <main class="container">
        <h1>Selamat Datang di Rumah Sakit Hewan Pendidikan (RSHP)</h1>
        <img src="{{ asset('images/RS.webp') }}" alt="Gedung RSHP" class="main-image">
        <p>
            Rumah Sakit Hewan Pendidikan (RSHP) adalah pusat layanan kesehatan hewan terpadu...
        </p>
        <p>
            Kami percaya bahwa setiap hewan berhak mendapatkan perawatan terbaik...
        </p>
        <h2>Video Profil RSHP</h2>
        <div style="text-align:center;">
            <iframe width="560" height="315" src="https://www.youtube.com/embed/rCfvZPECZvE" frameborder="0" allowfullscreen></iframe>
        </div>
    </main>

    <footer>
        <p>2025 Rumah Sakit Hewan Pendidikan. Hak Cipta Dilindungi.</p>
    </footer>
</body>
</html>
