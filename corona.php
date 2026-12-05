<?php
// ============================================================
// corona.php - satu file mandiri (koneksi + tampilan)
// Jalankan: http://localhost/praktikum/corona.php
// Tidak memerlukan file include lain.
// ============================================================

// --- Konfigurasi koneksi database (default XAMPP) ---
$host     = 'localhost';
$user     = 'root';      // default XAMPP: root
$password = '';         // default XAMPP: kosong
$database = 'db_praktikum';

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die('<center style="font-family:Arial;padding:30px;color:#b00;">'
        . 'Koneksi database gagal: ' . mysqli_connect_error()
        . '<br>Pastikan MySQL di XAMPP sudah Start dan database "db_praktikum" ada.</center>');
}
mysqli_set_charset($koneksi, 'utf8mb4');

// --- Query 1: semua data, diurutkan semester lalu kode mata kuliah ---
$sql = "SELECT kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu
        FROM matakuliah
        ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $sql);

// --- Query 2: total SKS seluruh mata kuliah memakai fungsi SUM() ---
$sqlTotal = "SELECT SUM(sks) AS total_sks, COUNT(*) AS jumlah_mk FROM matakuliah";
$resultTotal = mysqli_query($koneksi, $sqlTotal);
$rowTotal  = mysqli_fetch_assoc($resultTotal);
$totalSks  = $rowTotal['total_sks'] ?? 0;
$jumlahMk  = $rowTotal['jumlah_mk'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mata Kuliah - Praktikum PHP &amp; MySQL</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #222;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            padding: 28px 32px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        h1 { font-size: 22px; margin: 0 0 4px; color: #1f3a93; }
        .sub { color: #666; font-size: 13px; margin: 0 0 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #cfd8e3; padding: 9px 12px; text-align: left; }
        thead th { background: #1f3a93; color: #fff; }
        tbody tr:nth-child(even) { background: #eef3fb; }
        td.no { text-align: center; width: 45px; }
        td.sks, td.semester { text-align: center; }
        .total {
            margin-top: 16px;
            padding: 12px 16px;
            background: #fff4e5;
            border: 1px solid #f0c674;
            border-radius: 8px;
            font-size: 15px;
        }
        .total strong { color: #b25f00; font-size: 17px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Mata Kuliah (matakuliah)</h1>
        <p class="sub">Database: db_praktikum &mdash; diurutkan berdasarkan semester lalu kode mata kuliah</p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Jenis</th>
                    <th>Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Nomor urut dibuat di PHP, dimulai dari 1
                $no = 1;

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td class=\"no\">" . $no . "</td>";
                        echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
                        echo "<td class=\"sks\">" . htmlspecialchars($row['sks']) . "</td>";
                        echo "<td class=\"semester\">" . htmlspecialchars($row['semester']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
                        echo "</tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan=\"7\">Belum ada data pada tabel matakuliah.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <?php
        // Total SKS dari fungsi SUM(sks) ditampilkan di bawah tabel
        echo "<p class=\"total\">Total SKS seluruh mata kuliah: <strong>" . $totalSks
           . "</strong> SKS &nbsp;(" . $jumlahMk . " mata kuliah)</p>";

        mysqli_close($koneksi);
        ?>
    </div>
</body>
</html>
