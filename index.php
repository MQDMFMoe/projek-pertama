<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempahan Makanan Kantin</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <main class="container">
        <h1>Tempahan Makanan Kantin</h1>
        
        <form method="POST" action="simpan_tempahan.php">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" required placeholder="Masukkan nama anda">
            </div>

            <div class="form-group">
                <label for="menu">Menu:</label>
                <select id="menu" name="menu" required>
                    <option value="" disabled selected>-- Pilih Menu --</option>
                    <option value="Nasi Lemak">Nasi Lemak</option>
                    <option value="Roti Canai">Roti Canai</option>
                    <option value="Nasi Goreng">Nasi Goreng</option>
                    <option value="Teh Tarik">Teh Tarik</option>
                </select>
            </div>

            <button type="submit">Tempah Sekarang</button>
        </form>
    </main>

</body>
</html>