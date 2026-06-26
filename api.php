<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "laundry_app";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => $conn->connect_error]));
}

// log input dari Android (bisa kamu lihat di debug_log.txt)
file_put_contents("debug_log.txt", date('Y-m-d H:i:s') . " - " . print_r($_POST, true) . "\n", FILE_APPEND);

if (isset($_POST['nama_pelanggan'])) {
    $nama = $_POST['nama_pelanggan'];
    $telp = $_POST['no_telp'];
    $alamat = $_POST['alamat'];
    $jenis_paket = $_POST['jenis_paket'];
    $paket = $_POST['paket'];
    $berat = $_POST['berat'];
    $tgl_masuk = $_POST['tgl_masuk'];
    $tgl_keluar = $_POST['tgl_keluar'];
    $keterangan = $_POST['keterangan'];

    // validasi data kosong
    if (empty($nama) || empty($telp) || empty($alamat) || empty($jenis_paket) || empty($paket)) {
        echo json_encode(["status" => "error", "message" => "Semua field wajib diisi!"]);
        exit;
    }

    // query simpan
    $sql = "INSERT INTO pesanan (nama_pelanggan, no_telp, alamat, jenis_paket, paket, berat, tgl_masuk, tgl_keluar, keterangan)
            VALUES ('$nama', '$telp', '$alamat', '$jenis_paket', '$paket', '$berat', '$tgl_masuk', '$tgl_keluar', '$keterangan')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "ok", "message" => "Pesanan berhasil disimpan"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "ready", "message" => "API aktif dan siap menerima data"]);
}
?>
