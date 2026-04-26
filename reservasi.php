
 <?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $pelayanan = $_POST['pelayanan'];

    $sql = "INSERT INTO reservasi (nama, email, tanggal, waktu, pelayanan)
            VALUES ('$nama', '$email', '$tanggal', '$waktu', '$pelayanan')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Reservasi berhasil dibuat!'); window.location='index.php';</script>";
    } else {
        echo 'Error: ' . $sql . '<br>' . $conn->error;
    }

    $conn->close();
}
?>