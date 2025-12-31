<?php
// Memanggil file koneksi database
include 'koneksi.php';

// Query untuk mengambil semua data barang
$query = "SELECT * FROM barang ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .header-info {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .student-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .avatar {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .info-text h2 {
            color: #2d3748;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .info-text p {
            color: #718096;
            font-size: 14px;
            margin: 2px 0;
        }
        
        .info-text .nim {
            color: #667eea;
            font-weight: 600;
        }
        
        .badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        
        h1 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .subtitle {
            color: #718096;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 15px;
            border: none;
            cursor: pointer;
        }
        
        .btn-tambah {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-tambah:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .btn-tambah::before {
            content: "➕";
            font-size: 16px;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 8px 16px;
            font-size: 13px;
            box-shadow: 0 2px 10px rgba(79, 172, 254, 0.3);
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.5);
        }
        
        .btn-hapus {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            padding: 8px 16px;
            font-size: 13px;
            box-shadow: 0 2px 10px rgba(250, 112, 154, 0.3);
        }
        
        .btn-hapus:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(250, 112, 154, 0.5);
        }
        
        .table-wrapper {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table td {
            padding: 16px 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #4a5568;
            font-size: 14px;
        }
        
        table tbody tr {
            transition: all 0.3s ease;
        }
        
        table tbody tr:hover {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            transform: scale(1.01);
        }
        
        .aksi {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #a0aec0;
            font-size: 16px;
        }
        
        .badge-kategori {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .kategori-elektronik { background: #e0f2fe; color: #0369a1; }
        .kategori-pakaian { background: #fce7f3; color: #be185d; }
        .kategori-makanan { background: #fef3c7; color: #92400e; }
        .kategori-minuman { background: #dbeafe; color: #1e40af; }
        .kategori-alat-tulis { background: #e0e7ff; color: #4338ca; }
        .kategori-lainnya { background: #f3f4f6; color: #374151; }
        
        .stok-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .stok-rendah { background: #fee2e2; color: #991b1b; }
        .stok-normal { background: #d1fae5; color: #065f46; }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header-info {
                padding: 15px 20px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .table-wrapper {
                overflow-x: scroll;
            }
        }
    </style>
</head>
<body>
    <div class="header-info">
        <div class="student-info">
            <div class="avatar">N</div>
            <div class="info-text">
                <h2>Nazwa</h2>
                <p class="nim">NIM: 2406030025</p>
                <p>Prodi Bisnis Digital - Semester 3</p>
            </div>
        </div>
        <div class="badge">UAS Bisnis Digital</div>
    </div>

    <div class="container">
        <h1>📦 Sistem Manajemen Barang</h1>
        <p class="subtitle">Kelola data barang dengan mudah dan efisien</p>
        
        <a href="tambah.php" class="btn btn-tambah">Tambah Barang Baru</a>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Tanggal Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Tentukan class kategori
                            $kategori_class = 'kategori-' . strtolower(str_replace(' ', '-', $row['kategori']));
                            
                            // Tentukan badge stok
                            $stok_class = $row['stok'] < 10 ? 'stok-rendah' : 'stok-normal';
                            
                            echo "<tr>";
                            echo "<td><strong>" . $no++ . "</strong></td>";
                            echo "<td><strong>" . htmlspecialchars($row['kode_barang']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                            echo "<td><strong>Rp " . number_format($row['harga'], 0, ',', '.') . "</strong></td>";
                            echo "<td><span class='stok-badge " . $stok_class . "'>" . $row['stok'] . " unit</span></td>";
                            echo "<td><span class='badge-kategori " . $kategori_class . "'>" . htmlspecialchars($row['kategori']) . "</span></td>";
                            echo "<td>" . date('d/m/Y', strtotime($row['tanggal_masuk'])) . "</td>";
                            echo "<td class='aksi'>";
                            echo "<a href='edit.php?id=" . $row['id'] . "' class='btn btn-edit'>✏️ Edit</a>";
                            echo "<a href='hapus.php?id=" . $row['id'] . "' class='btn btn-hapus' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>🗑️ Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='no-data'>📭 Belum ada data barang. Silakan tambah barang baru!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($koneksi);
?>