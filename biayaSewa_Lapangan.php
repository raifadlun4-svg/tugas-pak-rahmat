<!DOCTYPE html>
<html>
<head>
    <title>Program Biaya Sewa Lapangan Olahraga</title>
</head>
<body>
    <h2>Form Sewa Lapangan Olahraga</h2>
    <form method="post">
        Nama Penyewa: <input type="text" name="nama" required><br><br>
        Pilih Lapangan:
        <select name="lapangan" required>
            <option value="futsal">Futsal - Rp 100.000/jam</option>
            <option value="basket">Basket - Rp 80.000/jam</option>
            <option value="badminton">Badminton - Rp 50.000/jam</option>
        </select><br><br>
        Lama Sewa (jam): <input type="number" name="jam" min="1" required><br><br>
        <input type="submit" name="sewa" value="Hitung Biaya">
    </form>

    <?php
    if (isset($_POST['sewa'])) {
        $nama = $_POST['nama'];
        $lapangan = $_POST['lapangan'];
        $jam = $_POST['jam'];
        $tarif = 0;

        if ($lapangan == "futsal") {
            $tarif = 100000;
        } elseif ($lapangan == "basket") {
            $tarif = 80000;
        } elseif ($lapangan == "badminton") {
            $tarif = 50000;
        }

        $total = $tarif * $jam;

        if ($jam >= 5) {
            $diskon = 0.20 * $total;
        } elseif ($jam >= 3) {
            $diskon = 0.10 * $total;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - $diskon;

        echo "<h3>Nota Sewa Lapangan</h3>";
        echo "Nama Penyewa : $nama <br>";
        echo "Jenis Lapangan : $lapangan <br>";
        echo "Lama Sewa : $jam jam<br>";
        echo "Tarif per Jam : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
        echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar : Rp " . number_format($total_bayar, 0, ',', '.') . "</b>";
    }
    ?>
</body>
</html>
