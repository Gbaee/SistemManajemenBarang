<?php
include 'koneksi.php';

$pesan = "";
$tipe_pesan = "";

$id = $_GET['id'];

$query = "SELECT * FROM barang WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $tanggal_masuk = mysqli_real_escape_string($koneksi, $_POST['tanggal_masuk']);

    $query_update = "UPDATE barang SET 
                     kode_barang = '$kode_barang',
                     nama_barang = '$nama_barang',
                     harga = '$harga',
                     stok = '$stok',
                     kategori = '$kategori',
                     tanggal_masuk = '$tanggal_masuk'
                     WHERE id = $id";

    if (mysqli_query($koneksi, $query_update)) {
        header("Location: index.php");
        exit();
    } else {
        $pesan = "Error: " . mysqli_error($koneksi);
        $tipe_pesan = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 700px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header h1 {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .header p {
            color: #718096;
            font-size: 15px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 14px;
        }

        label .required {
            color: #f56565;
        }

        input,
        select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: white;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
        }

        select {
            cursor: pointer;
        }

        .tombol-grup {
            margin-top: 35px;
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            padding: 14px 24px;
            text-decoration: none;
            border-radius: 10px;
            cursor: pointer;
            border: none;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: 'Poppins', sans-serif;
        }

        .btn-update {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 172, 254, 0.6);
        }

        .btn-kembali {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-kembali:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }

        .pesan {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
        }

        .pesan-error {
            background: #fee;
            color: #c53030;
            border-left: 4px solid #f56565;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .tombol-grup {
                flex-direction: column;
            }

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Edit Data Barang</h1>
            <p>Perbarui informasi barang yang ingin diubah</p>
        </div>

        <?php if ($pesan != "") { ?>
            <div class="pesan pesan-<?php echo $tipe_pesan; ?>"><?php echo $pesan; ?></div>
        <?php } ?>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="kode_barang">Kode Barang <span class="required">*</span></label>
                    <input type="text" id="kode_barang" name="kode_barang" value="<?php echo htmlspecialchars($data['kode_barang']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori <span class="required">*</span></label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik" <?php if ($data['kategori'] == 'Elektronik') echo 'selected'; ?>>📱 Elektronik</option>
                        <option value="Pakaian" <?php if ($data['kategori'] == 'Pakaian') echo 'selected'; ?>>👕 Pakaian</option>
                        <option value="Makanan" <?php if ($data['kategori'] == 'Makanan') echo 'selected'; ?>>🍔 Makanan</option>
                        <option value="Minuman" <?php if ($data['kategori'] == 'Minuman') echo 'selected'; ?>>🥤 Minuman</option>
                        <option value="Alat Tulis" <?php if ($data['kategori'] == 'Alat Tulis') echo 'selected'; ?>>✏️ Alat Tulis</option>
                        <option value="Lainnya" <?php if ($data['kategori'] == 'Lainnya') echo 'selected'; ?>>📦 Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="form-group full-width">
                <label for="nama_barang">Nama Barang <span class="required">*</span></label>
                <input type="text" id="nama_barang" name="nama_barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="harga">Harga (Rp) <span class="required">*</span></label>
                    <input type="number" id="harga" name="harga" value="<?php echo $data['harga']; ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok <span class="required">*</span></label>
                    <input type="number" id="stok" name="stok" value="<?php echo $data['stok']; ?>" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk <span class="required">*</span></label>
                <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="<?php echo $data['tanggal_masuk']; ?>" required>
            </div>

            <div class="tombol-grup">
                <button type="submit" class="btn btn-update">💾 Update Data</button>
                <a href="index.php" class="btn btn-kembali">↩️ Kembali</a>
            </div>
        </form>
    </div>
</body>

</html>

<?php
mysqli_close($koneksi);
?>