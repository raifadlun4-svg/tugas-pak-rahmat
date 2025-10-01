<!DOCTYPE html>
<html>
<head>
    <title>Program Pemesanan Makanan di Restoran</title>
</head>
<body>
    <h2>Form Pemesanan Makanan</h2>
    <form method="post">
        Nama Pelanggan: <input type="text" name="nama" required><br><br>
        
        Pilih Menu Makanan:
        <select name="menu" required>
            <option value="Nasi Goreng">Nasi Goreng (Rp 20.000)</option>
            <option value="Mie Ayam">Mie Ayam (Rp 15.000)</option>
            <option value="Soto">Soto (Rp 18.000)</option>
            <option value="Bakso">Bakso (Rp 15.000)</option>
        </select><br><br>

        Jumlah Porsi: <input type="number" name="porsi" min="1" required><br><br>

        <input type="submit" name="pesan" value="Pesan Sekarang">
    </form>
    <hr>

    <?php
    if (isset($_POST['pesan'])) {
        $nama = $_POST['nama'];
        $menu = $_POST['menu'];
        $porsi = $_POST['porsi'];

        if ($menu == "Nasi Goreng") {
            $harga = 20000;
        } elseif ($menu == "Mie Ayam") {
            $harga = 15000;
        } elseif ($menu == "Soto") {
            $harga = 18000;
        } else {
            $harga = 15000;
        }

        $total = $harga * $porsi;

        if ($porsi >= 10) {
            $diskon = 0.25 * $total;
        } elseif ($porsi >= 5) {
            $diskon = 0.15 * $total;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - $diskon;

        echo "<h2>Nota Pembelian</h2>";
        echo "Nama Pelanggan : " . htmlspecialchars($nama) . "<br>";
        echo "Menu Makanan   : $menu <br>";
        echo "Harga Per Porsi: Rp " . number_format($harga, 0, ',', '.') . "<br>";
        echo "Jumlah Porsi   : $porsi <br>";
        echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar  : Rp " . number_format($total_bayar, 0, ',', '.') . "</b><br>";
    }
    ?>
</body>
</html>

