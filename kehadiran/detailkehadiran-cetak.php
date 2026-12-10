<?php
include '../koneksi.php';

function ambilData($array, $keys, $default = '-')
{
    foreach ($keys as $key) {
        if (isset($array[$key]) && $array[$key] !== '' && $array[$key] !== null) {
            return $array[$key];
        }
    }
    return $default;
}

function formatTanggalIndonesia($tanggal)
{
    if (!$tanggal || $tanggal == '-' || $tanggal == '0000-00-00') {
        return '-';
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    $time = strtotime($tanggal);

    if (!$time) {
        return $tanggal;
    }

    $hari = date('d', $time);
    $bulanAngka = (int) date('m', $time);
    $tahun = date('Y', $time);

    return $hari . ' ' . $bulan[$bulanAngka] . ' ' . $tahun;
}

function getTahunAjaran($tanggal)
{
    if (!$tanggal || $tanggal == '-' || $tanggal == '0000-00-00') {
        $tahun = date('Y');
        return $tahun . '/' . ($tahun + 1);
    }

    $tahun = (int) date('Y', strtotime($tanggal));
    $bulan = (int) date('m', strtotime($tanggal));

    if ($bulan >= 7) {
        return $tahun . '/' . ($tahun + 1);
    }

    return ($tahun - 1) . '/' . $tahun;
}

/* ==============================
   IDENTITAS SEKOLAH
================================= */

$namaSekolah = "SMAN 68 JAKARTA";
$npsnSekolah = "20100199";
$alamatSekolah = "Jl. Salemba Raya 18, Kenari, Kec. Senen, Kota Jakarta Pusat, D.K.I. Jakarta";
$teleponSekolah = "3142929";
$faxSekolah = "3919868";
$emailSekolah = "emailsman68@gmail.com";
$websiteSekolah = "sman68-jkt.sch.id";

/* ==============================
   AMBIL PARAMETER
================================= */

if (isset($_GET['IdKehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_GET['IdKehadiran']);
} elseif (isset($_GET['Id_kehadiran'])) {
    $IdKehadiran = mysqli_real_escape_string($conn, $_GET['Id_kehadiran']);
} else {
    die("ID Kehadiran tidak disediakan.");
}

/* ==============================
   AMBIL DATA KEHADIRAN
================================= */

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

$id_kehadiran_tampil = ambilData($data_kehadiran, ['IdKehadiran', 'Id_kehadiran']);
$tanggal_db = ambilData($data_kehadiran, ['TanggalKehadiran', 'tanggalkehadiran', 'tanggal_kehadiran'], '');
$tanggal_tampil = formatTanggalIndonesia($tanggal_db);
$status_tampil = ambilData($data_kehadiran, ['StatusKehadiran', 'statuskehadiran', 'status_kehadiran', 'Status']);
$ekskul_tampil = ambilData($data_kehadiran, ['NamaEkskul', 'namaEkskul', 'nama_ekskul']);
$tahun_ajaran = getTahunAjaran($tanggal_db);

/* ==============================
   AMBIL DATA SISWA HADIR
================================= */

$query_detail = mysqli_query($conn, "
    SELECT 
        dk.NIS,
        s.Namasiswa
    FROM detailkehadiran dk
    LEFT JOIN siswa s ON TRIM(dk.NIS) = TRIM(s.NIS)
    WHERE dk.IdKehadiran = '$IdKehadiran'
    ORDER BY dk.NIS ASC
");

if (!$query_detail) {
    die("Query detail kehadiran error: " . mysqli_error($conn));
}

$daftar_siswa = [];

while ($row = mysqli_fetch_assoc($query_detail)) {
    $daftar_siswa[] = $row;
}

$total_hadir = count($daftar_siswa);
$tanggal_cetak = formatTanggalIndonesia(date('Y-m-d'));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: "Times New Roman", Times, serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 0;
            background: #eef2f7;
            color: #000;
        }

        .toolbar {
            width: 100%;
            background: #0f172a;
            padding: 14px 24px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-back {
            background: #64748b;
            color: #fff;
        }

        .btn-print {
            background: #f97316;
            color: #fff;
        }

        .page {
            width: 850px;
            margin: 24px auto;
            background: #fff;
            padding: 28px 34px 36px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.12);
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .kop-table td {
            border: 1px solid #333;
            padding: 8px;
            vertical-align: middle;
        }

        .logo-cell {
            width: 105px;
            text-align: center;
        }

        .logo {
            width: 78px;
            height: 78px;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
            line-height: 1.35;
        }

        .kop-text .title-main {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-text .title-school {
            font-size: 19px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-text .school-info {
            font-size: 13px;
        }

        .judul-laporan {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 18px 0 14px;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .info-table td {
            border: 1px solid #333;
            padding: 8px 10px;
            font-size: 14px;
            vertical-align: top;
        }

        .label {
            width: 230px;
            font-weight: bold;
            background: #f3f4f6;
        }

        .separator {
            width: 12px;
            text-align: center;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #333;
            padding: 8px 10px;
            font-size: 14px;
        }

        .data-table th {
            text-align: center;
            background: #f3f4f6;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .rekap-table {
            width: 45%;
            border-collapse: collapse;
            margin-top: 16px;
            margin-left: auto;
        }

        .rekap-table td {
            border: 1px solid #333;
            padding: 8px 10px;
            font-size: 14px;
        }

        .rekap-table .label-rekap {
            font-weight: bold;
            background: #f3f4f6;
        }

        .ttd-table {
            width: 100%;
            margin-top: 55px;
            border-collapse: collapse;
        }

        .ttd-table td {
            width: 50%;
            vertical-align: top;
            font-size: 14px;
        }

        .ttd-box {
            text-align: center;
            min-height: 150px;
            line-height: 1.4;
        }

        .ttd-title {
            min-height: 45px;
        }

        .ttd-space {
            height: 80px;
        }

        .garis-ttd {
            display: inline-block;
            width: 230px;
            border-bottom: 1px solid #000;
        }

        @media print {
            body {
                background: #fff;
            }

            .toolbar {
                display: none !important;
            }

            .page {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            @page {
                size: A4 portrait;
                margin: 14mm;
            }
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <a href="detailkehadiran-lihat.php?IdKehadiran=<?php echo urlencode($IdKehadiran); ?>"
            class="btn btn-back">Kembali</a>
        <button onclick="printClean()" class="btn btn-print">Cetak / Print</button>
    </div>

    <div class="page">

        <table class="kop-table">
            <tr>
                <td class="logo-cell">
                    <img src="../images/logonamdel.jpg" alt="Logo Sekolah" class="logo">
                </td>
                <td>
                    <div class="kop-text">
                        <div class="title-main">Laporan Kehadiran Ekstrakurikuler</div>
                        <div class="title-school"><?php echo htmlspecialchars($namaSekolah); ?></div>
                        <div class="school-info">
                            NPSN <?php echo htmlspecialchars($npsnSekolah); ?> |
                            <?php echo htmlspecialchars($alamatSekolah); ?>
                        </div>
                        <div class="school-info">
                            Telp. <?php echo htmlspecialchars($teleponSekolah); ?> |
                            Fax. <?php echo htmlspecialchars($faxSekolah); ?>
                        </div>
                        <div class="school-info">
                            Email: <?php echo htmlspecialchars($emailSekolah); ?> |
                            Website: <?php echo htmlspecialchars($websiteSekolah); ?>
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="judul-laporan">Data Kehadiran Kegiatan Ekstrakurikuler</div>

        <table class="info-table">
            <tr>
                <td class="label">ID Kehadiran</td>
                <td class="separator">:</td>
                <td><?php echo htmlspecialchars($id_kehadiran_tampil); ?></td>
            </tr>
            <tr>
                <td class="label">Jenis Ekstrakurikuler</td>
                <td class="separator">:</td>
                <td><?php echo htmlspecialchars($ekskul_tampil); ?></td>
            </tr>
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td class="separator">:</td>
                <td><?php echo htmlspecialchars($tahun_ajaran); ?></td>
            </tr>
            <tr>
                <td class="label">Tanggal Kehadiran</td>
                <td class="separator">:</td>
                <td><?php echo htmlspecialchars($tanggal_tampil); ?></td>
            </tr>
            <tr>
                <td class="label">Status Kegiatan</td>
                <td class="separator">:</td>
                <td><?php echo htmlspecialchars($status_tampil); ?></td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th style="width:160px;">NIS</th>
                    <th>Nama Siswa</th>
                    <th style="width:150px;">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($total_hadir > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($daftar_siswa as $row): ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($row['NIS']); ?></td>
                            <td>
                                <?php
                                echo htmlspecialchars(
                                    isset($row['Namasiswa']) && $row['Namasiswa'] !== ''
                                    ? $row['Namasiswa']
                                    : 'Nama siswa tidak ditemukan'
                                );
                                ?>
                            </td>
                            <td class="text-center">Hadir</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data siswa hadir.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="rekap-table">
            <tr>
                <td class="label-rekap">Jumlah Hadir</td>
                <td class="text-center"><?php echo $total_hadir; ?> siswa</td>
            </tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>
                    <div class="ttd-box">
                        <div class="ttd-title">
                            Mengetahui,<br>
                            Kepala Sekolah
                        </div>

                        <div class="ttd-space"></div>
                        <span class="garis-ttd"></span>
                    </div>
                </td>

                <td>
                    <div class="ttd-box">
                        <div class="ttd-title">
                            Jakarta, <?php echo htmlspecialchars($tanggal_cetak); ?><br>
                            Pembina / Pelatih Ekstrakurikuler
                        </div>

                        <div class="ttd-space"></div>
                        <span class="garis-ttd"></span>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <script>
        function printClean() {
            const oldTitle = document.title;
            document.title = '';
            window.print();

            setTimeout(function () {
                document.title = oldTitle;
            }, 1000);
        }
    </script>

</body>

</html>