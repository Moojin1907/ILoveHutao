<?php
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 2, ',', '.');
}

$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST["nama"]);
    $nilai = floatval($_POST["nilai"]);
    $ontime_last_year = isset($_POST["ontime_last_year"]);
    $ontime_now = isset($_POST["ontime_now"]);

    $potongan = 0;
    $potongan_tunai = 30000;

    if ($ontime_last_year && $ontime_now) {
        $potongan = 0.10 * $nilai + $potongan_tunai;
        if ($potongan > $nilai) {
            $potongan = $nilai;
        }
        $keterangan = "Memenuhi syarat: mendapat potongan 10% + Rp 30.000";
    } else {
        $keterangan = "Tidak memenuhi syarat potongan.";
    }

    $nilai_akhir = $nilai - $potongan;
    if ($nilai_akhir < 0) $nilai_akhir = 0;

    $hasil = "
    <div class='result'>
        <h3>Rincian Pembayaran</h3>
        <p><b>Nama:</b> $nama</p>
        <p><b>Nilai Pajak Awal:</b> " . formatRupiah($nilai) . "</p>
        <p><b>Status Tahun Lalu:</b> " . ($ontime_last_year ? "Tidak terlambat" : "Terlambat") . "</p>
        <p><b>Status Saat Bayar:</b> " . ($ontime_now ? "Tidak terlambat" : "Terlambat") . "</p>
        <p><b>Keterangan:</b> $keterangan</p>
        <p><b>Total Potongan:</b> " . formatRupiah($potongan) . "</p>
        <p><b>Nilai Pajak Dibayar:</b> " . formatRupiah($nilai_akhir) . "</p>
    </div>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Potongan Pajak PBB</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            max-width: 400px;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input[type="checkbox"] {
            margin-right: 6px;
        }
        button {
            margin-top: 15px;
            background: #4CAF50;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .result {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            max-width: 400px;
        }
    </style>
</head>
<body>

<h2>Hitung Potongan Pajak Bumi & Bangunan</h2>
<form method="post">
    <label>Nama Pembayar:</label>
    <input type="text" name="nama" required>

    <label>Nilai Pajak (Rp):</label>
    <input type="number" name="nilai" required>

    <label><input type="checkbox" name="ontime_last_year"> Tahun lalu tidak terlambat</label>
    <label><input type="checkbox" name="ontime_now"> Saat ini tidak terlambat</label>

    <button type="submit">Hitung</button>
</form>

<?php
if ($hasil) {
    echo $hasil;
}
?>

</body>
</html>