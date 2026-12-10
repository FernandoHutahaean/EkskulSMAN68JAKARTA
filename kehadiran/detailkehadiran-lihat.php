<?php
include '../koneksi.php';

function ambilData($array, $keys, $default = '-')
{
    foreach ($keys as $key) {
        if (isset($array[$key]) && $array[$key] !== '') {
            return $array[$key];
        }
    }
    return $default;
}

if (isset($_GET['IdKehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_GET['IdKehadiran']);
} elseif (isset($_GET['Id_kehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_GET['Id_kehadiran']);
} else {
    die("ID Kehadiran tidak disediakan.");
}

$query = mysqli_query($conn, "
    SELECT 
        k.*,
        e.*
    FROM kehadiran k
    LEFT JOIN ekskul e ON k.idEkskul = e.idEkskul
    WHERE k.IdKehadiran = '$IdKehadiran'
");

if (!$query) {
    die("Query kehadiran error: " . mysqli_error($conn));
}

$data = mysqli_fetch_array($query);

if (!$data) {
    die("Data kehadiran tidak ditemukan.");
}

$id_kehadiran_tampil = ambilData($data, ['IdKehadiran', 'Id_kehadiran']);
$tanggal_tampil      = ambilData($data, ['TanggalKehadiran', 'tanggalkehadiran', 'tanggal_kehadiran']);
$status_tampil       = ambilData($data, ['StatusKehadiran', 'statuskehadiran', 'status_kehadiran', 'Status']);
$ekskul_tampil       = ambilData($data, ['NamaEkskul', 'namaEkskul', 'nama_ekskul']);
?>

<!doctype html>
<html lang="en">

<head>
  <title>Detail Kehadiran</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    :root {
      --orange: #F97316;
      --orange-dark: #EA6A0A;
      --orange-light: #FFF7ED;
      --teal: #0D9488;
      --teal-dark: #0F766E;
      --purple: #7C3AED;
      --sidebar-bg: #0F172A;
    }

    * {
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #F1F5F9;
      color: #0F172A;
    }

    .wrapper {
      display: flex;
      align-items: stretch;
      min-height: 100vh;
    }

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
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--orange), var(--teal), var(--purple));
    }

    #sidebar.active {
      margin-left: -235px;
    }

    .logo-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 20px 18px;
    }

    .img.logo {
      display: block;
      width: 70px;
      height: 70px;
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
      padding: 13px 24px;
      color: #CBD5E1;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      border-left: 3px solid transparent;
      transition: all 0.2s;
    }

    #sidebar ul li a:hover {
      color: #fff;
      background: rgba(13,148,136,0.12);
      border-left-color: var(--teal);
    }

    #sidebar ul li.active > a {
      color: #fff;
      background: linear-gradient(90deg, rgba(249,115,22,0.18), rgba(13,148,136,0.12));
      border-left: 3px solid var(--orange);
      font-weight: 700;
    }

    #sidebar ul li a i {
      width: 17px;
      text-align: center;
    }

    .sidebar-footer {
      padding: 18px 24px;
      font-size: 11px;
      color: #64748B;
      margin-top: 30px;
    }

    #content {
      width: 100%;
    }

    .top-navbar {
      background: #fff;
      padding: 14px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    #sidebarCollapse {
      background: var(--orange);
      border: none;
      border-radius: 8px;
      padding: 9px 14px;
      color: #fff;
      font-size: 14px;
    }

    #sidebarCollapse:hover {
      background: var(--orange-dark);
    }

    .nav-links a {
      color: #64748B;
      font-size: 13px;
      font-weight: 500;
      margin-left: 24px;
      text-decoration: none;
    }

    .nav-links a:hover,
    .nav-links a.active-link {
      color: var(--orange);
      font-weight: 700;
    }

    .page-body {
      padding: 28px 32px;
    }

    .page-header {
      border-radius: 14px;
      padding: 24px 28px;
      margin-bottom: 24px;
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
      width: 180px;
      height: 180px;
      border-radius: 50%;
      background: rgba(124,58,237,0.25);
      top: -65px;
      right: 190px;
    }

    .page-header::after {
      content: '';
      position: absolute;
      width: 140px;
      height: 140px;
      border-radius: 50%;
      background: rgba(13,148,136,0.22);
      bottom: -55px;
      right: 70px;
    }

    .page-header .header-text {
      position: relative;
      z-index: 1;
    }

    .page-header h4 {
      color: #fff;
      font-weight: 700;
      margin: 0;
      font-size: 21px;
    }

    .page-header h4 span {
      color: var(--orange);
    }

    .page-header p {
      color: #CBD5E1;
      margin: 6px 0 0;
      font-size: 13px;
    }

    .btn-kembali {
      position: relative;
      z-index: 1;
      background: var(--orange);
      color: #fff;
      font-weight: 700;
      font-size: 13px;
      border-radius: 9px;
      padding: 11px 22px;
      text-decoration: none;
    }

    .btn-kembali:hover {
      background: var(--orange-dark);
      color: #fff;
      text-decoration: none;
    }

    .table-card {
      background: #fff;
      border-radius: 14px;
      padding: 24px 26px;
      box-shadow: 0 2px 12px rgba(15,23,42,0.07);
      margin-bottom: 24px;
    }

    .form-element {
      display: grid;
      grid-template-columns: 170px 1fr;
      gap: 16px;
      align-items: center;
      margin-bottom: 16px;
    }

    .form-element label {
      margin-bottom: 0;
      font-weight: 700;
      color: #0F172A;
    }

    .form-element input {
      border-radius: 8px;
      border: 1px solid #E2E8F0;
      background: #E9EEF5;
      color: #334155;
      padding: 11px 13px;
      font-size: 14px;
    }

    .card-title-wrap h5 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 3px;
      color: #0F172A;
    }

    .card-title-wrap small {
      color: #64748B;
      font-size: 13px;
    }

    .btn-purple {
      background: var(--purple);
      color: #fff;
      border: none;
      border-radius: 20px;
      padding: 8px 16px;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      display: inline-block;
    }

    .btn-purple:hover {
      background: #5B21B6;
      color: #fff;
      text-decoration: none;
    }

    .btn-cetak {
      background: var(--orange-light);
      color: var(--orange-dark);
      border: 1px solid #FDBA74;
      border-radius: 20px;
      padding: 8px 16px;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      display: inline-block;
    }

    .btn-cetak:hover {
      background: #FED7AA;
      color: var(--orange-dark);
      text-decoration: none;
    }

    .btn-ubah {
      background: var(--teal);
      color: #fff;
      border-radius: 7px;
      padding: 7px 13px;
      font-weight: 700;
      font-size: 12px;
      text-decoration: none;
      display: inline-block;
    }

    .btn-ubah:hover {
      background: var(--teal-dark);
      color: #fff;
      text-decoration: none;
    }

    .btn-hapus {
      background: #EF4444;
      color: #fff;
      border-radius: 7px;
      padding: 7px 13px;
      font-weight: 700;
      font-size: 12px;
      text-decoration: none;
      display: inline-block;
    }

    .btn-hapus:hover {
      background: #DC2626;
      color: #fff;
      text-decoration: none;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 18px;
    }

    table th,
    table td {
      padding: 14px 12px;
      border: 1px solid #E2E8F0;
      font-size: 13px;
      vertical-align: middle;
    }

    table thead th {
      background: var(--teal-dark);
      color: #fff;
      font-weight: 700;
      text-align: center;
    }

    table tbody tr:hover {
      background: #F8FAFC;
    }

    .empty-row {
      text-align: center;
      color: #64748B;
      font-style: italic;
      padding: 20px;
    }

    .total-row {
      background: #F8FAFC;
      font-weight: 700;
    }

    @media (max-width: 768px) {
      #sidebar {
        margin-left: -235px;
      }

      #sidebar.active {
        margin-left: 0;
      }

      .page-body {
        padding: 20px;
      }

      .form-element {
        grid-template-columns: 1fr;
        gap: 8px;
      }

      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }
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
        <li>
          <a href="../home.php">
            <i class="fa fa-home"></i>Home
          </a>
        </li>

        <li>
          <a href="../siswa/siswa-lihat.php">
            <i class="fa fa-users"></i>Siswa
          </a>
        </li>

        <li>
          <a href="../ekskul/ekskul-lihat.php">
            <i class="fa fa-star"></i>Ekskul
          </a>
        </li>

        <li class="active">
          <a href="kehadiran-lihat.php">
            <i class="fa fa-calendar"></i>Kehadiran
          </a>
        </li>

        <li>
          <a href="../index.php" onclick="return confirm('Yakin keluar?')">
            <i class="fa fa-sign-out"></i>Logout
          </a>
        </li>
      </ul>

      <div class="sidebar-footer">
        Ekskul App &copy;<script>document.write(new Date().getFullYear());</script>
      </div>
    </nav>

    <div id="content">

      <div class="top-navbar">
        <button type="button" id="sidebarCollapse">
          <i class="fa fa-bars"></i>
        </button>

        <div class="nav-links d-none d-lg-flex">
          <a href="../home.php">Home</a>
          <a href="../siswa/siswa-lihat.php">Siswa</a>
          <a href="../ekskul/ekskul-lihat.php">Ekskul</a>
          <a href="kehadiran-lihat.php" class="active-link">Kehadiran</a>
        </div>
      </div>

      <div class="page-body">

        <div class="page-header">
          <div class="header-text">
            <h4>
              <i class="fa fa-calendar-check-o mr-2" style="color:var(--teal);"></i>
              Detail <span>Kehadiran</span>
            </h4>
            <p>Rincian data siswa yang hadir pada kegiatan ekstrakurikuler</p>
          </div>

          <a href="kehadiran-lihat.php" class="btn-kembali">
            Kembali
          </a>
        </div>

        <div class="table-card">
          <div class="form-element">
            <label>ID Kehadiran</label>
            <input type="text" value="<?php echo htmlspecialchars($id_kehadiran_tampil); ?>" readonly>
          </div>

          <div class="form-element">
            <label>Tanggal Kehadiran</label>
            <input type="text" value="<?php echo htmlspecialchars($tanggal_tampil); ?>" readonly>
          </div>

          <div class="form-element">
            <label>Status Kehadiran</label>
            <input type="text" value="<?php echo htmlspecialchars($status_tampil); ?>" readonly>
          </div>

          <div class="form-element" style="margin-bottom:0;">
            <label>Nama Ekskul</label>
            <input type="text" value="<?php echo htmlspecialchars($ekskul_tampil); ?>" readonly>
          </div>
        </div>

        <div class="table-card">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <div class="card-title-wrap">
              <h5>Tabel Detail Kehadiran</h5>
              <small>Daftar siswa yang tercatat pada kehadiran ini</small>
            </div>

            <div class="mt-2 mt-md-0">
              <a class="btn-purple" href="detailkehadiran-tambah.php?IdKehadiran=<?php echo htmlspecialchars($IdKehadiran); ?>">
                Tambah Siswa
              </a>

              <a class="btn-cetak ml-2" href="detailkehadiran-cetak.php?IdKehadiran=<?php echo htmlspecialchars($IdKehadiran); ?>">
                Cetak
              </a>
            </div>
          </div>

          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width:70px;">No</th>
                  <th style="width:180px;">NIS</th>
                  <th>Nama Siswa</th>
                  <th style="width:190px;">Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php
                $query_siswa = mysqli_query($conn, "
                    SELECT 
                        dk.IdKehadiran AS dk_IdKehadiran,
                        dk.NIS AS dk_NIS,
                        s.Namasiswa AS nama_siswa_fix
                    FROM detailkehadiran dk
                    LEFT JOIN siswa s ON TRIM(dk.NIS) = TRIM(s.NIS)
                    WHERE dk.IdKehadiran = '$IdKehadiran'
                    ORDER BY dk.NIS ASC
                ");

                if (!$query_siswa) {
                    echo '<tr>';
                    echo '<td colspan="4" style="color:red;text-align:center;font-weight:700;">Query detail kehadiran error: ' . htmlspecialchars(mysqli_error($conn)) . '</td>';
                    echo '</tr>';
                } else {
                    $no = 1;

                    if (mysqli_num_rows($query_siswa) > 0) {
                        while ($data_siswa = mysqli_fetch_array($query_siswa)) {

                            $nis_tampil = isset($data_siswa['dk_NIS']) ? $data_siswa['dk_NIS'] : '-';

                            if (isset($data_siswa['nama_siswa_fix']) && $data_siswa['nama_siswa_fix'] !== '') {
                                $nama_siswa_tampil = $data_siswa['nama_siswa_fix'];
                            } else {
                                $nama_siswa_tampil = 'Nama siswa tidak ditemukan';
                            }
                ?>
                          <tr>
                            <td style="text-align:center;">
                              <?php echo $no++; ?>
                            </td>

                            <td style="text-align:center;">
                              <?php echo htmlspecialchars($nis_tampil); ?>
                            </td>

                            <td>
                              <?php echo htmlspecialchars($nama_siswa_tampil); ?>
                            </td>

                            <td style="text-align:center;">
                              <a 
                                class="btn-ubah" 
                                href="detailkehadiran-ubah.php?IdKehadiran=<?php echo htmlspecialchars($IdKehadiran); ?>&NIS=<?php echo htmlspecialchars($nis_tampil); ?>">
                                Ubah
                              </a>

                              <a 
                                class="btn-hapus ml-1" 
                                href="detailkehadiran-hapus.php?IdKehadiran=<?php echo htmlspecialchars($IdKehadiran); ?>&NIS=<?php echo htmlspecialchars($nis_tampil); ?>" 
                                onclick="return confirm('Yakin ingin menghapus siswa ini dari detail kehadiran?')">
                                Hapus
                              </a>
                            </td>
                          </tr>
                <?php
                        }
                    } else {
                ?>
                        <tr>
                          <td colspan="4" class="empty-row">
                            Belum ada siswa yang ditambahkan pada detail kehadiran ini.
                          </td>
                        </tr>
                <?php
                    }
                ?>
                    <tr class="total-row">
                      <td colspan="3" style="text-align:center;">
                        TOTAL SISWA
                      </td>
                      <td style="text-align:center;">
                        <?php echo $no - 1; ?> siswa
                      </td>
                    </tr>
                <?php
                }
                ?>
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