<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Barang 3D Pink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
       body {
    background: #e8ffe8;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    color: #1f2937;
}

.navbar {
    margin-bottom: 30px;
    background: #4ade80;
    border-radius: 0;
    box-shadow: none;
}

.navbar-brand {
    font-weight: bold;
}

.card {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    background: #ffffff;
    box-shadow: none;
    transition: none;
}

.card:hover {
    transform: none;
    box-shadow: none;
}

.table thead {
    background: #4ade80;
    color: white;
    font-weight: 600;
}

.table tbody tr:hover {
    background-color: #f0fff4;
    transform: none;
}

.badge-kategori {
    font-size: 0.85rem;
    padding: 0.4em 0.7em;
    background: #22c55e;
    color: white;
    border-radius: 6px;
    box-shadow: none;
}

.btn {
    border-radius: 8px;
    transition: 0.1s;
    box-shadow: none;
}

.btn:hover {
    transform: none;
    box-shadow: none;
}

.btn-primary { background: #4ade80; border: none; color: white; }
.btn-success { background: #22c55e; border: none; color: white; }
.btn-warning { background: #f59e0b; border: none; color: white; }
.btn-danger  { background: #ef4444; border: none; color: white; }
.btn-info    { background: #3b82f6; border: none; color: white; }
.btn-secondary { background: #6366f1; border: none; color: white; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">Inventaris</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a class="btn btn-light btn-sm text-dark" href="categories.php"><i class="bi bi-tags"></i> Kategori</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <!-- Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-center">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama barang..." value="<?= $_GET['search'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php
                        $qKategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($qKategori)) {
                            $selected = ($_GET['kategori'] ?? '') == $k['id'] ? 'selected' : '';
                            echo "<option value='{$k['id']}' $selected>{$k['nama_kategori']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                </div>
                <div class="col-md-4 d-flex gap-2 justify-content-end">
                    <a href="export_excel.php?search=<?= $_GET['search'] ?? '' ?>&kategori=<?= $_GET['kategori'] ?? '' ?>" class="btn btn-info">
                        <i class="bi bi-file-earmark-excel"></i> Export Excel
                    </a>
                    </a>
                    <a href="add.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah</a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA BARANG -->
    <div class="card shadow-lg mb-4">
        <div class="card-body">
            <h5 class="text-center mb-3">📋 Daftar Barang Inventaris</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Tgl Masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $search = $_GET['search'] ?? '';
                        $kategori = $_GET['kategori'] ?? '';

                        $sql = "SELECT barang.*, kategori.nama_kategori FROM barang 
                                JOIN kategori ON barang.kategori_id=kategori.id 
                                WHERE barang.nama_barang LIKE '%$search%'";

                        if ($kategori) {
                            $sql .= " AND kategori_id='$kategori'";
                        }

                        $q = mysqli_query($conn, $sql);

                        if(mysqli_num_rows($q) > 0){
                            while ($row = mysqli_fetch_assoc($q)) : ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['kode_barang'] ?></td>
                                <td><strong><?= $row['nama_barang'] ?></strong></td>
                                <td><span class="badge badge-kategori"><?= $row['nama_kategori'] ?></span></td>
                                <td><?= $row['jumlah_stok'] ?></td>
                                <td><b>Rp <?= number_format($row['harga'],0,',','.') ?></b></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_masuk'])) ?></td>
                                <td class="d-flex justify-content-center gap-1">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                                    <a onclick="return confirm('Yakin ingin menghapus?')" href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; 
                        } else { ?>
                            <tr>
                                <td colspan="8">Tidak ada data ditemukan 💔</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="text-center mb-3">📊 Statistik Stok Barang per Kategori</h5>
            <canvas id="chartStok" height="120"></canvas>
            <?php
            $dataKategori = [];
            $dataStok = [];
            $res = mysqli_query($conn, "SELECT k.nama_kategori, SUM(b.jumlah_stok) as total 
                                        FROM barang b JOIN kategori k ON b.kategori_id=k.id 
                                        GROUP BY k.id ORDER BY k.nama_kategori");
            while ($r = mysqli_fetch_assoc($res)) {
                $dataKategori[] = $r['nama_kategori'];
                $dataStok[] = $r['total'];
            }
            ?>
            <script>
                const ctx = document.getElementById('chartStok');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: <?= json_encode($dataKategori) ?>,
                        datasets: [{
                            label: 'Total Stok',
                            data: <?= json_encode($dataStok) ?>,
                            backgroundColor: ['#adf9a8ff','#76f472ff','#48ec4dff','#79f981ff','#46ef7eff','#a4fdb6ff'],
                            borderRadius: 8
                        }]
                    },
                    options: {
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { display: false } }
                    }
                });
            </script>
        </div>
    </div>

</div>

</body>
</html>
                