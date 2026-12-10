<?php
include '../koneksi.php';

if (isset($_GET['No_Registrasi'])) {
    $no_registrasi = $_GET['No_Registrasi'];
    $query = mysqli_query($conn, "SELECT * FROM saran_perbaikan sp, kendaraan k, pegawai p WHERE sp.No_Registrasi = '$no_registrasi' AND sp.No_Polisi = k.No_Polisi AND sp.Id_Pegawai = p.Id_Pegawai");
    $data = mysqli_fetch_array($query);

} else {
    die("No Registrasi tidak disediakan.");
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Detail Saran Perbaikan</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    :root {
      --orange:      #F97316;
      --orange-dark: #EA6A0A;
      --orange-light:#FFF7ED;
      --teal:        #0D9488;
      --teal-dark:   #0F766E;
      --teal-light:  #F0FDFA;
      --purple:      #7C3AED;
      --purple-soft: #EDE9FE;
      --sidebar-bg:  #0F172A;
    }
    * { font-family: 'Poppins', sans-serif; }
    body { background: #F1F5F9; }
    #sidebar {
      min-width: 235px;
      max-width: 235px;
      background: var(--sidebar-bg);
      min-height: 100vh;
      transition: all 0.3s;
      position: relative;
    }
    #sidebar::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--orange), var(--teal), var(--purple));
    }
    #sidebar.active { margin-left: -235px; }
    .logo-wrap { display: flex; align-items: center; justify-content: center; padding: 30px 20px 18px; }
    .img.logo { display: block; width: 68px; height: 68px; border-radius: 50%; background-size: cover; background-position: center; border: 3px solid var(--teal); box-shadow: 0 0 0 4px rgba(13,148,136,0.18); }
    #sidebar ul li a { display: flex; align-items: center; gap: 10px; padding: 11px 22px; color: #94A3B8; text-decoration: none; font-size: 13.5px; font-weight: 500; border-left: 3px solid transparent; transition: all 0.2s; }
    #sidebar ul li a:hover { color: #fff; background: rgba(13,148,136,0.1); border-left-color: var(--teal); }
    #sidebar ul li.active > a { color: #fff; background: linear-gradient(90deg, rgba(249,115,22,0.15), rgba(13,148,136,0.1)); border-left: 3px solid var(--orange); }
    #sidebar ul li a i { width: 16px; text-align: center; }
    .sidebar-footer { padding: 18px 22px; font-size: 11px; color: #334155; }
    .wrapper { display: flex; align-items: stretch; }
    #content { width: 100%; }
    .top-navbar { background: #fff; padding: 13px 28px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #E2E8F0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    #sidebarCollapse { background: var(--orange); border: none; border-radius: 8px; padding: 8px 13px; color: #fff; font-size: 14px; transition: background 0.2s; }
    #sidebarCollapse:hover { background: var(--orange-dark); }
    .nav-links a { color: #64748B; font-size: 13px; font-weight: 500; margin-left: 22px; text-decoration: none; transition: color 0.2s; }
    .nav-links a:hover { color: var(--teal); }
    .nav-links a.active-link { color: var(--orange); font-weight: 600; }
    .page-body { padding: 26px 30px; }
    .page-header { border-radius: 14px; padding: 22px 26px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; background: var(--sidebar-bg); position: relative; overflow: hidden; }
    .page-header::before { content: ''; position: absolute; width: 180px; height: 180px; border-radius: 50%; background: rgba(124,58,237,0.18); top: -60px; right: 180px; }
    .page-header::after { content: ''; position: absolute; width: 130px; height: 130px; border-radius: 50%; background: rgba(13,148,136,0.2); bottom: -50px; right: 60px; }
    .page-header .header-text { position: relative; z-index: 1; }
    .page-header h4 { color: #fff; font-weight: 700; margin: 0; font-size: 19px; }
    .page-header h4 span { color: var(--orange); }
    .page-header p { color: #94A3B8; margin: 5px 0 0; font-size: 12.5px; }
    .btn-tambah { position: relative; z-index: 1; background: var(--orange); color: #fff; font-weight: 600; font-size: 13px; border: none; border-radius: 9px; padding: 10px 20px; text-decoration: none; transition: background 0.2s, transform 0.15s; white-space: nowrap; }
    .btn-tambah:hover { background: var(--orange-dark); color: #fff; text-decoration: none; transform: translateY(-1px); }
    .table-card { background: #fff; border-radius: 14px; padding: 22px 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
    .form-element { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .form-element label { width: 140px; margin-bottom: 0; font-weight: 600; color: #334155; }
    .form-element input, .form-element select { flex: 1; min-width: 220px; width: calc(100% - 160px); border-radius: 8px; border: 1px solid #E2E8F0; box-shadow: none; padding: 10px 12px; }
    .form-element input:focus, .form-element select:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(13,148,136,0.08); outline: none; background: #fff; }
    .form-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 20px; padding-top: 20px; border-top: 1px solid #F1F5F9; }
    .btn-ubah { background: var(--teal); color: #fff; border: none; border-radius: 9px; padding: 10px 20px; font-weight: 600; transition: background 0.2s; }
    .btn-ubah:hover { background: var(--teal-dark); }
    .btn-hapus { background: #EF4444; color: #fff; border: none; border-radius: 9px; padding: 10px 20px; font-weight: 600; transition: background 0.2s; }
    .btn-hapus:hover { background: #DC2626; }
    .btn-secondary { background: #64748B; color: #fff; border: none; border-radius: 6px; padding: 8px 14px; font-weight: 600; }
    .btn-secondary:hover { background: #475569; }
    .btn-primary-alt { background: #2563EB; color: #fff; border: none; border-radius: 6px; padding: 8px 14px; font-weight: 600; }
    .btn-primary-alt:hover { background: #1D4ED8; }
    .btn-purple {
      background: var(--purple);
      color: #fff;
      border: none;
      border-radius: 20px;
      padding: 3px 13px;
      font-size: 11.5px;
      font-weight: 600;
      display: inline-block;
      text-decoration: none;
      transition: background 0.2s;
    }
    .btn-purple:hover { background: #5B21B6; }
    .badge-part {
      background: var(--orange-light);
      color: var(--orange-dark);
      border: 1px solid #FDBA74;
      border-radius: 20px;
      padding: 3px 13px;
      font-size: 11.5px;
      font-weight: 600;
      display: inline-block;
      text-decoration: none;
    }
    table { width: 100%; border-collapse: collapse; }
    table th, table td { padding: 14px 12px; border: 1px solid #E2E8F0; }
    table thead th { background: var(--teal-dark); color: #fff; font-weight: 600; text-align: center; }
    table tbody tr:hover { background: #F8FAFC; }
  </style>
</head>

<body>
  <div class="wrapper">
    <nav id="sidebar">
      <div class="logo-wrap">
        <a href="#" class="img logo" style="background-image: url(../images/logonamdel.jpg);"></a>
      </div>
      <ul class="list-unstyled mb-0">
        <li><a href="../home.php"><i class="fa fa-home"></i>Home</a></li>
        <li><a href="../kendaraan/kendaraan-lihat.php"><i class="fa fa-motorcycle"></i>Kendaraan</a></li>
        <li><a href="../partjasa/partjasa-lihat.php"><i class="fa fa-wrench"></i>Part/Jasa</a></li>
        <li><a href="../pegawai/pegawai-lihat.php"><i class="fa fa-users"></i>Pegawai</a></li>
        <li class="active"><a href="saran_perbaikan-lihat.php"><i class="fa fa-file-text"></i>Saran Perbaikan</a></li>
        <li><a href="../index.php" onclick="return confirm('Yakin keluar?')"><i class="fa fa-sign-out"></i>Logout</a></li>
      </ul>
      <div class="sidebar-footer">Mbd &copy;<script>document.write(new Date().getFullYear());</script></div>
    </nav>

    <div id="content">
      <div class="top-navbar">
        <button type="button" id="sidebarCollapse"><i class="fa fa-bars"></i></button>
        <div class="nav-links d-none d-lg-flex">
          <a href="../home.php">Home</a>
          <a href="../kendaraan/kendaraan-lihat.php">Kendaraan</a>
          <a href="../partjasa/partjasa-lihat.php">Part/Jasa</a>
          <a href="../pegawai/pegawai-lihat.php">Pegawai</a>
          <a href="saran_perbaikan-lihat.php" class="active-link">Saran Perbaikan</a>
        </div>
      </div>

      <div class="page-body">
        <div class="page-header">
          <div class="header-text">
            <h4><i class="fa fa-file-text mr-2" style="color:var(--teal);"></i>Detail <span>Saran Perbaikan</span></h4>
            <p>Rincian saran perbaikan untuk nomor registrasi ini</p>
          </div>
          <a href="saran_perbaikan-lihat.php" class="btn-tambah">Kembali</a>
        </div>

        <div class="table-card mb-4">
          <div class="form-element mb-3">
            <label>No Registrasi</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['No_Registrasi']); ?>" readonly>
          </div>
          <div class="form-element mb-3">
            <label>No Polisi</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['No_Polisi']); ?>" readonly>
          </div>
          <div class="form-element mb-3">
            <label>Id Pegawai</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['Id_Pegawai']); ?>" readonly>
          </div>
          <div class="form-element mb-0">
            <label>Total</label>
            <input type="text" class="form-control" value="Rp <?php echo number_format($data['Total'], 0, ',', '.'); ?>" readonly>
          </div>
        </div>

        <div class="table-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h5 class="mb-0">Tabel Detail Saran Perbaikan</h5>
            </div>
            <div>
              <a class="btn-purple" href="detail_saran_perbaikan-tambah.php?No_Registrasi=<?php echo htmlspecialchars($data['No_Registrasi']); ?>">Tambah</a>
              <a class="badge-part ml-2" href="detail_saran_perbaikan-cetak.php?No_Registrasi=<?php echo htmlspecialchars($data['No_Registrasi']); ?>">Cetak</a>
            </div>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Part</th>
                  <th>Harga Part</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                include '../koneksi.php';
                $query_barang = mysqli_query($conn, "SELECT dsp.No_Registrasi, pj.Nama_PartJasa, pj.Harga_PartJasa, dsp.Id_PartJasa
                        FROM detail_saran_perbaikan dsp
                        JOIN partjasa pj ON dsp.Id_PartJasa = pj.Id_PartJasa
                        WHERE dsp.No_Registrasi = '$no_registrasi'");

                $jumlah_rp = 0;
                $no = 1;
                while ($data_barang = mysqli_fetch_array($query_barang)) {
                  $jumlah_rp += $data_barang['Harga_PartJasa'];
                ?>
                  <tr>
                    <td style="text-align:center;"><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($data_barang['Nama_PartJasa']); ?></td>
                    <td>Rp <?php echo number_format($data_barang['Harga_PartJasa'], 0, ',', '.'); ?></td>
                    <td style="text-align:center;">
                      <a class="btn btn-ubah btn-sm" href="detail_saran_perbaikan-ubah.php?No_Registrasi=<?php echo htmlspecialchars($data_barang['No_Registrasi']); ?>&Id_PartJasa=<?php echo htmlspecialchars($data_barang['Id_PartJasa']); ?>">Ubah</a>
                      <a class="btn btn-hapus btn-sm ml-1" href="detail_saran_perbaikan-hapus.php?No_Registrasi=<?php echo htmlspecialchars($data_barang['No_Registrasi']); ?>&Id_PartJasa=<?php echo htmlspecialchars($data_barang['Id_PartJasa']); ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                  </tr>
                <?php } ?>
                <tr>
                  <td colspan="2" style="text-align:center;font-weight:700;">TOTAL</td>
                  <td colspan="2">Rp <?php echo number_format($jumlah_rp, 0, ',', '.'); ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#sidebarCollapse').on('click', function() {
        $('#sidebar').toggleClass('active');
      });
    });
  </script>
</body>

</html>
