<html>
<head>
    <title>Hasil Perhitungan Pecahan Uang</title>
</head>
<body>
    <h1>Hasil Perhitungan Pecahan Uang</h1>

    <?php
    // 1. Ambil data dari POST dan ubah ke angka (integer)
    $jumlah_uang = (int)$_POST['jumlah_uang'];

    // 2. Simpan jumlah uang asli untuk ditampilkan nanti
    $uang_asli = $jumlah_uang;

    // 3. Tentukan daftar pecahan uang dari terbesar
    $pecahan = [100000, 50000, 20000, 5000, 100, 50];

    echo "<p>Jumlah uang yang Anda masukkan: <b>Rp. " . number_format($uang_asli) . "</b></p>";
    echo "<p>Akan dipecah menjadi:</p>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Pecahan</th><th>Jumlah Lembar/Keping</th></tr>";

    // 4. Looping untuk setiap pecahan
    foreach ($pecahan as $nilai_pecahan) {
        // Hitung jumlah lembar: bagi jumlah uang dengan nilai pecahan
        // (int) digunakan untuk mengambil bilangan bulatnya saja (integer division)
        $jumlah_lembar = (int)($jumlah_uang / $nilai_pecahan);
        
        // Hitung sisa uang: gunakan operator modulo (%)
        $jumlah_uang = $jumlah_uang % $nilai_pecahan;
        
        // Tampilkan hasilnya di tabel
        echo "<tr>";
        echo "<td>Rp. " . number_format($nilai_pecahan) . "</td>";
        echo "<td>" . $jumlah_lembar . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    // 5. Tampilkan sisa uang jika ada (misal pecahan 25, 1, dll tidak ada)
    if ($jumlah_uang > 0) {
        echo "<p><b>Sisa uang yang tidak bisa dipecah: Rp. " . number_format($jumlah_uang) . "</b></p>";
    }
    ?>

    <br>
    <a href="soal2_form.php">Kembali ke Form</a>

</body>
</html>