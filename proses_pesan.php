<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Data dari form
    $id_paket = $_POST['id_paket'];
    $nama = $_POST['nama_wisatawan'];
    $tanggal = $_POST['tanggal_berangkat'];
    $jumlah = $_POST['jumlah_orang'];

    // Generate id_pemesanan manual (contoh sederhana)
    $result = $conn->query("SELECT MAX(id_pemesanan) as maxid FROM pemesanan");
    $data = $result->fetch_assoc();
    $lastId = $data['maxid'];
    $newId = 'P' . str_pad((int)substr($lastId, 1) + 1, 4, '0', STR_PAD_LEFT);

    $sql = "INSERT INTO pemesanan (id_wisatawan, id_paket, tanggal_pemesanan, status)
        VALUES ('$id_wisatawan', '$id_paket', '$tanggal_pemesanan', '$status')";

    $id_baru = $conn->insert_id;
echo "Pemesanan berhasil! ID Anda: $id_baru";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Pemesanan berhasil disimpan!');
                window.location.href = 'paket_wisata.php';
              </script>";
    } else {
        echo "Gagal menyimpan: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Akses tidak valid.";
}
?>
