<?php
// Koneksi database
include 'koneksi.php';

// Query jumlah statistik
$jml_Guru = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM guru"))[0];
$jml_Siswa  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM siswa"))[0];
$jml_Ekskul   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM ekskul"))[0];
$jml_Pengumuman     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengumuman"))[0];

// Query transaksi terbaru (5 data terakhir) join kendaraan & pegawai
$query_transaksi = mysqli_query($conn, "
    SELECT *
    FROM ekskul e
    LEFT JOIN guru g ON e.NIP = g.NIP

    ORDER BY e.idEkskul DESC
    LIMIT 5
");
?>
<!doctype html>
<html lang="en">
<head>
  <title>Home - SIGHTXCOOL</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">

  <style>
    :root {
      --orange:      #F97316;
      --orange-dark: #EA6A0A;
      --teal:        #0D9488;
      --teal-dark:   #0F766E;
      --purple:      #7C3AED;
      --purple-dark: #6D28D9;
      --pink:        #EC4899;
      --pink-dark:   #BE185D;
      --sidebar-bg:  #0F172A;
      --bg-light:    #F1F5F9;
    }
    * { font-family: 'Poppins', sans-serif; }
    body { background: var(--bg-light); margin: 0; }

    /* ===== SIDEBAR ===== */
    #sidebar {
      min-width: 235px; max-width: 235px;
      background: var(--sidebar-bg);
      min-height: 100vh;
      transition: all 0.3s;
      position: relative;
    }
    #sidebar::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 3px;
      background: linear-gradient(90deg, var(--orange), var(--teal), var(--purple));
    }
    #sidebar.active { margin-left: -235px; }
    #sidebar .img.logo {
      display: block; width: 68px; height: 68px; border-radius: 50%;
      background-size: cover; background-position: center;
      border: 3px solid var(--teal);
      box-shadow: 0 0 0 4px rgba(13,148,136,0.18);
      margin: 0 auto 30px;
    }
    #sidebar ul li a {
      display: flex; align-items: center; gap: 10px;
      padding: 11px 22px; color: #94A3B8; text-decoration: none;
      font-size: 13.5px; font-weight: 500;
      border-left: 3px solid transparent; transition: all 0.2s;
    }
    #sidebar ul li a i { width: 16px; text-align: center; }
    #sidebar ul li a:hover {
      color: #fff; background: rgba(13,148,136,0.1); border-left-color: var(--teal);
    }
    #sidebar ul li.active > a {
      color: #fff;
      background: linear-gradient(90deg, rgba(249,115,22,0.15), rgba(13,148,136,0.1));
      border-left: 3px solid var(--orange);
    }
    .sidebar-footer { padding: 18px 22px; font-size: 11px; color: #334155; }

    /* ===== LAYOUT ===== */
    .wrapper { display: flex; align-items: stretch; }
    #content { width: 100%; padding: 30px; }

    /* ===== TOPBAR ===== */
    .top-navbar {
      background: #fff; padding: 13px 28px;
      display: flex; align-items: center; justify-content: space-between;
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      margin-bottom: 30px;
    }
    #sidebarCollapse {
      background: var(--orange); border: none; border-radius: 8px;
      padding: 8px 13px; color: #fff; font-size: 14px; cursor: pointer;
      transition: background 0.2s;
    }
    #sidebarCollapse:hover { background: var(--orange-dark); }
    .nav-links-top a {
      color: #64748B; font-size: 13px; font-weight: 500;
      margin-left: 22px; text-decoration: none; transition: color 0.2s;
    }
    .nav-links-top a:hover { color: var(--teal); }
    .nav-links-top a.active-link { color: var(--orange); font-weight: 600; }

    /* ===== WELCOME BANNER ===== */
    .welcome-banner {
      border-radius: 14px; padding: 22px 26px; margin-bottom: 22px;
      display: flex; align-items: center; justify-content: space-between;
      background: var(--sidebar-bg); position: relative; overflow: hidden; color: #fff;
    }
    .welcome-banner::before {
      content: ''; position: absolute; width: 180px; height: 180px; border-radius: 50%;
      background: rgba(124,58,237,0.18); top: -60px; right: 180px;
    }
    .welcome-banner::after {
      content: ''; position: absolute; width: 130px; height: 130px; border-radius: 50%;
      background: rgba(13,148,136,0.2); bottom: -50px; right: 60px;
    }
    .welcome-banner h4 { color: #fff; font-weight: 700; font-size: 19px; margin-bottom: 5px; }
    .welcome-banner h4 span { color: var(--orange); }
    .welcome-banner p { font-size: 14px; margin-bottom: 0; color: #cbd5e1; }
    .welcome-banner .badge-display {
      position: relative; z-index: 1;
      background: var(--orange); color: #fff;
      padding: 10px 25px; border-radius: 50px; font-weight: 600; font-size: 13px;
    }

    /* ===== SECTION TITLE ===== */
    .section-title {
      font-size: 20px; font-weight: 800;
      border-left: 5px solid var(--orange);
      padding-left: 15px; margin-bottom: 1.5rem;
    }

    /* ===== STAT CARDS ===== */
    .card {
      border: none !important; border-radius: 14px !important;
      position: relative; overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06) !important;
    }
    .card.teal::before   { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--teal); }
    .card.purple::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--purple); }
    .card.orange::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--orange); }
    .card.pink::before   { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--pink); }

    .card-title { font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .card.teal .card-title   { color: var(--teal-dark) !important; }
    .card.purple .card-title { color: var(--purple) !important; }
    .card.orange .card-title { color: var(--orange-dark) !important; }
    .card.pink .card-title   { color: var(--pink-dark) !important; }

    .card-text { font-size: 35px; font-weight: 800; }
    .card.teal .card-text   { color: var(--teal-dark) !important; }
    .card.purple .card-text { color: var(--purple) !important; }
    .card.orange .card-text { color: var(--orange) !important; }
    .card.pink .card-text   { color: var(--pink-dark) !important; }

    .icon-box {
      width: 45px; height: 45px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
    }
    .card.teal .icon-box   { background: #f0fdfa; color: var(--teal-dark); }
    .card.purple .icon-box { background: #ede9fe; color: var(--purple); }
    .card.orange .icon-box { background: #fff7ed; color: var(--orange); }
    .card.pink .icon-box   { background: #fdf2f8; color: var(--pink-dark); }

    /* ===== TRANSAKSI TERBARU ===== */
    .transaksi-section {
      background: #fff; border-radius: 14px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      overflow: hidden; margin-top: 24px;
    }
    .transaksi-header {
      display: flex; align-items: center; justify-content: space-between;
      padding: 16px 22px;
      background: linear-gradient(135deg, #0F172A 0%, #1e1b4b 100%);
    }
    .transaksi-title {
      font-size: 15px; font-weight: 700; color: #fff;
      display: flex; align-items: center; gap: 10px;
    }
    .transaksi-title::before {
      content: ''; display: inline-block;
      width: 4px; height: 18px;
      background: var(--purple); border-radius: 4px;
    }
    .lihat-semua-btn {
      background: var(--purple); color: #fff; border: none;
      padding: 7px 18px; border-radius: 8px;
      font-size: 12px; font-weight: 600; cursor: pointer;
      text-decoration: none; transition: background 0.2s;
    }
    .lihat-semua-btn:hover { background: var(--purple-dark); color: #fff; }

    .transaksi-table { width: 100%; border-collapse: collapse; }
    .transaksi-table thead tr { background: #F8FAFC; }
    .transaksi-table thead th {
      padding: 12px 18px; font-size: 11px; font-weight: 700;
      text-transform: uppercase; color: #64748B; text-align: left;
      letter-spacing: 0.4px; border-bottom: 1px solid #E2E8F0;
    }
    .transaksi-table tbody tr { transition: background 0.15s; }
    .transaksi-table tbody tr:hover { background: #FAFBFF; }
    .transaksi-table tbody td {
      padding: 13px 18px; font-size: 13px; color: #374151;
      border-bottom: 1px solid #F1F5F9;
    }
    .transaksi-table tbody tr:last-child td { border-bottom: none; }

    .nota-badge {
      padding: 4px 10px; border-radius: 6px;
      font-size: 11.5px; font-weight: 700; display: inline-block;
    }
    .nota-pu { background: #EDE9FE; color: #5B21B6; }
    .nota-or { background: #FFF7ED; color: #C2410C; }
    .nota-tl { background: #F0FDFA; color: #0F766E; }
    .nota-pk { background: #FDF2F8; color: #BE185D; }

    .detail-btn {
      border: 1.5px solid var(--purple); color: var(--purple);
      background: transparent; padding: 5px 14px; border-radius: 7px;
      font-size: 11.5px; font-weight: 600; text-decoration: none;
      transition: all 0.2s; display: inline-block;
    }
    .detail-btn:hover { background: var(--purple); color: #fff; }

    .total-text { font-weight: 700; color: var(--teal-dark); }

    .transaksi-footer {
      padding: 12px 18px; font-size: 12px; color: #94A3B8;
      border-top: 1px solid #F1F5F9; background: #FAFBFF;
      display: flex; align-items: center; gap: 6px;
    }
    .dot-pu {
      width: 7px; height: 7px; border-radius: 50%;
      background: var(--purple); display: inline-block;
    }
    .empty-state {
      text-align: center; padding: 40px; color: #94A3B8; font-size: 14px;
    }
    .empty-state i { font-size: 32px; display: block; margin-bottom: 10px; color: #CBD5E1; }
  </style>
</head>

<body>
<div class="wrapper">

  <!-- SIDEBAR -->
  <nav id="sidebar">
    <div class="pt-5">
      <div class="img logo" style="background-image: url(images/logonamdel.jpg);"></div>
      <ul class="list-unstyled mb-0">
        <li class="active">
          <a href="#"><i class="fa fa-home"></i> Home</a>
        </li>
        <li><a href="guru/guru-lihat.php"><i class="fa fa-wrench"></i>Guru</a></li>
        <li><a href="ekskul/ekskul-lihat.php"><i class="fa fa-users"></i>Ekskul</a></li>
        <li><a href="siswa/siswa-lihat.php"><i class="fa fa-motorcycle"></i>Siswa</a></li>
        <li><a href="pengumuman/pengumuman-lihat.php"><i class="fa fa-file-text"></i>Pengumuman</a></li>
        <li><a href="kehadiran/kehadiran-lihat.php"><i class="fa fa-file-text"></i>Kehadiran</a></li>
        <li><a href="index.php" onclick="return confirm('Yakin keluar?')"><i class="fa fa-sign-out"></i>Logout</a></li>
      </ul>
      <div class="sidebar-footer">MBD@2026</div>
    </div>
  </nav>

  <!-- CONTENT -->
  <div id="content">

    <!-- TOPBAR -->
    <nav class="top-navbar">
      <button type="button" id="sidebarCollapse">
        <i class="fa fa-bars"></i>
      </button>
      <div class="nav-links-top">
        <a href="#" class="active-link">Home</a>
          <a href="guru/guru-lihat.php">Guru</a>
          <a href="ekskul/ekskul-lihat.php">Ekskul</a>
          <a href="siswa/siswa-lihat.php">Siswa</a>
          <a href="pengumuman/pengumuman-lihat.php">Pengumuman</a>
          <a href="kehadiran/kehadiran-lihat.php">Kehadiran</a>
        </div>
    </nav>

    <div class="mt-4">
      <h5 class="text-muted mb-1">Dashboard</h5>
      <h2 class="section-title mb-4">Home</h2>

      <!-- WELCOME BANNER -->
      <div class="welcome-banner mb-4">
        <div class="banner-text">
          <h4><span>Selamat Datang!</span></h4>
          <p class="mb-0">SIGHTXCOOL</p>
        </div>
        <div class="badge-display">SMAN 68</div>
      </div>

      <!-- STAT CARDS -->
      <div class="row g-3">
        <div class="col-md-3">
          <div class="card teal p-3">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="card-title">Jumlah Guru</h6>
                <p class="card-text mb-0"><?= $jml_Guru ?></p>
              </div>
              <div class="icon-box"><i class="fa fa-motorcycle"></i></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card purple p-3">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="card-title">Jumlah Siswa</h6>
                <p class="card-text mb-0"><?= $jml_Siswa ?></p>
              </div>
              <div class="icon-box"><i class="fa fa-wrench"></i></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card orange p-3">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="card-title">Jumlah Ekskul</h6>
                <p class="card-text mb-0"><?= $jml_Ekskul ?></p>
              </div>
              <div class="icon-box"><i class="fa fa-user"></i></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card pink p-3">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="card-title">Jumlah Pengumuman</h6>
                <p class="card-text mb-0"><?= $jml_Pengumuman ?></p>
              </div>
              <div class="icon-box"><i class="fa fa-file-alt"></i></div>
            </div>
          </div>
        </div>
      </div>

      <!-- TRANSAKSI TERBARU
      <div class="transaksi-section">
        <div class="transaksi-header">
          <div class="transaksi-title">Transaksi Terbaru</div>
          <a href="saran_perbaikan/saran_perbaikan-lihat.php" class="lihat-semua-btn">Lihat Semua</a>
        </div>

        <?php if (mysqli_num_rows($query_transaksi) > 0): ?>
        <table class="transaksi-table">
          <thead>
            <tr>
              <th>No. Registrasi</th>
              <th>Kendaraan</th>
              <th>No. Polisi</th>
              <th>Pegawai</th>
              <th>Total</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $warna = ['nota-pu','nota-or','nota-tl','nota-pk'];
            $i = 0;
            while ($row = mysqli_fetch_assoc($query_transaksi)):
              $badge = $warna[$i % 4];
              $i++;
            ?>
            <tr>
              <td><span class="nota-badge <?= $badge ?>"><?= htmlspecialchars($row['No_Registrasi']) ?></span></td>
              <td><?= htmlspecialchars($row['Kendaraan']) ?></td>
              <td><?= htmlspecialchars($row['No_Polisi']) ?></td>
              <td><?= htmlspecialchars($row['Nama_Pegawai']) ?></td>
              <td class="total-text">Rp <?= number_format($row['Total'], 0, ',', '.') ?></td>
              <td>
                <a href="saran_perbaikan/saran_perbaikan-detail.php?id=<?= urlencode($row['No_Registrasi']) ?>" class="detail-btn">
                  <i class="fa fa-eye"></i> Detail
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <div class="transaksi-footer">
          <span class="dot-pu"></span>
          Menampilkan <?= mysqli_num_rows($query_transaksi) ?> saran perbaikan terbaru
        </div>

        <?php else: ?>
        <div class="empty-state">
          <i class="fa fa-folder-open"></i>
          Belum ada data saran perbaikan.
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div> -->

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
  $('#sidebarCollapse').on('click', function () {
    $('#sidebar').toggleClass('active');
  });
</script>
</body>
</html>