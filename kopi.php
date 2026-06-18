<?php

class User {
    public $nama;
    private $poinMember = 0;

    public function __construct($nama, $poinMember = 0) {
        $this->nama = $nama;
        $this->poinMember = $poinMember;
    }

     public function setPoinMember($poin) {
        $this->poinMember = $poin;
    }

    // Getter
    public function getPoinMember() {
        return $this->poinMember;
    }

}

class Menu {
    public $namaMenu;
    public $harga;

    public function __construct($namaMenu, $harga) {
        $this->namaMenu = $namaMenu;
        $this->harga = $harga;
    }
}

class Kopi extends Menu {
    public $ukuran;

    public function __construct($namaMenu, $harga, $ukuran) {
        parent::__construct($namaMenu, $harga);
        $this->ukuran = $ukuran;
    }
}

class NonKopi extends Menu {
    public $rasa;

    public function __construct($namaMenu, $harga, $rasa) {
        parent::__construct($namaMenu, $harga);
        $this->rasa = $rasa;
    }
}

class TambahPesanan {
    public $daftarMenu = [];
    public $totalHarga = 0;

    public function tambahMenu($menu) {
        $this->daftarMenu[] = $menu;
        $this->totalHarga += $menu->harga;
    }

    public function hitungTotal() {
        return $this->totalHarga;
    }
}

class Voucher {
    public $diskon = 0;

    public function gunakanVoucher($kode) {
        if ($kode === "OOP2026") {
            $this->diskon = 0.10;
        } else {
            $this->diskon = 0;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Kopinesia</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }

        .nama {
            width: 293px;
            height: 25px;
            border-radius: 5px;
            border: 1px solid #505050;
        }
        .voucher {
            width: 293px;
            height: 25px;
            border-radius: 5px;
            border: 1px solid #505050;
        }
        .minum{
            width: 300px;
            height: 30px;
            border-radius: 5px;
        }

        .menu{
            width: 300px;
            height: 30px;
            border-radius: 5px;
        }

        .ukuran {
            width: 300px;
            height: 30px;
            border-radius: 5px;
        }

        .btn {
            width: 300px;
            height: 35px;
            background-color: #1d1000;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #2a1701;
        }

        
    </style>
</head>
<body>

<h2>Coffee System Modern UI</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama Customer" class="nama">
    <br><br>

    <select name="minum" class="minum">
        <option value="americano">Americano</option>
        <option value="latte">Latte</option>
        <option value="matcha">Matcha</option>
        <option value="chocolate">Chocolate</option>
    </select>
    <br><br>

    <select name="menu" class="menu">
        <option value="kopi">Kopi</option>
        <option value="nonKopi">Non-Kopi</option>
    </select>
    <br><br>

    <select name="ukuran" class="ukuran">
        <option value="small">Small</option>
        <option value="medium">Medium</option>
        <option value="large">Large</option>
    </select>
    <br><br>

    <input type="text" name="voucher" placeholder="Voucher (OOP2026)" class="voucher">
    <br><br>

    <button type="submit" class="btn">Order Now</button>
</form>

<?php
$riwayat = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST["nama"];
    $minum = $_POST["minum"];
    $menu = $_POST["menu"];
    $ukuran = $_POST["ukuran"];
    $kodevoucher = $_POST["voucher"];

    $hargaMenu = [
        "americano" => 35000,
        "latte" => 30000,
        "matcha" => 25000,
        "chocolate" => 23000
    ];

    $harga = $hargaMenu[$minum];

    if ($ukuran == "medium") {
        $harga += 5000;
    } elseif ($ukuran == "large") {
        $harga += 10000;
    }

    $user = new User($nama);

    $pesanan = new Kopi($minum, $harga, $ukuran);

    $order = new TambahPesanan();
    $order->tambahMenu($pesanan);

    $voucher = new Voucher();
    $voucher->gunakanVoucher($kodevoucher);

    $hargaAwal = $order->hitungTotal();
    $diskon = $hargaAwal * $voucher->diskon;
    $totalBayar = $hargaAwal - $diskon;

    $user->setPoinMember(floor($totalBayar / 10000));

    date_default_timezone_set("Asia/Jakarta");
    $riwayat[] = [
        "bulan" => date("d-m-y"),
        "jam" => date("H:i:s"),
    ];

    echo "<h3>Riwayat Transaksi</h3>";

    foreach ($riwayat as $data) {
        echo $data['bulan'] . " - ";
        echo $data['jam'];
    }
 
    echo "
    <h3>Order Summary</h3>
    Nama : {$user->nama}<br>
    Menu : {$pesanan->namaMenu}<br>
    Harga Awal : Rp " . number_format($hargaAwal,0,",",".") . "<br>
    Diskon : Rp " . number_format($diskon,0,",",".") . "<br>
    Total Bayar : Rp " . number_format($totalBayar,0,",",".") . "<br>
    Poin : {$user->getPoinMember()}<br><br>";

}
?>
</body>
</html>