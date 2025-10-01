<!DOCTYPE html>
<html>
<head>
    <title>Program Layanan Laundry</title>
</head>
<body>
    <h2>Form Layanan Laundry</h2>
    <form method="post">
        Nama Pelanggan: <input type="text" name="nama" required><br><br>
        Pilih Layanan:
        <select name="layanan" required>
            <option value="kiloan">Laundry Kiloan - Rp 7.000/kg</option>
            <option value="express">Laundry Express - Rp 10.000/kg</option>
            <option value="satuan">Laundry Satuan - Rp 5.000/pcs</option>
        </select><br><br>
        Jumlah (kg/pcs): <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" name="proses" value="Proses Laundry">
    </form>

    <?php
    if (isset($_POST['proses'])) {
        $nama = $_POST['nama'];
        $layanan = $_POST['layanan'];
        $jumlah = $_POST['jumlah'];
        $tarif = 0;

        if ($layanan == "kiloan") {
            $tarif = 7000;
        } elseif ($layanan == "express") {
            $tarif = 10000;
        } elseif ($layanan == "satuan") {
            $tarif = 5000;
        }

        $total = $tarif * $jumlah;

        if ($jumlah >= 10) {
            $diskon = 0.20 * $total;
        } elseif ($jumlah >= 5) {
            $diskon = 0.10 * $total;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - $diskon;

        echo "<h3>Struk Laundry</h3>";
        echo "Nama Pelanggan : $nama <br>";
        echo "Jenis Layanan : $layanan <br>";
        echo "Jumlah : $jumlah (kg/pcs) <br>";
        echo "Tarif : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
        echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar : Rp " . number_format($total_bayar, 0, ',', '.') . "</b>";
    }
    ?>
</body>
</html>
