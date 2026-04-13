<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php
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
            "tanggal_daftar" => "2024-04-15",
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
            "tanggal_daftar" => "2024-01-15",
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


    $total_anggota = count($anggota_list);

    $total_aktif = 0;
    $total_nonaktif = 0;
    $total_pinjaman = 0;

    $max_pinjaman = 0;
    $anggota_teraktif = "";

    foreach ($anggota_list as $anggota) {

        if ($anggota["status"] == "Aktif") {
            $total_aktif++;
        } else {
            $total_nonaktif++;
        }

        $total_pinjaman += $anggota["total_pinjaman"];

        if ($anggota["total_pinjaman"] > $max_pinjaman) {
            $max_pinjaman = $anggota["total_pinjaman"];
            $anggota_teraktif = $anggota["nama"];
        }
    }

    $persen_aktif = ($total_aktif / $total_anggota) * 100;
    $persen_nonaktif = ($total_nonaktif / $total_anggota) * 100;
    $rata_pinjaman = $total_pinjaman / $total_anggota;

    // filter berdasarkan status
    $keyword = "Aktif";
    $hasil_cari = [];

    foreach ($anggota_list as $anggota) {
        if ($anggota["status"] == $keyword) {
            $hasil_cari[] = $anggota;
        }
    }
    ?>

    <div class="container mt-4">

        <!-- Tampilan STATISTIK -->
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Anggota</h6>
                        <h4><?php echo $total_anggota; ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Aktif</h6>
                        <h4><?php echo number_format($persen_aktif, 1); ?>%</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h6>Non-Aktif</h6>
                        <h4><?php echo number_format($persen_nonaktif, 1); ?>%</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Rata-Rata Pinjaman</h6>
                        <h4><?php echo number_format($rata_pinjaman, 1); ?></h4>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Anggota Teraktif</h6>
                        <h6><?php echo $anggota_teraktif; ?></h6>
                        <h6><?php echo $max_pinjaman; ?> pinjaman</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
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

        <!-- Filter -->
        <h6>Filter anggota berdasarkan status:</h6>
        <p>Hasil pencarian "<strong><?php echo $keyword; ?></strong>" :
            <span class="badge bg-success"><?php echo count($hasil_cari); ?> Anggota</span>
        </p>

        <ul>
            <?php foreach ($hasil_cari as $anggota): ?>
                <li><?php echo $anggota["nama"]; ?> (<?php echo $anggota["total_pinjaman"]; ?> pinjaman)</li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>

</html>