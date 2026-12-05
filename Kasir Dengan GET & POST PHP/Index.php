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

        <button type="submit" name="proses_kasir">Proses Transaksi</button>
    </form>
</body>
</html>