<html>
<head>
    <title>Hasil Cek Tahun Kabisat</title>
</head>
<body>
    <h1>Hasil Pengecekan Tahun</h1>
    <?php
    $tahun = $_POST['tahun'];

    // Logika Kabisat: (Habis dibagi 400) ATAU (Habis dibagi 4 DAN tidak habis dibagi 100)
    if (($tahun % 400 == 0) || (($tahun % 4 == 0) && ($tahun % 100 != 0))) {
        $status = "adalah TAHUN KABISAT";
    } else {
        $status = "bukan tahun kabisat";
    }

    echo "<p>Tahun <b>$tahun</b> $status.</p>";
    ?>
</body>
</html>