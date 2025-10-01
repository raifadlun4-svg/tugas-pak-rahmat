<!DOCTYPE html>
<html>
<head>
    <title>Program Parkir Kendaraan</title>
</head>
<body>
    <h2>Form Input Parkir Kendaraan</h2>
    <form method="post">
        Plat Nomor Kendaraan: <input type="text" name="plat" required><br><br>
        
        Jenis Kendaraan:
        <select name="jenis" required>
            <option value="Motor">Motor (Rp 2.000/jam)</option>
            <option value="Mobil">Mobil (Rp 5.000/jam)</option>
            <option value="Bus">Bus (Rp 10.000/jam)</option>
        </select><br><br>

        Lama Parkir (jam): <input type="number" name="jam" min="1" required><br><br>

        <input type="submit" name="hitung" value="Hitung Parkir">
    </form>
    <hr>

    <?php
    if (isset($_POST['hitung'])) {
        $plat = $_POST['plat'];
        $jenis = $_POST['jenis'];
        $jam = $_POST['jam'];

        if ($jenis == "Motor") {
            $tarif = 2000;
        } elseif ($jenis == "Mobil") {
            $tarif = 5000;
        } else {
            $tarif = 10000;
        }

        $total = $tarif * $jam;

        if ($jam > 10) {
            $diskon = 0.10 * $total;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - $diskon;

        echo "<h2>Karcis Parkir Kendaraan</h2>";
        echo "Plat Nomor     : " . htmlspecialchars($plat) . "<br>";
        echo "Jenis Kendaraan: $jenis <br>";
        echo "Tarif Per Jam  : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
        echo "Lama Parkir    : $jam jam<br>";
        echo "Total Biaya    : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar  : Rp " . number_format($total_bayar, 0, ',', '.') . "</b><br>";
    }
    ?>
</body>
</html>
