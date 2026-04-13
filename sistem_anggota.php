<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <?php
    // Include functions
    require_once 'functions_anggota.php';

    // Data anggota
    $anggota_list = [
        [
            "id" => "AGT-001",
            "nama" => "Budi Santoso",
            "email" => "budi@email.com",
            "telepon" => "081234567890",
            "alamat" => "Pekalongan",
            "tanggal_daftar" => "2024-09-15",
            "status" => "Aktif",
            "total_pinjaman" => 5
        ],
        [
            "id" => "AGT-077",
            "nama" => "Windah Basudara",
            "email" => "windah@email.com",
            "telepon" => "085643267899",
            "alamat" => "Pekalongan",
            "tanggal_daftar" => "2022-03-05",
            "status" => "Non-aktif",
            "total_pinjaman" => 2
        ],
        [
            "id" => "AGT-088",
            "nama" => "Rahmat Tahalu",
            "email" => "tahalu@email.com",
            "telepon" => "087783354629",
            "alamat" => "Pekalongan",
            "tanggal_daftar" => "2024-04-05",
            "status" => "Aktif",
            "total_pinjaman" => 9
        ],
        [
            "id" => "AGT-099",
            "nama" => "Mursyid",
            "email" => "mursid@email.com",
            "telepon" => "085567735462",
            "alamat" => "Batang",
            "tanggal_daftar" => "2024-03-15",
            "status" => "Non-aktif",
            "total_pinjaman" => 3
        ],
        [
            "id" => "AGT-022",
            "nama" => "Desta Karamoy",
            "email" => "karamoy@email.com",
            "telepon" => "085567735462",
            "alamat" => "Pemalang",
            "tanggal_daftar" => "2020-01-11",
            "status" => "Aktif",
            "total_pinjaman" => 2
        ],
        [
            "id" => "AGT-011",
            "nama" => "Meifio Hasan Sukur",
            "email" => "sukur@email.com",
            "telepon" => "086535278390",
            "alamat" => "Tegal",
            "tanggal_daftar" => "2024-01-15",
            "status" => "Aktif",
            "total_pinjaman" => 4
        ],
    ];


    // Semua Function    
    $total = hitung_total_anggota($anggota_list);

    $aktif = hitung_anggota_aktif($anggota_list);
    $nonaktif = $total - $aktif;

    $rata = hitung_rata_rata_pinjaman($anggota_list);
    $teraktif = cari_anggota_teraktif($anggota_list);

    $list_aktif = filter_by_status($anggota_list, "Aktif");
    $list_nonaktif = filter_by_status($anggota_list, "Non-aktif");

    //Bonus
    $anggota_list = sort_by_nama($anggota_list);

    $keyword_search    = "Mursyid"; // contoh pencarian dengan menggunakan nama Mursyid
    $hasil_search      = search_by_nama($anggota_list, $keyword_search);
    ?>

    <div class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-people"></i> Sistem Anggota Perpustakaan</h1>

        <!-- Dashboard Statistik -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Anggota</h6>
                        <h4><?php echo $total; ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Anggota Aktif</h6>
                        <h4><?php echo $aktif; ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h6>Anggota Non-Aktif</h6>
                        <h4><?php echo $nonaktif; ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Rata-Rata Pinjaman</h6>
                        <h4><?php echo number_format($rata, 1); ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Anggota -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Daftar Anggota</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($anggota_list as $anggota): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><code><?php echo $anggota["id"]; ?></code></td>
                                    <td><?php echo $anggota["nama"]; ?></td>
                                    <td><?php echo $anggota["email"]; ?></td>
                                    <td><?php echo $anggota["telepon"]; ?></td>
                                    <td><?php echo $anggota["alamat"]; ?></td>
                                    <td><?php echo $anggota["status"]; ?></td>
                                    <td><?php echo $anggota["total_pinjaman"]; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Anggota Aktif -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-person-check"></i> Anggota Aktif</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Total Pinjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($list_aktif as $anggota): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $anggota["id"] ?></td>
                                <td><?= $anggota["nama"] ?></td>
                                <td><?= $anggota["email"] ?></td>
                                <td><?= $anggota["alamat"] ?></td>
                                <td><?= format_tanggal_indo($anggota["tanggal_daftar"]) ?></td>
                                <td><?= $anggota["total_pinjaman"] ?> buku</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Anggota Non-Aktif -->
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-person-x"></i> Anggota Non-Aktif</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Total Pinjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($list_nonaktif as $anggota): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $anggota["id"] ?></td>
                                <td><?= $anggota["nama"] ?></td>
                                <td><?= $anggota["email"] ?></td>
                                <td><?= $anggota["alamat"] ?></td>
                                <td><?= format_tanggal_indo($anggota["tanggal_daftar"]) ?></td>
                                <td><?= $anggota["total_pinjaman"] ?> buku</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Anggota Teraktif -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Anggota Teraktif</h5>
            </div>
            <div class="card-body">
                <?php echo $teraktif["nama"]; ?> dengan total <?php echo $teraktif["total_pinjaman"]; ?> Pinjaman
            </div>
        </div>

        <!-- Search -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-search"></i> Hasil Pencarian: "<?= $keyword_search ?>"</h5>
            </div>
            <div class="card-body">
                <?php if (count($hasil_search) > 0): ?>
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Total Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($hasil_search as $anggota):
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $anggota["id"] ?></td>
                                    <td><?= $anggota["nama"] ?></td>
                                    <td><?= $anggota["email"] ?></td>
                                    <td>
                                        <?php if ($anggota["status"] == "Aktif"): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Non-Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $anggota["total_pinjaman"] ?> buku</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Tidak ada anggota dengan nama "<?= $keyword_search ?>"
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>