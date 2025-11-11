<html>
<head>
    <title>Hasil Perhitungan Bunga</title>
</head>
<body>
    <h1>Hasil Perhitungan Saldo Akhir</h1>

    <?php
    // 1. Ambil data dari POST
    $saldo_awal = $_POST['saldo_awal'];
    $bunga_persen = $_POST['bunga_persen'];
    $lama_bulan = $_POST['lama_bulan'];

    // 2. Lakukan perhitungan
    // Hitung bunga per bulan (Rp)
    $bunga_per_bulan_rp = $saldo_awal * ($bunga_persen / 100);
    
    // Hitung total bunga selama n bulan
    $total_bunga = $bunga_per_bulan_rp * $lama_bulan;
    
    // Hitung saldo akhir
    $saldo_akhir = $saldo_awal + $total_bunga;

    // 3. Tampilkan hasil
    echo "<table>";
    echo "<tr><td>Saldo Awal</td><td>: Rp. ".number_format($saldo_awal)."</td></tr>";
    echo "<tr><td>Bunga per Bulan</td><td>: ".$bunga_persen." %</td></tr>";
    echo "<tr><td>Lama Menabung</td><td>: ".$lama_bulan." bulan</td></tr>";
    echo "<tr><td colspan='3'><hr></td></tr>";
    echo "<tr><td>Bunga per Bulan</td><td>: Rp. ".number_format($bunga_per_bulan_rp)."</td></tr>";
    echo "<tr><td>Total Bunga</td><td>: Rp. ".number_format($total_bunga)."</td></tr>";
    echo "<tr><td><b>Saldo Akhir</b></td><td><b>: Rp. ".number_format($saldo_akhir)."</b></td></tr>";
    echo "</table>";
    ?>

    <br>
    <a href="soal1_form.php">Kembali ke Form</a>

</body>
</html>