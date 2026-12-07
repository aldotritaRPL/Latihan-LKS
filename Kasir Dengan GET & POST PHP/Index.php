<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>
</head>
<body>
    <h2>Kasir — Data Pelanggan</h2>
    <form action="proses.php" method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama_pelanggan" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email_pelanggan" required><br><br>

        <hr>
        <h3>Detail Barang</h3>

        <label>Nama Barang:</label><br>
        <input type="text" name="nama_barang" placeholder="Contoh: KOPI Susu" required><br><br>

        <label>Harga Satuan (Rp):</label><br>
        <input type="number" name="harga_satuan" min="1" step="1" required><br><br>

        <label>Jumlah (Qty):</label><br>
        <input type="number" name="jumlah" min="1" step="1" required><br><br>

        <label>Diskon (%):</label><br>
        <input type="number" name="diskon" min="0" max="100" step="1" value="0"><br><br>

        <label>Uang Bayar (Rp):</label><br>
        <input type="number" name="uang_bayar" min="1" step="1" required><br><br>
        
        <button type="submit" name="proses_kasir">Proses Transaksi</button>
    </form>
</body>
</html>