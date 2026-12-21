<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namobj = $_POST['namobj'];
    $obdwsa = $_POST['obdwsa'];
    $jdtwst = $_POST['jdtwst'];
    $remark = $_POST['remark'];
    $alamat = $_POST['alamat'];
    $wadmkc = $_POST['wadmkc'];
    $wadmkd = $_POST['wadmkd'];
    $koordx = floatval($_POST['koordx']);
    $koordy = floatval($_POST['koordy']);

    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "banyuspot";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO banyuspot 
        (NAMOBJ, OBDWSA, JDTWST, REMARK, ALAMAT, WADMKC, WADMKD, KOORDX, KOORDY) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssdd", $namobj, $obdwsa, $jdtwst, $remark, $alamat, $wadmkc, $wadmkd, $koordx, $koordy);

    if ($stmt->execute()) {
        echo "Data wisata berhasil ditambahkan";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>