<!DOCTYPE html>
<html lang="id">
<head>
    <!-- <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <title>Form Input Nama & Email</title>
</head>
<body>
    <h2>Form Pendaftaran</h2>

    <!-- Atribut action mengarah ke proses.php dengan metode POST-->
    <form action="proses.php" method="POST">
        <label for="nama">Nama Lengkap:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="email">Alamat Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <button type="submit">Kirim Data</button>
    </form>
</body>
</html>