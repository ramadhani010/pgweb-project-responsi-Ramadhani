<?php
$conn = mysqli_connect(
    "localhost", 
    "root", 
    "", 
    "banyuspot");
$query = mysqli_query($conn, "SELECT NAMOBJ AS nama, WADMKC AS kecamatan, JDTWST AS kategori, KOORDY AS lat, KOORDX AS lng FROM banyuspot");
$dataWisata = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BanyuSpot-WebGIS Pariwisata Banyumas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background-color: #d8f0f9;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php" style="color: #0b4a6f;">
                <i class="bi bi-geo-alt-fill"></i> Banyuspot</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">

                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="index.php" style="color: #0b4a6f;">
                            <i class="bi bi-house-door"></i> Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#" data-bs-toggle="modal" data-bs-target="#aboutModal"
                            style="color: #0b4a6f;">
                            <i class="bi bi-info-circle"></i> About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <header class="text-white text-center d-flex align-items-center rounded-4 overflow-hidden shadow-sm"
            style="background: linear-gradient(rgba(11, 74, 111, 0.55), rgba(0, 0, 0, 0.65)), url('img/e.jpg') center/cover no-repeat; min-height: 500px;">
            <div class="container py-5 px-4">
                <h1 class="display-5 fw-bold mb-3">Jelajahi Pesona Wisata Banyumas</h1>
                <p class="lead mb-4 mx-auto" style="max-width: 650px;">
                    WebGIS persebaran objek wisata Kabupaten Banyumas lengkap dengan data atribut dan peta interaktif.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <form id="formCari" class="d-flex" role="search" style="width: 350px; max-width: 100%;">
                        <div class="input-group input-group-lg shadow-sm">
                            <input id="inputCari" class="form-control border-0" type="search"
                                placeholder="Cari nama wisata..." aria-label="Cari nama wisata">
                            <button class="btn text-white px-3" type="submit" style="background-color: #0b4a6f;">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    <a href="peta.html" class="btn btn-lg text-white fw-semibold px-3"
                        style="background-color: #0b4a6f;">
                        <i class="bi bi-map me-1"></i> Buka Peta</a>

                    <a href="tabel.php" class="btn btn-light btn-lg fw-semibold px-3" style="color: #0b4a6f;">
                        <i class="bi bi-table me-1"></i> Lihat Tabel</a>
                </div>
            </div>
        </header>
    </div>

    <!-- 3 Card Kategori Destinasi (Bisa Diklik untuk Filter) -->
    <div class="container my-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #0b4a6f;">Kategori Destinasi Wisata</h2>
            <p class="text-muted">Pilih kategori untuk menampilkan persebaran dan data wisata di bawah ini.</p>
        </div>

        <div class="row g-4">
            <!-- Card 1: Wisata Alam -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden kategori-card"
                    data-kategori="Wisata Alam" style="cursor: pointer;">
                    <img src="img/wisata-alam.jpeg" class="card-img-top" alt="Wisata Alam"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title fw-bold mb-0" style="color: #0b4a6f;">Wisata Alam</h5>
                        </div>
                        <p class="card-text text-muted small mb-0">
                            Destinasi air terjun, pegunungan, dan pemandangan alam di Kabupaten Banyumas.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Rekreasi & Taman -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden kategori-card"
                    data-kategori="Wisata Buatan" style="cursor: pointer;">
                    <img src="img/wisata-buatan.jpg" class="card-img-top" alt="Rekreasi & Taman"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title fw-bold mb-0" style="color: #0b4a6f;">Rekreasi &amp; Taman</h5>
                        </div>
                        <p class="card-text text-muted small mb-0">
                            Taman kota, area santai, dan spot wisata keluarga yang mudah dijangkau.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Budaya & Edukasi -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden kategori-card"
                    data-kategori="Wisata Budaya" style="cursor: pointer;">
                    <img src="img/wisata-budaya.jpeg" class="card-img-top" alt="Budaya & Edukasi"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title fw-bold mb-0" style="color: #0b4a6f;">Budaya &amp; Edukasi</h5>
                        </div>
                        <p class="card-text text-muted small mb-0">
                            Situs sejarah, desa wisata, dan lokasi edukasi di Kabupaten Banyumas.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="hasil" class="container my-5">
        <h3 class="fw-bold mb-3" style="color: #0b4a6f;">Persebaran: <span id="judul">Semua Wisata</span></h3>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden position-relative">
                    <div id="miniMap" style="height: 360px; width: 100%; z-index: 1;"></div>
                    <a href="peta.html"
                        class="btn btn-sm text-white fw-semibold position-absolute top-0 end-0 m-3 shadow-sm"
                        style="background-color: #0b4a6f; z-index: 500;">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Perbesar Peta
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                        <table class="table table-hover small mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Kecamatan</th>
                                    <th>Kategori</th>
                                </tr>
                            </thead>
                            <tbody id="tabelBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

<div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="aboutModalLabel">Sumber Data BanyuSpot</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Instansi:</strong> Dinas Pemuda, Olahraga, Kebudayaan, dan Pariwisata Kabupaten Banyumas</p>
                <p class="mb-1"><strong>Portal:</strong> Geoportal Kabupaten Banyumas</p>
                <p class="mb-1"><strong>Layer:</strong> Lokasi Daya Tarik Pariwisata di Kabupaten Banyumas</p>
                <p class="mb-1"><strong>Metadata:</strong> <code>palapa:DAYATARIKPARIWISATA_PT_50K_2024</code></p>
                <p class="mb-1"><strong>Layanan:</strong> WFS v2.0.0 (EPSG:4326 / WGS 84)</p>
                <p class="mb-0"><strong>Tautan:</strong> <a href="https://geoportal.banyumaskab.go.id/main/peta" target="_blank">geoportal.banyumaskab.go.id/main/peta</a></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

    <!-- Script Bootstrap & Leaflet -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    <script>
        // Data langsung diambil dari MySQL via PHP
        const dataWisata = <?= json_encode($dataWisata); ?>;

        const map = L.map('miniMap').setView([-7.42, 109.23], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        const layer = L.layerGroup().addTo(map);

        function tampilkan(data, judul) {
            document.getElementById('judul').textContent = judul;
            layer.clearLayers();
            document.getElementById('tabelBody').innerHTML = data.map((d, i) => {
                const lat = parseFloat(d.lat), lng = parseFloat(d.lng);
                if (!isNaN(lat) && !isNaN(lng)) {
                    L.marker([lat, lng]).bindPopup(`<b>${d.nama}</b><br>${d.kecamatan}`).addTo(layer);
                }
                return `<tr style="cursor:pointer" onclick="map.setView([${lat},${lng}],14)">
                    <td>${i + 1}</td><td>${d.nama}</td><td>${d.kecamatan}</td><td>${d.kategori}</td></tr>`;
            }).join('') || '<tr><td colspan="4" class="text-center py-3">Data tidak ditemukan</td></tr>';
        }

        //searchbar dengan peta dan tabel 
        document.getElementById('formCari').onsubmit = e => {
            e.preventDefault();
            const q = document.getElementById('inputCari').value.trim().toLowerCase();
            tampilkan(dataWisata.filter(d => `${d.nama} ${d.kecamatan} ${d.kategori}`.toLowerCase().includes(q)), q || 'Semua Wisata');
            document.getElementById('hasil').scrollIntoView({ behavior: 'smooth' });
        };
        //card dengan peta dan tabel 
        document.querySelectorAll('.kategori-card').forEach(card => card.onclick = () => {
            const k = card.dataset.kategori.toLowerCase();
            tampilkan(dataWisata.filter(d => (d.kategori || '').toLowerCase().includes(k)), card.dataset.kategori);
            document.getElementById('hasil').scrollIntoView({ behavior: 'smooth' });
        });

        tampilkan(dataWisata, 'Semua Wisata');
    </script>
</body>

</html>