<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['waktu'];
    $no_hp = $_POST['no_hp'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kota = $_POST['kota'];


    $sql = "INSERT INTO member (nama, email, jenis_kelamin, alamat, no_hp, tanggal_lahir, kota )
            VALUES ('$nama', '$email', '$jenis_kelamin', '$alamat', '$no_hp', '$tanggal_lahir', '$kota')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('member berhasil dibuat!'); window.location='index.php';</script>";
    } else {
        echo 'Error: ' . $sql . '<br>' . $conn->error;
    }

    $conn->close();
}
?>