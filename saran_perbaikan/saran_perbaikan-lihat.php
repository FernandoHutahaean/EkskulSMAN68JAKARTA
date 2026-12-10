<!doctype html>
<html lang="en">

<head>
  <title>Saran Perbaikan Lihat</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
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

    .logo-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 20px 18px;
    }
    .img.logo {
      display: block;
      width: 68px; height: 68px;
      border-radius: 50%;
      background-size: cover;
      background-position: center;
      border: 3px solid var(--teal);
      box-shadow: 0 0 0 4px rgba(13,148,136,0.18);
    }

    #sidebar ul li a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 22px;
      color: #94A3B8;
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 500;
      border-left: 3px solid transparent;
      transition: all 0.2s;
    }
    #sidebar ul li a i { width: 16px; text-align: center; }
    #sidebar ul li a:hover {
      color: #fff;
      background: rgba(13,148,136,0.1);
      border-left-color: var(--teal);
    }
    #sidebar ul li.active > a {
      color: #fff;
      background: linear-gradient(90deg, rgba(249,115,22,0.15), rgba(13,148,136,0.1));
      border-left: 3px solid var(--orange);
    }

    .sidebar-footer {
      padding: 18px 22px;
      font-size: 11px;
      color: #334155;
    }

    .wrapper { display: flex; align-items: stretch; }
    #content { width: 100%; }

    .top-navbar {
      background: #fff;
      padding: 13px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    #sidebarCollapse {
      background: var(--orange);
      border: none;
      border-radius: 8px;
      padding: 8px 13px;
      color: #fff;
      font-size: 14px;
      transition: background 0.2s;
    }
    #sidebarCollapse:hover { background: var(--orange-dark); }

    .nav-links a {
      color: #64748B;
      font-size: 13px;
      font-weight: 500;
      margin-left: 22px;
      text-decoration: none;
      transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--teal); }
    .nav-links a.active-link { color: var(--orange); font-weight: 600; }

    .page-body { padding: 26px 30px; }

    .page-header {
      border-radius: 14px;
      padding: 22px 26px;
      margin-bottom: 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--sidebar-bg);
      position: relative;
      overflow: hidden;
    }
    .page-header::before {
      content: '';
      position: absolute;
      width: 180px; height: 180px;
      border-radius: 50%;
      background: rgba(124,58,237,0.18);
      top: -60px; right: 180px;
    }
    .page-header::after {
      content: '';
      position: absolute;
      width: 130px; height: 130px;
      border-radius: 50%;
      background: rgba(13,148,136,0.2);
      bottom: -50px; right: 60px;
    }
    .page-header .header-text { position: relative; z-index: 1; }
    .page-header h4 { color: #fff; font-weight: 700; margin: 0; font-size: 19px; }
    .page-header h4 span { color: var(--orange); }
    .page-header p { color: #94A3B8; margin: 5px 0 0; font-size: 12.5px; }

    .btn-tambah {
      position: relative; z-index: 1;
      background: var(--orange);
      color: #fff;
      font-weight: 600;
      font-size: 13px;
      border: none;
      border-radius: 9px;
      padding: 10px 20px;
      text-decoration: none;
      transition: background 0.2s, transform 0.15s;
      white-space: nowrap;
    }
    .btn-tambah:hover {
      background: var(--orange-dark);
      color: #fff;
      text-decoration: none;
      transform: translateY(-1px);
    }

    .table-card {
      background: #fff;
      border-radius: 14px;
      padding: 22px 24px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }

    #example thead th {
      background: var(--teal-dark);
      color: #fff;
      font-size: 13px;
      font-weight: 600;
      border: none;
      padding: 13px 12px;
      text-align: center;
    }
    #example tbody tr { transition: background 0.15s; }
    #example tbody tr:hover { background: #F8FAFC; }
    #example tbody td {
      font-size: 13px;
      vertical-align: middle;
      padding: 12px;
      color: #334155;
      border-color: #F1F5F9;
      text-align: center;
    }

    .btn-ubah {
      background: var(--teal);
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 6px 13px;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s;
    }
    .btn-ubah:hover { background: var(--teal-dark); color: #fff; text-decoration: none; }

    .btn-hapus {
      background: #EF4444;
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 6px 13px;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s;
    }
    .btn-hapus:hover { background: #DC2626; color: #fff; text-decoration: none; }

    .btn-secondary, .btn-primary {
      border-radius: 6px;
      padding: 6px 13px;
      font-size: 12px;
      font-weight: 600;
    }

    .detail-btn {
      border: 1.5px solid var(--purple);
      color: var(--purple);
      background: transparent;
      padding: 5px 14px;
      border-radius: 7px;
      font-size: 11.5px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s;
      display: inline-block;
    }
    .detail-btn:hover { background: var(--purple); color: #fff; }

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

    .dataTables_wrapper .dataTables_filter input {
      border: 1.5px solid #E2E8F0;
      border-radius: 8px;
      padding: 6px 12px;
      font-size: 13px;
      outline: none;
      transition: border-color 0.2s;
    }
    .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--teal); }
    .dataTables_wrapper .dataTables_length select {
      border: 1.5px solid #E2E8F0;
      border-radius: 8px;
      padding: 5px 8px;
      font-size: 13px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
      background: var(--teal) !important;
      color: #fff !important;
      border-color: var(--teal) !important;
      border-radius: 6px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: var(--teal-light) !important;
      color: var(--teal-dark) !important;
      border-radius: 6px;
    }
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
        <li class="active"><a href="#saran_perbaikan" data-toggle="collapse" aria-expanded="false"><i class="fa fa-file-text"></i>Saran Perbaikan</a></li>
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
            <h4><i class="fa fa-file-text mr-2" style="color:var(--teal);"></i>Data <span>Saran Perbaikan</span></h4>
            <p>Kelola daftar saran perbaikan bengkel Ahass MC Motor</p>
          </div>
          <a href="saran_perbaikan-tambah.php" class="btn-tambah">+ TAMBAHKAN</a>
        </div>

        <div class="table-card">
          <table id="example" class="table table-bordered" style="width:100%;">
            <thead>
              <tr>
                <th>No Registrasi</th>
                <th>No Polisi</th>
                <th>Id Pegawai</th>
                <th>Total</th>
                <th>Aksi</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include '../koneksi.php';
              $query = mysqli_query($conn, "SELECT saran_perbaikan.No_Registrasi, kendaraan.No_Polisi, pegawai.Id_Pegawai, saran_perbaikan.Total
                FROM saran_perbaikan
                INNER JOIN kendaraan ON saran_perbaikan.No_Polisi = kendaraan.No_Polisi
                INNER JOIN pegawai ON saran_perbaikan.Id_Pegawai = pegawai.Id_Pegawai");
              while ($data = mysqli_fetch_array($query)) {
              ?>
                <tr>
                  <td><?php echo $data['No_Registrasi']; ?></td>
                  <td><?php echo $data['No_Polisi']; ?></td>
                  <td><?php echo $data['Id_Pegawai']; ?></td>
                  <td><?php echo $data['Total']; ?></td>
                  <td>
                    <a class="btn-ubah" href="saran_perbaikan-ubah.php?No_Registrasi=<?php echo $data['No_Registrasi']; ?>">Ubah</a>
                    <a class="btn-hapus ml-1" href="saran_perbaikan-hapus.php?No_Registrasi=<?php echo $data['No_Registrasi']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                  </td>
                  <td>
                    <a class="detail-btn" href="detail_saran_perbaikan-lihat.php?No_Registrasi=<?php echo $data['No_Registrasi']; ?>">Detail</a>
                    <a class="badge-part ml-1" href="saran_perbaikancetak.php?No_Registrasi=<?php echo $data['No_Registrasi']; ?>">Cetak</a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
  <script src="../js/main.js"></script>
  <script>
    $(document).ready(function() {
      $('#example').DataTable({
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data" }
      });
      $('#sidebarCollapse').on('click', function() {
        $('#sidebar').toggleClass('active');
      });
    });
  </script>
</body>

</html>
