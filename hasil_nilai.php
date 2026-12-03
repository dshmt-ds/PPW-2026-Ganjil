<?php
require_once "proses_nilai.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penilaian Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <p><?= htmlspecialchars(NAMA_KAMPUS) ?></p>
        <h1><?= htmlspecialchars($namaAplikasi) ?></h1>
        <p>
            <?= htmlspecialchars($mataKuliah) ?>
            | Tahun Akademik <?= htmlspecialchars($tahunAkademik) ?>
        </p>
        <span>Pertemuan <?= $pertemuan ?></span>
    </div>
</header>
<nav class="main-nav">
    <div class="container">
        <a href="index.html">
            Pendaftaran Mahasiswa
        </a>
        <a href="hasil_nilai.php" class="active">
            Hasil Penilaian
        </a>
    </div>
</nav>
<main class="container">
    <section class="page-heading">
        <div>
            <h2>Hasil Penilaian Mahasiswa</h2>
            <p>
                Pengolahan nilai akademik menggunakan PHP Native.
            </p>
        </div>
        <a href="index.html" class="btn btn-secondary">
            Kembali ke Pendaftaran
        </a>
    </section>
    <!-- STATISTIK -->
    <section class="stats-grid">
        <div class="stat-card">
            <span>Total Mahasiswa</span>
            <h2><?= $totalMahasiswa ?></h2>
            <small>Seluruh mahasiswa</small>
        </div>
        <div class="stat-card success">
            <span>Mahasiswa Lulus</span>
            <h2><?= $jumlahLulus ?></h2>
            <small><?= number_format($persentaseLulus, 0) ?>%</small>
        </div>
        <div class="stat-card danger">
            <span>Tidak Lulus</span>
            <h2><?= $jumlahTidakLulus ?></h2>
            <small><?= number_format($persentaseTidakLulus, 0) ?>%</small>
        </div>
        <div class="stat-card primary">
            <span>Rata-rata Nilai</span>
            <h2><?= number_format($rataRata, 2) ?></h2>
            <small>Nilai akhir kelas</small>
        </div>
    </section>
    <!-- TABEL PENILAIAN -->
    <section class="panel">
        <h3>Daftar Hasil Pengolahan Nilai</h3>
        <p>Bobot Tugas 30%, UTS 30%, dan UAS 40%.</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Kehadiran</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasilMahasiswa as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item["nim"]) ?></td>
                            <td><?= htmlspecialchars($item["nama"]) ?></td>
                            <td><?= $item["tugas"] ?></td>
                            <td><?= $item["uts"] ?></td>
                            <td><?= $item["uas"] ?></td>
                            <td><?= $item["kehadiran"] ?>%</td>
                            <td>
                                <strong>
                                    <?= number_format($item["nilaiAkhir"], 1) ?>
                                </strong>
                            </td>
                            <td>
                                <span class="grade grade-<?= strtolower($item["grade"]) ?>">
                                    <?= $item["grade"] ?>
                                </span>
                            </td>
                            <td>
                                <span class="status <?= $item["status"] == "Lulus"
                                    ? "status-pass"
                                    : "status-fail" ?>">
                                    <?= $item["status"] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <!-- DISTRIBUSI GRADE -->
    <div class="two-column">
        <section class="panel">
            <h3>Distribusi Grade</h3>
            <p>Jumlah mahasiswa berdasarkan grade.</p>
            <?php for ($i = 0; $i < count($daftarGrade); $i++): ?>
                <?php $gradeSaatIni = $daftarGrade[$i]; ?>
                <div class="grade-row">
                    <span class="grade grade-<?= strtolower($gradeSaatIni) ?>">
                        <?= $gradeSaatIni ?>
                    </span>
                    <div class="grade-bar">
                        <div style="width: <?= $totalMahasiswa > 0
                            ? ($distribusiGrade[$gradeSaatIni] / $totalMahasiswa) * 100
                            : 0 ?>%">
                        </div>
                    </div>
                    <strong>
                        <?= $distribusiGrade[$gradeSaatIni] ?>
                    </strong>
                    <small>Mahasiswa</small>
                </div>
            <?php endfor; ?>
        </section>
        <!-- STATISTIK KELULUSAN -->
        <section class="panel">
            <h3>Statistik Kelulusan</h3>
            <p>Persentase kelulusan mahasiswa.</p>
            <div class="progress-info">
                <div>
                    <span>Lulus</span>
                    <strong><?= number_format($persentaseLulus, 0) ?>%</strong>
                </div>
                <div class="progress-bar">
                    <div class="progress-success"
                         style="width: <?= $persentaseLulus ?>%">
                    </div>
                </div>
            </div>
            <div class="progress-info">
                <div>
                    <span>Tidak Lulus</span>
                    <strong><?= number_format($persentaseTidakLulus, 0) ?>%</strong>
                </div>
                <div class="progress-bar">
                    <div class="progress-danger"
                         style="width: <?= $persentaseTidakLulus ?>%">
                    </div>
                </div>
            </div>
            <div class="note">
                <strong>Syarat Kelulusan</strong>
                <p>
                    Nilai minimal <?= BATAS_NILAI_LULUS ?>
                    dan kehadiran minimal <?= BATAS_KEHADIRAN ?>%.
                </p>
            </div>
        </section>
    </div>
    <!-- MAHASISWA TIDAK LULUS -->
    <section class="panel">
        <h3>Daftar Mahasiswa Tidak Lulus</h3>
        <p>Mahasiswa yang belum memenuhi persyaratan.</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Nilai Akhir</th>
                        <th>Kehadiran</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 1;
                    foreach ($hasilMahasiswa as $item):
                        if ($item["status"] == "Lulus") {
                            continue;
                        }
                    ?>
                        <tr>
                            <td><?= $nomor++ ?></td>
                            <td><?= htmlspecialchars($item["nim"]) ?></td>
                            <td><?= htmlspecialchars($item["nama"]) ?></td>
                            <td><?= number_format($item["nilaiAkhir"], 1) ?></td>
                            <td><?= $item["kehadiran"] ?>%</td>
                            <td><?= htmlspecialchars($item["alasan"]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($jumlahTidakLulus == 0): ?>
                        <tr>
                            <td colspan="6">
                                Semua mahasiswa dinyatakan lulus.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <!-- BOBOT PENILAIAN -->
    <div class="two-column">
        <section class="panel">
            <h3>Informasi Bobot Penilaian</h3>
            <p>Menggunakan perulangan do while.</p>
            <?php
            $indexBobot = 0;
            do {
                $komponen = $komponenBobot[$indexBobot];
            ?>
                <div class="weight-row">
                    <span><?= $komponen["nama"] ?></span>
                    <strong>
                        <?= $komponen["bobot"] * 100 ?>%
                    </strong>
                </div>
            <?php
                $indexBobot++;
            } while ($indexBobot < count($komponenBobot));
            ?>
            <div class="weight-row total-weight">
                <span>Total Bobot</span>
                <strong>100%</strong>
            </div>
        </section>
        <!-- BREAK -->
        <section class="panel">
            <h3>Contoh Break Statement</h3>
            <p>Mahasiswa pertama yang tidak lulus.</p>
            <?php if ($mahasiswaPertamaTidakLulus !== null): ?>
                <div class="highlight">
                    <h2>
                        <?= htmlspecialchars($mahasiswaPertamaTidakLulus["nama"]) ?>
                    </h2>
                    <p>
                        NIM: <?= htmlspecialchars($mahasiswaPertamaTidakLulus["nim"]) ?>
                    </p>
                    <p>
                        Nilai Akhir:
                        <?= $mahasiswaPertamaTidakLulus["nilaiAkhir"] ?>
                    </p>
                </div>
            <?php else: ?>
                <p>Semua mahasiswa lulus.</p>
            <?php endif; ?>
        </section>
    </div>
    <!-- DEMONSTRASI TIPE DATA -->
    <section class="panel">
        <h3>Demonstrasi Tipe Data PHP</h3>
        <p>Menggunakan gettype() dan var_dump().</p>
        <?php foreach ($contohTipeData as $namaVariabel => $nilaiVariabel): ?>
            <div class="type-row">
                <strong>$<?= htmlspecialchars($namaVariabel) ?></strong>
                <span>
                    Tipe Data: <?= gettype($nilaiVariabel) ?>
                </span>
                <code>
                    <?php
                    ob_start();
                    var_dump($nilaiVariabel);
                    echo htmlspecialchars(trim(ob_get_clean()));
                    ?>
                </code>
            </div>
        <?php endforeach; ?>
    </section>
</main>
<footer>
    <p>STTI NIIT I-Tech | Praktikum PHP Native</p>
</footer>
</body>
</html>
