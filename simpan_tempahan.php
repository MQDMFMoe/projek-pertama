<?php
$conn = new mysqli("localhost", "root", "", "tempahan_makanan");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$nama = $_POST['nama'];
$menu = $_POST['menu'];

$tempahan = "INSERT INTO tempahan (id, nama, menu) VALUES ('', '$nama', '$menu')";
$result = mysqli_query($conn, $tempahan);

echo "<script>
alert('Tempahan berjaya disimpan!');
window.location.href='index.php';
</script>";

?>