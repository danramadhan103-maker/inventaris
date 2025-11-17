<?php
include 'config.php';

$search = $_GET['search'] ?? '';
$kategori = $_GET['kategori'] ?? '';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=inventaris_" . date('Ymd_His') . ".xls");

$sql = "SELECT barang.*, kategori.nama_kategori FROM barang 
        JOIN kategori ON barang.kategori_id=kategori.id 
        WHERE nama_barang LIKE '%$search%'";
if ($kategori) $sql .= " AND kategori_id='$kategori'";

$q = mysqli_query($conn, $sql);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Tanggal Masuk</th></tr>";
while ($row = mysqli_fetch_assoc($q)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['nama_kategori']}</td>
        <td>{$row['jumlah_stok']}</td>
        <td>{$row['harga']}</td>
        <td>{$row['tanggal_masuk']}</td>
    </tr>";
}
echo "</table>";
?>
