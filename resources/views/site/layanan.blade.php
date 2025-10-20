<!DOCTYPE html>
<html lang="id">
<head>
    <title>Layanan Umum - RSHP</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="{{ url('/home') }}">Home</a></li>
                <li><a href="{{ url('/struktur-org') }}">Struktur Organisasi</a></li>
                <li><a href="{{ url('/layanan') }}" class="active">Layanan Umum</a></li>
                <li><a href="{{ url('/visi-misi') }}">Visi Misi dan Tujuan</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Layanan Umum Kami</h2>
        <table class="service-table">
            <tr>
                <th>Nama Layanan</th>
                <th>Deskripsi</th>
                <th>Jam Operasional</th>
            </tr>
            <tr>
                <td>UGD</td>
                <td>Penanganan kasus darurat medis hewan</td>
                <td>24 Jam</td>
            </tr>
            <tr>
                <td>Vaksinasi</td>
                <td>Pemberian vaksin & pemasangan microchip</td>
                <td>09:00 - 17:00</td>
            </tr>
            <tr>
                <td>Rawat Inap</td>
                <td>Perawatan pasien dengan observasi penuh</td>
                <td>24 Jam</td>
            </tr>
        </table>
    </main>

    <footer>
        <p>2025 Rumah Sakit Hewan Pendidikan. Hak Cipta Dilindungi.</p>
    </footer>
</body>
</html>