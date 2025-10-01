<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket Bioskop</title>
</head>
<body>
    <h2>Program Pemesanan Tiket Bioskop</h2>
    <form method="post">
        Nama Pembeli: <input type="text" name="nama" required><br><br>
        Pilih Jenis Film: 
        <select name="film" required>
            <option value="2D">2D (Rp 40.000)</option>
            <option value="3D">3D (Rp 60.000)</option>
            <option value="IMAX">IMAX (Rp 100.000)</option>
        </select><br><br>
        Jumlah Tiket: <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" name="pesan" value="Pesan Tiket">
    </form>
    <hr>

    <?php
    if(isset($_POST['pesan'])){
        $nama = $_POST['nama'];
        $film = $_POST['film'];
        $jumlah = $_POST['jumlah'];

        if($film == "2D"){
            $harga = 40000;
        } elseif($film == "3D"){
            $harga = 60000;
        } else {
            $harga = 100000;
        }

        $total = $harga * $jumlah;

        if($jumlah >= 5){
            $diskon = 0.20 * $total;
        } elseif($jumlah >= 3){
            $diskon = 0.10 * $total;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - $diskon;

        echo "<h3>Struk Pemesanan Tiket Bioskop</h3>";
        echo "Nama Pembeli : $nama <br>";
        echo "Jenis Film   : $film <br>";
        echo "Harga Tiket  : Rp " . number_format($harga,0,',','.') . "<br>";
        echo "Jumlah Tiket : $jumlah <br>";
        echo "Total Harga  : Rp " . number_format($total,0,',','.') . "<br>";
        echo "Diskon       : Rp " . number_format($diskon,0,',','.') . "<br>";
        echo "<b>Total Bayar : Rp " . number_format($total_bayar,0,',','.') . "</b><br>";
    }
    ?>
</body>
</html>
