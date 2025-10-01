<!DOCTYPE html>
<html>
<head>
    <title>Program Pemesanan Tiket Transportasi</title>
</head>
<body>
    <h2>Form Pemesanan Tiket Transportasi</h2>
    <form method="post">
        Nama Penumpang: <input type="text" name="nama" required><br><br>
        Pilih Transportasi:
        <select name="transportasi" required>
            <option value="kereta">Kereta</option>
            <option value="pesawat">Pesawat</option>
            <option value="kapal">Kapal</option>
            <option value="bus">Bus</option>
        </select><br><br>
        Jumlah Tiket: <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" name="pesan" value="Pesan Tiket">
    </form>

    <?php
    if (isset($_POST['pesan'])) {
        $nama = $_POST['nama'];
        $transportasi = $_POST['transportasi'];
        $jumlah = $_POST['jumlah'];
        $harga = 0;

        if ($transportasi == "kereta") {
            $harga = 100000;
        } elseif ($transportasi == "pesawat") {
            $harga = 500000;
        } elseif ($transportasi == "kapal") {
            $harga = 200000;
        } elseif ($transportasi == "bus") {
            $harga = 80000;
        }

        $total = $harga * $jumlah;

        if ($jumlah >= 3) {
            $diskon = 0.15 * $total;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - $diskon;

        echo "<h3>Tiket Perjalanan</h3>";
        echo "Nama Penumpang : $nama <br>";
        echo "Jenis Transportasi : $transportasi <br>";
        echo "Jumlah Tiket : $jumlah <br>";
        echo "Harga per Tiket : Rp " . number_format($harga, 0, ',', '.') . "<br>";
        echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar : Rp " . number_format($total_bayar, 0, ',', '.') . "</b>";
    }
    ?>
</body>
</html>
