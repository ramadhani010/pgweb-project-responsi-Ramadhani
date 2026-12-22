<div align="center">
  
# BANYUSPOT
### WebGIS Sebaran Objek Wisata Kabupaten Banyumas
Sistem Informasi Geografis berbasis web untuk memetakan dan
menyajikan informasi persebaran destinasi wisata di Kabupaten Banyumas.

</div>

---

## Teknologi Pembangun
Teknologi yang digunakan dalam pengembangan BANYUSPOT meliputi:

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.
- **Backend:** PHP.
- **Database:** MySQL.
- **Pemetaan:** Leaflet.js dan GeoServer WMS.
- **Peta Dasar:** OpenStreetMap.

## Sumber Data
Data spasial yang digunakan dalam pengembangan BANYUSPOT diperoleh dari **Geoportal Kabupaten Banyumas**, yaitu dataset Lokasi Daya Tarik Pariwisata di Kabupaten Banyumas.

Identitas dataset:

| Informasi | Keterangan |
|---|---|
| Nama Dataset | Lokasi Daya Tarik Pariwisata |
| Nama Layer | `DAYATARIKPARIWISATA_PT_50K_2024` |
| Produsen Data | Dinas Pemuda, Olahraga, Kebudayaan, dan Pariwisata Kabupaten Banyumas |
| Walidata | Dinas Komunikasi dan Informatika Kabupaten Banyumas |
| Jenis Geometri | Point |
| Sistem Koordinat | EPSG:4326 |
| Skala | 1:50.000 |
| Tahun Data | 2024 |

**Sumber:** [Geoportal Kabupaten Banyumas](https://geoportal.banyumaskab.go.id/main/peta)

## Tampilan Produk
### 1. Landing Page

Halaman utama BANYUSPOT menampilkan pengenalan aplikasi, pencarian objek wisata, serta akses menuju peta dan tabel informasi.

![Landing Page 1](screenshots/Screenshot%202026-12-22%20034233.png)

![Landing Page 2](screenshots/Screenshot%202026-12-22%20034300.png)

![Landing Page 3](screenshots/Screenshot%202026-12-22%20034321.png)

### 2. Peta Interaktif

Menampilkan persebaran objek wisata di Kabupaten Banyumas berdasarkan batas administrasi kecamatan dan kategori wisata.

![Peta Interaktif](screenshots/Screenshot%202026-12-22%20034353.png)

### 3. Tabel Informasi Objek Wisata

Menyajikan informasi atribut objek wisata, meliputi nama wisata, daya tarik, kategori, keterangan, alamat, kecamatan, desa/kelurahan, serta koordinat lokasi.

![Tabel Informasi](screenshots/Screenshot%202026-12-22%20034415.png)
