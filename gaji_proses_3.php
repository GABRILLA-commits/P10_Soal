<html>
<head>
    <title>Total Gaji Golongan</title>
</head>
<body>
    <h1>Rincian Gaji Berdasarkan Golongan</h1>
    <?php
    $jamKerja = $_POST['jam_kerja'];
    $golongan = $_POST['golongan'];
    $jamNormal = 48;
    $upahLembur = 3000;
    $upahNormal = 0;

    // 1. Menentukan Upah Normal berdasarkan Golongan (Menggunakan IF-ELSEIF)
    if ($golongan == 'A') {
        $upahNormal = 4000;
    } elseif ($golongan == 'B') {
        $upahNormal = 5000;
    } elseif ($golongan == 'C') {
        $upahNormal = 6000;
    } elseif ($golongan == 'D') {
        $upahNormal = 7500;
    } else {
        die("Golongan tidak valid."); // Berhenti jika ada error input
    }

    // 2. Menghitung Total Gaji (Logika sama dengan Soal 2)
    if ($jamKerja > $jamNormal) {
        $jamLembur = $jamKerja - $jamNormal;
        $gajiNormal = $jamNormal * $upahNormal;
        $gajiLembur = $jamLembur * $upahLembur;
        $totalGaji = $gajiNormal + $gajiLembur;

        echo "<p>Golongan: $golongan (Upah Normal/Jam: Rp ".number_format($upahNormal).")</p>";
        echo "<p>Jam Lembur: $jamLembur jam x Rp ".number_format($upahLembur)."</p>";
    } else {
        $totalGaji = $jamKerja * $upahNormal;
        echo "<p>Golongan: $golongan (Upah Normal/Jam: Rp ".number_format($upahNormal).")</p>";
    }

    echo "<h3>Total Upah yang diterima: Rp <b>".number_format($totalGaji)."</b></h3>";
    ?>
</body>
</html>