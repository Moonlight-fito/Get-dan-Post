<html>
<head>
    <title>Soal 1 - Hitung Bunga</title>
</head>
<body>
    <h1>Kalkulator Saldo Akhir</h1>
    <p>Contoh: Saldo 1.000.000, Bunga 0.25%, Selama 11 bulan</p>
    
    <form method="post" action="soal1_proses.php">
    <table>
        <tr>
            <td>Saldo Awal (Rp)</td>
            <td>:</td>
            <td><input type="text" name="saldo_awal"></td>
        </tr>
        <tr>
            <td>Bunga per Bulan (%)</td>
            <td>:</td>
            <td><input type="text" name="bunga_persen"></td>
        </tr>
        <tr>
            <td>Lama Bulan</td>
            <td>:</td>
            <td><input type="text" name="lama_bulan"></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>
                <input type="submit" value="Hitung">
                <input type="reset" value="Hapus">
            </td>
        </tr>
    </table>
    </form>
</body>
</html>