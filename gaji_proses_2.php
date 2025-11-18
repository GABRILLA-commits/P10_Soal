<html>
<head>
    <title>Total Gaji</title>
</head>
<body>
    <h1>Rincian Gaji</h1>
    <?php
    $jamKerja = $_POST['jam_kerja'];
    $jamNormal = 48;
    $upahNormal = 2000;
    $upahLembur = 3000;
    $totalGaji = 0;
    
    // Cek apakah ada jam lembur
    if ($jamKerja > $jamNormal) {
        $jamLembur = $jamKerja - $jamNormal;
        $gajiNormal = $jamNormal * $upahNormal;
        $gajiLembur = $jamLembur * $upahLembur;
        $totalGaji = $gajiNormal + $gajiLembur;
        
        echo "<p>Jam Normal: $jamNormal jam x Rp ".number_format($upahNormal)." = Rp ".number_format($gajiNormal)."</p>";
        echo "<p>Jam Lembur: $jamLembur jam x Rp ".number_format($upahLembur)." = Rp ".number_format($gajiLembur)."</p>";
    } else {
        // Tidak ada lembur
        $totalGaji = $jamKerja * $upahNormal;
        echo "<p>Total Jam Kerja: $jamKerja jam x Rp ".number_format($upahNormal)."</p>";
    }
    
    echo "<h3>Total Upah yang diterima: Rp <b>".number_format($totalGaji)."</b></h3>";
    ?>
</body>
</html>