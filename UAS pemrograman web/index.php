<?php
// Mengaktifkan laporan error agar mudah debug
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // 1. KONEKSI DATABASE
    // Sesuaikan jika port MySQL kamu bukan 3306 (misal: localhost:3307)
    $koneksi = mysqli_connect("localhost", "root", "", "db_futsal");

    // 2. AMBIL DATA STATISTIK
    // Menggunakan try-catch agar jika tabel belum ada, web tidak langsung mati
    $q_lapangan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM lapangan"));
    $q_member   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM member"));
    $q_pegawai  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pegawai"));
    
    $q_gaji     = mysqli_query($koneksi, "SELECT SUM(gaji) as total FROM gaji_pegawai");
    $row_gaji   = mysqli_fetch_array($q_gaji);
    $total_gaji = $row_gaji['total'] ?? 0;

} catch (Exception $e) {
    // Tampilan jika database belum dinyalakan atau nama DB salah
    die("
    <div style='font-family:sans-serif; text-align:center; padding:50px;'>
        <h2 style='color:#d32f2f;'>Koneksi Database Gagal!</h2>
        <p>Pastikan <b>XAMPP Control Panel</b> sudah dibuka dan <b>MySQL</b> sudah di-klik START.</p>
        <div style='background:#f8f9fa; padding:15px; display:inline-block; border:1px solid #ddd; border-radius:8px; margin-top:20px;'>
            <code>Error: " . $e->getMessage() . "</code>
        </div>
        <br><br>
        <button onclick='window.location.reload()' style='padding:10px 20px; cursor:pointer;'>Coba Lagi</button>
    </div>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUNSET SPORT - DASHBOARD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 0; display: flex; }
        
        /* SIDEBAR */
        .sidebar { width: 280px; background: #1a237e; height: 100vh; color: white; padding: 25px; position: fixed; overflow-y: auto; }
        .sidebar h1 { font-size: 22px; color: #ff9800; margin-bottom: 30px; display: flex; align-items: center; gap: 12px; }
        .nav-link { display: flex; align-items: center; color: rgba(255,255,255,0.8); text-decoration: none; padding: 12px; margin: 5px 0; border-radius: 8px; transition: 0.3s; font-size: 14px; }
        .nav-link:hover, .nav-link.active { background: #ff9800; color: #1a237e; font-weight: bold; }
        .nav-link i { width: 25px; font-size: 18px; margin-right: 10px; }
        .section-title { font-size: 11px; color: #ff9800; margin: 25px 0 10px 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 1.5px; opacity: 0.7; }

        /* MAIN CONTENT */
        .main { margin-left: 330px; padding: 40px; width: calc(100% - 330px); }
        .banner { background: linear-gradient(135deg, #1a237e, #283593); padding: 40px; border-radius: 20px; color: white; margin-bottom: 40px; box-shadow: 0 10px 20px rgba(26,35,126,0.2); position: relative; overflow: hidden; }
        .banner h1 { margin: 0; font-size: 28px; }
        .banner p { margin-top: 10px; opacity: 0.8; }
        .banner::after { content: '\f1e3'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; right: -20px; bottom: -20px; font-size: 150px; opacity: 0.1; transform: rotate(-20deg); }
        
        /* STATS CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left: 5px solid #1a237e; transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card h3 { color: #666; font-size: 12px; margin: 0; text-transform: uppercase; letter-spacing: 1px; }
        .card .val { font-size: 28px; font-weight: 800; color: #1a237e; margin: 15px 0; }
        .card .desc { font-size: 12px; color: #999; margin: 0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h1><i class="fas fa-sun"></i> SUNSET SPORT</h1>
    
    <a href="index.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
    
    <div class="section-title">DATA MASTER</div>
    <a href="master/lapangan.php" class="nav-link"><i class="fas fa-soccer-ball"></i> Lapangan</a>
    <a href="master/member.php" class="nav-link"><i class="fas fa-address-card"></i> Member</a>
    <a href="master/paket.php" class="nav-link"><i class="fas fa-box-open"></i> Paket Sewa</a>
    <a href="master/pegawai.php" class="nav-link"><i class="fas fa-user-tie"></i> Pegawai</a>
    <a href="master/peralatan.php" class="nav-link"><i class="fas fa-tools"></i> Peralatan</a>
    <a href="master/jadwal.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Jadwal</a>
    <a href="master/pelanggan.php" class="nav-link"><i class="fas fa-users"></i> Pelanggan</a>
    <a href="master/tarif.php" class="nav-link"><i class="fas fa-tags"></i> Tarif</a>
    
    <div class="section-title">TRANSAKSI</div>
    <a href="transaksi/gaji_pegawai.php" class="nav-link"><i class="fas fa-money-check-alt"></i> Gaji Pegawai</a>
    <a href="transaksi/booking.php" class="nav-link"><i class="fas fa-file-signature"></i> Booking Lapangan</a>
    <a href="transaksi/transaksi_member.php" class="nav-link"><i class="fas fa-id-badge"></i> Transaksi Member</a>
    <a href="transaksi/transaksi_pembayaran.php" class="nav-link"><i class="fas fa-credit-card"></i> Pembayaran</a>
    <a href="transaksi/transaksi_sewa_peralatan.php" class="nav-link"><i class="fas fa-volleyball-ball"></i> Sewa Peralatan</a>
    
    <div class="section-title">LAPORAN</div>
    <a href="laporan/laporan_booking_pembayaran.php" class="nav-link"><i class="fas fa-print"></i> Lap. Booking</a>
    <a href="laporan/laporan_sewa_member.php" class="nav-link"><i class="fas fa-chart-line"></i> Lap. Member</a>
</div>

<div class="main">
    <div class="banner">
        <h1>Selamat Datang, Administrator!</h1>
        <p>Panel Kendali Operasional Sunset Sport Futsal & Minisoccer.</p>
    </div>

    <div class="stats-grid">
        <div class="card">
            <h3>Total Lapangan</h3>
            <div class="val"><?php echo $q_lapangan; ?></div>
            <p class="desc">Unit Lapangan Aktif</p>
        </div>
        
        <div class="card" style="border-left-color: #ff9800;">
            <h3>Total Member</h3>
            <div class="val"><?php