<?php
$conn = new mysqli("localhost", "root", "", "banyuspot");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$result = $conn->query("SELECT * FROM banyuspot");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Wisata Banyumas - BanyuSpot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-info-subtle">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="text-info-emphasis fw-bold mb-0">Wisata di Banyumas</h2>
            <div>
                <a href="input/form_input.html" class="btn btn-info text-white btn-sm">+ Input Data</a>
            </div>
        </div>

        <div class="card border-info-subtle shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0 bg-white">
                    <thead class="table-info text-info-emphasis">
                        <tr>
                            <th>Nama Wisata</th>
                            <th>Daya Tarik</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Alamat</th>
                            <th>Kecamatan</th>
                            <th>Desa/Kelurahan</th>
                            <th>Longitude</th>
                            <th>Latitude</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $row["NAMOBJ"] ?></td>
                                    <td><?= $row["OBDWSA"] ?></td>
                                    <td><?= $row["JDTWST"] ?></></td>
                                    <td><?= $row["REMARK"] ?></td>
                                    <td><?= $row["ALAMAT"] ?></td>
                                    <td><?= $row["WADMKC"] ?></td>
                                    <td><?= $row["WADMKD"] ?></td>
                                    <td><?= $row["KOORDX"] ?></td>
                                    <td><?= $row["KOORDY"] ?></td>
                                    <td class="text-nowrap text-center">
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="10" class="text-center">Belum ada data.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>