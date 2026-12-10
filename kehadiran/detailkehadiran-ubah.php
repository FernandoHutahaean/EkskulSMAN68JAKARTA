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
} elseif (isset($_POST['IdKehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_POST['IdKehadiran']);
} else {
    die("ID Kehadiran tidak disediakan.");
}

if (isset($_GET['NIS'])) {
    $NIS_lama = mysqli_real_escape_string($conn, $_GET['NIS']);
} elseif (isset($_POST['NIS_lama'])) {
    $NIS_lama = mysqli_real_escape_string($conn, $_POST['NIS_lama']);
} else {
    die("NIS siswa tidak disediakan.");
}

$query_kehadiran = mysqli_query($conn, "
    SELECT 
        k.*,
        e.*
    FROM kehadiran k
    LEFT JOIN ekskul e ON k.idEkskul = e.idEkskul
    WHERE k.IdKehadiran = '$IdKehadiran'
");

if (!$query_kehadiran) {
    die("Query kehadiran error: " . mysqli_error($conn));
}

$data_kehadiran = mysqli_fetch_array($query_kehadiran);

if (!$data_kehadiran) {
    die("Data kehadiran tidak ditemukan.");
}

$query_detail = mysqli_query($conn, "
    SELECT 
        dk.*,
        s.*
    FROM detailkehadiran dk
    LEFT JOIN siswa s ON dk.NIS = s.NIS
    WHERE dk.IdKehadiran = '$IdKehadiran'
    AND dk.NIS = '$NIS_lama'
");

if (!$query_detail) {
    die("Query detail kehadiran error: " . mysqli_error($conn));
}

$data_detail = mysqli_fetch_array($query_detail);

if (!$data_detail) {
    die("Data detail kehadiran tidak ditemukan.");
}

$id_kehadiran_tampil = ambilData($data_kehadiran, ['IdKehadiran', 'Id_kehadiran']);
$tanggal_tampil      = ambilData($data_kehadiran, ['TanggalKehadiran', 'tanggalkehadiran', 'tanggal_kehadiran']);
$status_tampil       = ambilData($data_kehadiran, ['StatusKehadiran', 'statuskehadiran', 'status_kehadiran', 'Status']);
$ekskul_tampil       = ambilData($data_kehadiran, ['NamaEkskul', 'namaEkskul', 'nama_ekskul']);

$nama_siswa_lama = ambilData($data_detail, [
    'NamaSiswa',
    'Nama_Siswa',
    'nama_siswa',
    'namaSiswa',
    'Nama',
    'nama'
]);

if (isset($_POST['proses'])) {
    $NIS_baru = mysqli_real_escape_string($conn, $_POST['NIS_baru']);

    if ($NIS_baru == '') {
        echo "<script>alert('Siswa baru wajib dipilih.'); window.history.back();</script>";
        exit;
    }

    if ($NIS_baru == $NIS_lama) {
        echo "<script>
            alert('Tidak ada perubahan data siswa.');
            window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
        </script>";
        exit;
    }

    $cek_duplikat = mysqli_query($conn, "
        SELECT * FROM detailkehadiran
        WHERE IdKehadiran = '$IdKehadiran'
        AND NIS = '$NIS_baru'
    ");

    if (!$cek_duplikat) {
        die("Query cek duplikat error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($cek_duplikat) > 0) {
        echo "<script>
            alert('Siswa yang dipilih sudah ada di detail kehadiran ini.');
            window.location='detailkehadiran-ubah.php?IdKehadiran=$IdKehadiran&NIS=$NIS_lama';
        </script>";
        exit;
    }

    $query_update = mysqli_query($conn, "
        UPDATE detailkehadiran
        SET NIS = '$NIS_baru'
        WHERE IdKehadiran = '$IdKehadiran'
        AND NIS = '$NIS_lama'
    ");

    if ($query_update) {
        echo "<script>
            alert('Data detail kehadiran berhasil diubah.');
            window.location='detailkehadiran-lihat.php?IdKehadiran=$IdKehadiran';
        </script>";
        exit;
    } else {
        die("Gagal mengubah detail kehadiran: " . mysqli_error($conn));
    }
}
?>

<!doctype html>
<html lang="en">

<head>
  <title>Ubah Detail Kehadiran</title>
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
      grid-template-columns: 180px 1fr;
      gap: 16px;
      align-items: center;
      margin-bottom: 16px;
    }

    .form-element label {
      margin-bottom: 0;
      font-weight: 700;
      color: #0F172A;
    }

    .form-element input,
    .form-element select {
      border-radius: 8px;
      border: 1px solid #E2E8F0;
      background: #fff;
      color: #334155;
      padding: 11px 13px;
      font-size: 14px;
      width: 100%;
    }

    .form-element input[readonly] {
      background: #E9EEF5;
    }

    .form-element input:focus,
    .form-element select:focus {
      border-color: var(--teal);
      outline: none;
      box-shadow: 0 0 0 3px rgba(13,148,136,0.12);
    }

    .info-box {
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      border-radius: 12px;
      padding: 18px 20px;
      margin-bottom: 22px;
    }

    .info-title {
      font-weight: 700;
      color: #0F172A;
      margin-bottom: 12px;
      font-size: 16px;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 24px;
      padding-top: 22px;
      border-top: 1px solid #E2E8F0;
    }

    .btn-batal {
      background: #64748B;
      color: #fff;
      border: none;
      border-radius: 9px;
      padding: 11px 22px;
      font-weight: 700;
      text-decoration: none;
      display: inline-block;
    }

    .btn-batal:hover {
      background: #475569;
      color: #fff;
      text-decoration: none;
    }

    .btn-simpan {
      background: var(--teal);
      color: #fff;
      border: none;
      border-radius: 9px;
      padding: 11px 22px;
      font-weight: 700;
      cursor: pointer;
    }

    .btn-simpan:hover {
      background: var(--teal-dark);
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

      .form-actions {
        flex-direction: column;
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
              <i class="fa fa-pencil mr-2" style="color:var(--teal);"></i>
              Ubah <span>Detail Kehadiran</span>
            </h4>
            <p>Ubah siswa yang tercatat pada detail kehadiran ekstrakurikuler</p>
          </div>

          <a href="detailkehadiran-lihat.php?IdKehadiran=<?php echo htmlspecialchars($IdKehadiran); ?>" class="btn-kembali">
            Kembali
          </a>
        </div>

        <div class="table-card">
          <div class="info-box">
            <div class="info-title">
              Informasi Kehadiran
            </div>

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

          <form action="" method="post">
            <input type="hidden" name="IdKehadiran" value="<?php echo htmlspecialchars($IdKehadiran); ?>">
            <input type="hidden" name="NIS_lama" value="<?php echo htmlspecialchars($NIS_lama); ?>">

            <div class="form-element">
              <label>Siswa Lama</label>
              <input type="text" value="<?php echo htmlspecialchars($NIS_lama . ' - ' . $nama_siswa_lama); ?>" readonly>
            </div>

            <div class="form-element">
              <label>Pilih Siswa Baru</label>
              <select name="NIS_baru" required>
                <option value="">--- Pilih Siswa Baru ---</option>

                <?php
                $query_siswa = mysqli_query($conn, "
                    SELECT s.*
                    FROM siswa s
                    WHERE 
                        s.NIS = '$NIS_lama'
                        OR s.NIS NOT IN (
                            SELECT dk.NIS
                            FROM detailkehadiran dk
                            WHERE dk.IdKehadiran = '$IdKehadiran'
                        )
                    ORDER BY s.NIS ASC
                ");

                if (!$query_siswa) {
                    echo '<option value="">Query siswa error: ' . htmlspecialchars(mysqli_error($conn)) . '</option>';
                } else {
                    while ($siswa = mysqli_fetch_array($query_siswa)) {
                        $nis_tampil = ambilData($siswa, ['NIS', 'nis']);
                        $nama_siswa_tampil = ambilData($siswa, [
                            'NamaSiswa',
                            'Nama_Siswa',
                            'nama_siswa',
                            'namaSiswa',
                            'Nama',
                            'nama'
                        ]);

                        $selected = ($nis_tampil == $NIS_lama) ? 'selected' : '';

                        echo '<option value="' . htmlspecialchars($nis_tampil) . '" ' . $selected . '>';
                        echo htmlspecialchars($nis_tampil . ' - ' . $nama_siswa_tampil);
                        echo '</option>';
                    }
                }
                ?>
              </select>
            </div>

            <div class="form-actions">
              <a href="detailkehadiran-lihat.php?IdKehadiran=<?php echo htmlspecialchars($IdKehadiran); ?>" class="btn-batal">
                Batal
              </a>

              <button type="submit" name="proses" class="btn-simpan">
                Simpan Perubahan
              </button>
            </div>
          </form>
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