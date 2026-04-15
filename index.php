 <?php
include 'koneksi.php'; //mengambil kabel koneksi

if ($_SERVER["REQUEST_METHOD"]== "POST") {
        $nama = $_POST["nama"];
        $laporan = $_POST["laporan"];

        $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";

        if(mysqli_query($conn, $query)) {
            echo"<div style='color: green;'><b>Sukses!</b> Laporan berhasil disimpan ke database </div><hr>";
        } else {
            echo "Error:" .mysqli_error($conn);
        }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengaduan -Helpdesk</title>
</head>
<body>
    <h1>Kirim Laporan Pengaduan</h1>
    <form method="POST" action="">
    <label>Nama Anda:</label><br>
    <input type="text" name="nama" placeholder="Masukan Nama...."><br><br>

    <label>Isi Laporan:</label><br>
    <textarea name="laporan" placeholder="Tulis Kendala Anda di sini"></textarea><br><br>
    <button type="submit">Kirim Sekarang</button>
    </form>
</body>
</html>