<?php

// ==========================================
// 1. CONSTANT DAN VARIABLE
// ==========================================

define("NAMA_KAMPUS", "STTI NIIT I-Tech");
define("BATAS_NILAI_LULUS", 60);
define("BATAS_KEHADIRAN", 75);

$namaAplikasi = "Student Registration & Result Checker";
$mataKuliah = "Perancangan dan Pemrograman Web";
$tahunAkademik = "2026/2027";
$pertemuan = 10;

// ==========================================
// 2. BOBOT PENILAIAN
// ==========================================

$bobotTugas = 0.30;
$bobotUTS = 0.30;
$bobotUAS = 0.40;

// ==========================================
// 3. ARRAY DATA MAHASISWA
// ==========================================

$dataMahasiswa = [
    [
        "nim" => "412610001",
        "nama" => "Andi",
        "tugas" => 90,
        "uts" => 85,
        "uas" => 95,
        "kehadiran" => 100
    ],
    [
        "nim" => "412610002",
        "nama" => "Budi",
        "tugas" => 75,
        "uts" => 70,
        "uas" => 80,
        "kehadiran" => 85
    ],
    [
        "nim" => "412610003",
        "nama" => "Citra",
        "tugas" => 60,
        "uts" => 55,
        "uas" => 65,
        "kehadiran" => 90
    ],
    [
        "nim" => "412610004",
        "nama" => "Dina",
        "tugas" => 85,
        "uts" => 90,
        "uas" => 80,
        "kehadiran" => 70
    ],
    [
        "nim" => "412610005",
        "nama" => "Eko",
        "tugas" => 45,
        "uts" => 50,
        "uas" => 40,
        "kehadiran" => 80
    ],
    [
        "nim" => "412610006",
        "nama" => "Fajar",
        "tugas" => 70,
        "uts" => 65,
        "uas" => 75,
        "kehadiran" => 90
    ],
    [
        "nim" => "412610007",
        "nama" => "Gita",
        "tugas" => 80,
        "uts" => 75,
        "uas" => 85,
        "kehadiran" => 95
    ],
    [
        "nim" => "412610008",
        "nama" => "Hana",
        "tugas" => 50,
        "uts" => 60,
        "uas" => 55,
        "kehadiran" => 65
    ],
    [
        "nim" => "412610009",
        "nama" => "Indra",
        "tugas" => 95,
        "uts" => 90,
        "uas" => 95,
        "kehadiran" => 100
    ],
    [
        "nim" => "412610010",
        "nama" => "Julia",
        "tugas" => 70,
        "uts" => 65,
        "uas" => 60,
        "kehadiran" => 80
    ]
];

// ==========================================
// 4. INISIALISASI DATA
// ==========================================

$hasilMahasiswa = [];

$totalNilaiAkhir = 0;

$jumlahLulus = 0;
$jumlahTidakLulus = 0;

$distribusiGrade = [
    "A" => 0,
    "B" => 0,
    "C" => 0,
    "D" => 0,
    "E" => 0
];

// ==========================================
// 5. FOREACH DAN PERHITUNGAN NILAI
// ==========================================

foreach ($dataMahasiswa as $mahasiswa) {
    $nilaiAkhir =
        ($mahasiswa["tugas"] * $bobotTugas) +
        ($mahasiswa["uts"] * $bobotUTS) +
        ($mahasiswa["uas"] * $bobotUAS);

    $nilaiAkhir = round($nilaiAkhir, 1);

    // ======================================
    // 6. IF ELSEIF ELSE - MENENTUKAN GRADE
    // ======================================

    if ($nilaiAkhir >= 85) {
        $grade = "A";
    } elseif ($nilaiAkhir >= 75) {
        $grade = "B";
    } elseif ($nilaiAkhir >= 65) {
        $grade = "C";
    } elseif ($nilaiAkhir >= 50) {
        $grade = "D";
    } else {
        $grade = "E";
    }

    // ======================================
    // 7. SWITCH CASE
    // ======================================

    switch ($grade) {
        case "A":
            $keteranganGrade = "Sangat Baik";
            break;

        case "B":
            $keteranganGrade = "Baik";
            break;

        case "C":
            $keteranganGrade = "Cukup";
            break;

        case "D":
        case "E":
            $keteranganGrade = "Perlu Perbaikan";
            break;

        default:
            $keteranganGrade = "Tidak diketahui";
    }

    // ======================================
    // 8. OPERATOR LOGIKA
    // ======================================

    $memenuhiSyarat =
        ($nilaiAkhir >= BATAS_NILAI_LULUS) &&
        ($mahasiswa["kehadiran"] >= BATAS_KEHADIRAN);

    $status = $memenuhiSyarat
        ? "Lulus"
        : "Tidak Lulus";

    // ======================================
    // 9. NESTED IF
    // ======================================

    if ($memenuhiSyarat) {
        $alasan = "Memenuhi persyaratan";
    } else {
        if (
            $nilaiAkhir < BATAS_NILAI_LULUS &&
            $mahasiswa["kehadiran"] < BATAS_KEHADIRAN
        ) {
            $alasan = "Nilai dan kehadiran tidak memenuhi persyaratan";
        } elseif ($nilaiAkhir < BATAS_NILAI_LULUS) {
            $alasan = "Nilai akhir tidak memenuhi syarat";
        } elseif ($mahasiswa["kehadiran"] < BATAS_KEHADIRAN) {
            $alasan = "Kehadiran tidak memenuhi syarat";
        } else {
            $alasan = "Tidak memenuhi persyaratan";
        }
    }

    // ======================================
    // 10. MENYIMPAN HASIL KE ARRAY
    // ======================================

    $hasilMahasiswa[] = [
        "nim" => $mahasiswa["nim"],
        "nama" => $mahasiswa["nama"],
        "tugas" => $mahasiswa["tugas"],
        "uts" => $mahasiswa["uts"],
        "uas" => $mahasiswa["uas"],
        "kehadiran" => $mahasiswa["kehadiran"],
        "nilaiAkhir" => $nilaiAkhir,
        "grade" => $grade,
        "keteranganGrade" => $keteranganGrade,
        "status" => $status,
        "alasan" => $alasan
    ];

    // ======================================
    // 11. OPERATOR ASSIGNMENT DAN INCREMENT
    // ======================================

    $totalNilaiAkhir += $nilaiAkhir;
    $distribusiGrade[$grade]++;

    if ($memenuhiSyarat) {
        $jumlahLulus++;
    } else {
        $jumlahTidakLulus++;
    }
}

// ==========================================
// 12. STATISTIK
// ==========================================

$totalMahasiswa = count($dataMahasiswa);

$rataRata = $totalMahasiswa > 0
    ? $totalNilaiAkhir / $totalMahasiswa
    : 0;

$persentaseLulus = $totalMahasiswa > 0
    ? ($jumlahLulus / $totalMahasiswa) * 100
    : 0;

$persentaseTidakLulus = $totalMahasiswa > 0
    ? ($jumlahTidakLulus / $totalMahasiswa) * 100
    : 0;

// ==========================================
// 13. BREAK
// ==========================================

$mahasiswaPertamaTidakLulus = null;

foreach ($hasilMahasiswa as $item) {
    if ($item["status"] == "Tidak Lulus") {
        $mahasiswaPertamaTidakLulus = $item;
        break;
    }
}

// ==========================================
// 14. DATA LOOPING
// ==========================================

$daftarGrade = ["A", "B", "C", "D", "E"];

$komponenBobot = [
    [
        "nama" => "Tugas",
        "bobot" => $bobotTugas
    ],
    [
        "nama" => "UTS",
        "bobot" => $bobotUTS
    ],
    [
        "nama" => "UAS",
        "bobot" => $bobotUAS
    ]
];

// ==========================================
// 15. CONTOH TIPE DATA
// ==========================================

$contohTipeData = [
    "namaAplikasi" => $namaAplikasi,
    "pertemuan" => $pertemuan,
    "bobotTugas" => $bobotTugas,
    "status" => true,
    "catatan" => null
];
