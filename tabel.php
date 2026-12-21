<?php
include 'koneksi.php';
/** @var mysqli $conn */
$query = mysqli_query($conn, "SELECT * FROM lokasi_pemantauan");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Pemantauan - Siaga Lusi Sidoarjo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">SIAGA LUSI SIDOARJO</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
                    <li class="nav-item"><a class="nav-link active" href="tabel.php">Data Pemantauan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Data Titik Pemantauan & Fasilitas Mitigasi Lumpur Sidoarjo</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Lokasi</th>
                                <th>Kategori</th>
                                <th>Kecamatan</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Koordinat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="fw-bold"><?= $row['nama_lokasi']; ?></td>
                                    <td><?= $row['kategori']; ?></td>
                                    <td><?= $row['kecamatan']; ?></td>
                                    <td>
                                        <span class="badge <?= $row['status'] === 'Bahaya' ? 'bg-danger' : ($row['status'] === 'Waspada' ? 'bg-warning text-dark' : 'bg-success'); ?>">
                                            <?= $row['status']; ?>
                                        </span>
                                    </td>
                                    <td><?= $row['keterangan']; ?></td>
                                    <td><small><?= $row['latitude']; ?>, <?= $row['longitude']; ?></small></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>