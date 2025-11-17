<?php include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Edit Barang</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">    

    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama_barang'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-select">
            <?php
            $q = mysqli_query($conn, "SELECT * FROM kategori");
            while ($k = mysqli_fetch_assoc($q)) {
                $sel = $k['id'] == $data['kategori_id'] ? 'selected' : '';
                echo "<option $sel value='{$k['id']}'>{$k['nama_kategori']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Jumlah Stok</label>
        <input type="number" name="stok" min="0" class="form-control" value="<?= $data['jumlah_stok'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" min="0" class="form-control" value="<?= $data['harga'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_masuk'] ?>" required>
    </div>

    <button class="btn btn-primary" name="update">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE barang SET
        nama_barang='{$_POST['nama']}',
        kategori_id='{$_POST['kategori']}',
        jumlah_stok='{$_POST['stok']}',
        harga='{$_POST['harga']}',
        tanggal_masuk='{$_POST['tanggal']}'
        WHERE id='{$_POST['id']}'");

    echo "<script>
    alert('Data berhasil diperbarui!');
    location.href='index.php';
    </script>";
}
?>

</body>
</html>