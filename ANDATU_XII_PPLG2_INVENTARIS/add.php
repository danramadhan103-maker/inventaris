<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang | Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #15a510ff, #89fc7dff, #4ecb25ff);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: #1e8a25ff;
        }

        .card {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.2);
            padding: 25px 30px;
            transition: all 0.3s ease-in-out;
            animation: fadeInUp 0.8s ease forwards;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #c7d2fe;
            box-shadow: inset 0 2px 4px rgba(37, 99, 235, 0.08);
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3bf660ff;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.2);
        }

        .btn-primary {
            background: linear-gradient(90deg, #4bf63bff, #25eb56ff);
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            background: linear-gradient(90deg, #25eb2cff, #1dd842ff);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.5);
        }

        .navbar {
            background: linear-gradient(90deg, #3bf654ff, #2ceb25ff);
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
            margin-bottom: 40px;
        }
        .navbar-brand {
            font-weight: 700;
            color: white;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .page-title {
            font-weight: 700;
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #1e3a8a;
        }

        @keyframes fadeInUp {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>

</head>
<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-box-seam"></i> Inventaris </a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card mx-auto" style="max-width: 600px;">
        <h2 class="page-title"><i class="bi bi-plus-circle"></i> Tambah Barang</h2>

        <form action="" method="POST">

            <?php
            // Buat kode barang otomatis
            $qLast = mysqli_query($conn, "SELECT MAX(id) as max_id FROM barang");
            $d = mysqli_fetch_assoc($qLast);
            $nextId = $d['max_id'] + 1;
            $kodeBarang = 'BRG' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
            ?>

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" value="<?= $kodeBarang ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $qKategori = mysqli_query($conn, "SELECT * FROM kategori");
                    while ($k = mysqli_fetch_assoc($qKategori)) {
                        echo "<option value='{$k['id']}'>{$k['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" class="form-control" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" min="100" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                <button type="submit" name="simpan" class="btn btn-primary"><i class="bi bi-check-circle"></i> Simpan Barang</button>
            </div>

        </form>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori_id'];
    $stok = $_POST['jumlah_stok'];
    $harga = $_POST['harga'];
    $tgl = $_POST['tanggal_masuk'];

    $query = "INSERT INTO barang (kode_barang, nama_barang, kategori_id, jumlah_stok, harga, tanggal_masuk)
              VALUES ('$kode', '$nama', '$kategori', '$stok', '$harga', '$tgl')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan barang!');</script>";
    }
}
?>

</body>
</html>
