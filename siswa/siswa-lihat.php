<!doctype html>
<html lang="en">

<head>
  <title>siswa-lihat</title>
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

    /* ── SIDEBAR ── */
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

    /* ── WRAPPER ── */
    .wrapper { display: flex; align-items: stretch; }
    #content { width: 100%; }

    /* ── TOP NAVBAR ── */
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
    .nav-links a.active-link {
      color: var(--orange);
      font-weight: 600;
    }

    /* ── PAGE BODY ── */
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
    .page-header h4 {
      color: #fff;
      font-weight: 700;
      margin: 0;
      font-size: 19px;
    }
    .page-header h4 span { color: var(--orange); }
    .page-header p {
      color: #94A3B8;
      margin: 5px 0 0;
      font-size: 12.5px;
    }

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

    .badge-part {
      background: var(--orange-light);
      color: var(--orange-dark);
      border: 1px solid #FDBA74;
      border-radius: 20px;
      padding: 3px 13px;
      font-size: 11.5px;
      font-weight: 600;
    }
    .badge-jasa {
      background: var(--teal-light);
      color: var(--teal-dark);
      border: 1px solid #5EEAD4;
      border-radius: 20px;
      padding: 3px 13px;
      font-size: 11.5px;
      font-weight: 600;
    }
    .btn-hapus:hover { background: #DC2626; color: #fff; text-decoration: none; }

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
        <li><a href="../guru/guru-lihat.php"><i class="fa fa-wrench"></i>Guru</a></li>
        <li><a href="../ekskul/ekskul-lihat.php"><i class="fa fa-users"></i>Ekskul</a></li>
        <li class="active"><a href="#" data-toggle="collapse" aria-expanded="false"><i class="fa fa-motorcycle"></i>Siswa</a></li>
        <li><a href="../pengumuman/pengumuman-lihat.php"><i class="fa fa-file-text"></i>Pengumuman</a></li>
        <li><a href="../kehadiran/kehadiran-lihat.php"><i class="fa fa-file-text"></i>Kehadiran</a></li>
        <li><a href="../index.php" onclick="return confirm('Yakin keluar?')"><i class="fa fa-sign-out"></i>Logout</a></li>
      </ul>
      <div class="sidebar-footer">Mbd &copy;<script>document.write(new Date().getFullYear());</script></div>
    </nav>

    <div id="content">
      <div class="top-navbar">
        <button type="button" id="sidebarCollapse"><i class="fa fa-bars"></i></button>
        <div class="nav-links d-none d-lg-flex">
          <a href="../home.php">Home</a>
          <a href="../guru/guru-lihat.php">Guru</a>
          <a href="../ekskul/ekskul-lihat.php">Ekskul</a>
          <a href="../siswa/siswa-lihat.php" class="active-link">Siswa</a>
          <a href="../pengumuman/pengumuman-lihat.php">Pengumuman</a>
          <a href="../kehadiran/kehadiran-lihat.php">Kehadiran</a>
        </div>
      </div>

      <div class="page-body">
        <div class="page-header">
          <div class="header-text">
            <h4><i class="fa fa-users mr-2" style="color:var(--teal);"></i>Data <span>Siswa</span></h4>
            <p>Kelola data siswa SMAN 68</p>
          </div>
          <a href="siswa-tambah.php" class="btn-tambah">+ TAMBAHKAN</a>
        </div>

        <div class="table-card">
          <table id="example" class="table table-bordered" style="width:100%;">
            <thead>
              <tr>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Tanggal Lahir</th>
                <th>Nomor HP</th>
                <th>Alamat</th>
                <th>Password</th>
                <th>Nama Ekskul 1</th>
                <th>Nama Ekskul 2</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include '../koneksi.php';
              $query = mysqli_query($conn, "SELECT s.NIS, s.Namasiswa, s.TanggalLahir, s.NomorHP, s.Alamat, s.Password, s.idEkskul1, s.idEkskul2, e1.NamaEkskul AS Ekskul1, e2.NamaEkskul AS Ekskul2 FROM siswa s LEFT JOIN ekskul e1 ON s.idEkskul1 = e1.idEkskul LEFT JOIN ekskul e2 ON s.idEkskul2 = e2.idEkskul");
              while ($data = mysqli_fetch_array($query)) {
              ?>
              <tr>
                <td style="text-align:center;"><?php echo $data['NIS']; ?></td>
                <td style="text-align:start;"><?php echo $data['Namasiswa']; ?></td>
                <td style="text-align:center;"><?php echo $data['TanggalLahir']; ?></td>
                <td style="text-align:start;"><?php echo $data['NomorHP']; ?></td>
                <td style="text-align:start;"><?php echo $data['Alamat']; ?></td>
                <td style="text-align:start;"><?php echo $data['Password']; ?></td>
                <td style="text-align:start;"><?php echo $data['Ekskul1']; ?></td>
                <td style="text-align:start;"><?php echo $data['Ekskul2']; ?></td>
                <td style="text-align:center;">
                  <a class="btn-ubah" href="siswa-ubah.php?NIS=<?php echo $data['NIS']; ?>">Ubah</a>
                  <a class="btn-hapus ml-1" href="siswa-hapus.php?NIS=<?php echo $data['NIS']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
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
