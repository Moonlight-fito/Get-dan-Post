<html>
<head>
    <title>Hasil Pendaftaran</title>
</head>
<body>
    <?php
    // Ambil semua data dari POST
    $nama = $_POST['nama_lengkap'];
    $tempat = $_POST['tempat_lahir'];
    $tgl = $_POST['tgl'];
    $bln = $_POST['bln'];
    $thn = $_POST['thn'];
    $alamat = $_POST['alamat_rumah'];
    $jk = $_POST['jenis_kelamin'];
    $sekolah = $_POST['asal_sekolah'];
    $uan = $_POST['nilai_uan'];

    // Gabungkan tanggal lahir
    $tanggal_lahir = "$tgl-$bln-$thn";
    ?>

    <h1>Status Pendaftaran</h1>

    <p>Terimakasih <b><?php echo $nama; ?></b> sudah mengisi form pendaftaran.</p>

    <p>Berikut adalah data Anda:</p>
    
    <table cellpadding="3">
        <tr>
            <td>Nama Lengkap</td>
            <td>: <?php echo $nama; ?></td>
        </tr>
        <tr>
            <td>Tempat Lahir</td>
            <td>: <?php echo $tempat; ?></td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td>: <?php echo $tanggal_lahir; ?></td>
        </tr>
        <tr>
            <td>Alamat Rumah</td>
            <td>: <?php echo $alamat; ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>: <?php echo $jk; ?></td>
        </tr>
        <tr>
            <td>Asal Sekolah</td>
            <td>: <?php echo $sekolah; ?></td>
        </tr>
        <tr>
            <td>Nilai UAN</td>
            <td>: <?php echo $uan; ?></td>
        </tr>
    </table>
    
    <br>
    <a href="soal3_form.php">Kembali ke Form</a>

</body>
</html>