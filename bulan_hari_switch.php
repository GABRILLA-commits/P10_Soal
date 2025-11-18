<?php

$angkaBulan = date("n");


$tahunSekarang = date("Y");

$namaBulan = "";
$jumlahHari = 0;


$isKabisat = (($tahunSekarang % 400 == 0) || (($tahunSekarang % 4 == 0) && ($tahunSekarang % 100 != 0)));

switch ($angkaBulan) {
    case 1:
        $namaBulan = "Januari";
        $jumlahHari = 31;
        break;
    case 2:
        $namaBulan = "Februari";
        $jumlahHari = $isKabisat ? 29 : 28;
        break;
    case 3:
        $namaBulan = "Maret";
        $jumlahHari = 31;
        break;
    case 4:
        $namaBulan = "April";
        $jumlahHari = 30;
        break;
    case 5:
        $namaBulan = "Mei";
        $jumlahHari = 31;
        break;
    case 6:
        $namaBulan = "Juni";
        $jumlahHari = 30;
        break;
    case 7:
        $namaBulan = "Juli";
        $jumlahHari = 31;
        break;
    case 8:
        $namaBulan = "Agustus";
        $jumlahHari = 31;
        break;
    case 9:
        $namaBulan = "September";
        $jumlahHari = 30;
        break;
    case 10:
        $namaBulan = "Oktober";
        $jumlahHari = 31;
        break;
    case 11:
        $namaBulan = "November";
        $jumlahHari = 30;
        break;
    case 12:
        $namaBulan = "Desember";
        $jumlahHari = 31;
        break;
    default:
        $namaBulan = "Tidak Diketahui";
        $jumlahHari = 0;
        break;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jumlah Hari Bulan Ini</title>
</head>
<body>
    <h1>Jumlah Hari dalam Bulan Saat Ini</h1>
    <p>Bulan saat ini adalah <b><?php echo $namaBulan; ?></b> (<?php echo $angkaBulan; ?>).</p>
    <p>Tahun saat ini: <?php echo $tahunSekarang; ?> (<?php echo $isKabisat ? 'Tahun Kabisat' : 'Bukan Tahun Kabisat'; ?>)</p>
    <p>Jumlah hari dalam bulan ini adalah <b><?php echo $jumlahHari; ?> hari</b>.</p>
</body>
</html>