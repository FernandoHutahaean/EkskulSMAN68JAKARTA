<?php
include '../koneksi.php';

// Terima parameter dengan berbagai kemungkinan case
$no_registrasi = '';
if (isset($_GET['No_Registrasi'])) {
    $no_registrasi = $_GET['No_Registrasi'];
} elseif (isset($_GET['No_Registrasi'])) {
    $no_registrasi = $_GET['No_Registrasi'];
} else {
    die("Parameter No_Registrasi tidak ditemukan.");
}
$no_registrasi = mysqli_real_escape_string($conn, $no_registrasi);

// Ambil data saran_perbaikan + kendaraan + pegawai
$query = mysqli_query($conn, "SELECT sp.No_Registrasi, sp.No_Polisi, sp.Total, k.Type, pg.Nama_Pegawai
                               FROM saran_perbaikan sp
                               LEFT JOIN kendaraan k  ON sp.No_Polisi  = k.No_Polisi
                               LEFT JOIN pegawai pg   ON sp.Id_Pegawai = pg.Id_Pegawai
                               WHERE sp.No_Registrasi = '$no_registrasi'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan untuk No_Registrasi: " . htmlspecialchars($no_registrasi));
}

// Ambil detail part (Jenis = 'Part')
$query_part = mysqli_query($conn, "SELECT p.Nama_PartJasa, p.Harga_PartJasa, p.Jenis
                                    FROM detail_saran_perbaikan dsp
                                    JOIN partjasa p ON dsp.Id_PartJasa = p.Id_PartJasa
                                    WHERE dsp.No_Registrasi = '$no_registrasi'
                                    AND p.Jenis = 'Part'");
$list_part = [];
while ($row = mysqli_fetch_assoc($query_part)) {
    $list_part[] = $row;
}

// Ambil detail jasa (Jenis = 'Jasa')
$query_jasa = mysqli_query($conn, "SELECT p.Nama_PartJasa, p.Harga_PartJasa, p.Jenis
                                    FROM detail_saran_perbaikan dsp
                                    JOIN partjasa p ON dsp.Id_PartJasa = p.Id_PartJasa
                                    WHERE dsp.No_Registrasi = '$no_registrasi'
                                    AND p.Jenis = 'Jasa'");
$list_jasa = [];
while ($row = mysqli_fetch_assoc($query_jasa)) {
    $list_jasa[] = $row;
}

// Hitung total part, total jasa
$total_part = 0;
foreach ($list_part as $p) $total_part += $p['Harga_PartJasa'];
$total_jasa = 0;
foreach ($list_jasa as $j) $total_jasa += $j['Harga_PartJasa'];
$total_all = $total_part + $total_jasa;

// Jumlah baris minimum untuk tabel (agar ada baris kosong)
$MIN_PART = 10;
$MIN_JASA = 4;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Saran Perbaikan - <?php echo htmlspecialchars($no_registrasi); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .struk {
            background-color: #fff;
            border: 1px solid #999;
            width: 480px;
            padding: 12px 14px;
            box-shadow: 0 0 8px rgba(0,0,0,0.15);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }
        .header-logo,
        .header-logo-kanan { width: 95px; height: auto; }
        .header-tengah {
            flex: 1;
            min-width: 0;
            text-align: center;
            font-size: 11px;
            line-height: 1.4;
        }
        .header-tengah .nama-bengkel { font-size: 13px; font-weight: bold; }

        .judul-form {
            text-align: center;
            font-weight: bold;
            font-size: 13px;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 3px 0;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .info-kendaraan { font-size: 11px; margin-bottom: 6px; }
        .info-kendaraan table { width: 100%; border-collapse: collapse; }
        .info-kendaraan td { padding: 1px 2px; font-size: 11px; vertical-align: top; }
        .info-kendaraan td:first-child { width: 70px; font-weight: bold; }
        .info-kendaraan td:nth-child(2) { width: 10px; }

        .tabel-struk { width: 100%; border-collapse: collapse; font-size: 11px; }
        .tabel-struk th, .tabel-struk td { border: 1px solid #555; padding: 3px 6px; }
        .tabel-struk th {
            text-align: center;
            font-weight: bold;
            background-color: #f5f5f5 !important;
            font-size: 11px;
        }
        .col-no { width: 30px; text-align: center; }
        .col-nama { width: auto; }
        .col-harga { width: 110px; text-align: right; }
        .td-no { text-align: center; }
        .td-nama { text-align: left; }
        .td-harga { text-align: right; padding-right: 6px; }
        .td-kosong { height: 20px; }

        .row-subtotal td {
            font-weight: bold;
            background-color: #f0f0f0 !important;
            font-size: 11px;
        }
        .row-total-all td {
            font-weight: bold;
            font-size: 12px;
            background-color: #e8e8e8 !important;
        }

        .footer-catatan {
            border: 1px solid #555;
            border-top: none;
            font-size: 10px;
            padding: 4px 6px;
            line-height: 1.7;
        }
        .footer-catatan div { font-weight: bold; }

        .badge-part {
            background: #FFF7ED;
            color: #EA6A0A;
            border: 1px solid #FDBA74;
            border-radius: 20px;
            padding: 3px 13px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-block;
        }

        .btn-cetak {
            background: #FFF7ED;
            color: #EA6A0A;
            border: 1px solid #FDBA74;
            border-radius: 20px;
            padding: 8px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        @media print {
            body { background: none; padding: 0; }
            .struk { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="struk">

    <div class="header">
        <img src="../images/ahass.png" alt="Logo" class="header-logo">
        <div class="header-tengah">
            <div class="nama-bengkel">AHASS 16679 - MC MOTOR</div>
            <div>Jl. Ibrahim Adjie No. 160 Telp. 0895.3444.84874</div>
        </div>
        <img src="../images/amc.png" alt="Logo Kanan" class="header-logo-kanan">
    </div>

    <div class="judul-form">FORM SARAN PERBAIKAN</div>

    <div class="info-kendaraan">
        <table>
            <tr>
                <td>NO POLISI</td><td>:</td>
                <td><?php echo htmlspecialchars($data['No_Polisi']); ?></td>
            </tr>
            <tr>
                <td>TYPE</td><td>:</td>
                <td><?php echo htmlspecialchars($data['Type'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td>MEKANIK</td><td>:</td>
                <td><?php echo htmlspecialchars($data['Nama_Pegawai'] ?? '-'); ?></td>
            </tr>
        </table>
    </div>

    <table class="tabel-struk">
        <thead>
            <tr>
                <th class="col-no">NO</th>
                <th class="col-nama">NAMA PART</th>
                <th class="col-harga">HARGA PART</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($list_part as $part): ?>
            <tr>
                <td class="td-no"><?php echo $no++; ?></td>
                <td class="td-nama"><?php echo htmlspecialchars($part['Nama_PartJasa']); ?></td>
                <td class="td-harga"><?php echo number_format($part['Harga_PartJasa'], 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php for ($i = count($list_part); $i < $MIN_PART; $i++): ?>
            <tr>
                <td class="td-no td-kosong"><?php echo $i + 1; ?></td>
                <td class="td-kosong"></td>
                <td class="td-kosong"></td>
            </tr>
            <?php endfor; ?>
        </tbody>
        <tr class="row-subtotal">
            <td colspan="2" style="text-align:right;">TOTAL PART</td>
            <td class="td-harga"><?php echo $total_part > 0 ? number_format($total_part, 0, ',', '.') : '&nbsp;'; ?></td>
        </tr>
        <thead>
            <tr>
                <th class="col-no">NO</th>
                <th class="col-nama">NAMA JASA</th>
                <th class="col-harga">HARGA JASA</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($list_jasa as $jasa): ?>
            <tr>
                <td class="td-no"><?php echo $no++; ?></td>
                <td class="td-nama"><?php echo htmlspecialchars($jasa['Nama_PartJasa']); ?></td>
                <td class="td-harga"><?php echo number_format($jasa['Harga_PartJasa'], 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php for ($i = count($list_jasa); $i < $MIN_JASA; $i++): ?>
            <tr>
                <td class="td-no td-kosong"><?php echo $i + 1; ?></td>
                <td class="td-kosong"></td>
                <td class="td-kosong"></td>
            </tr>
            <?php endfor; ?>
        </tbody>
        <tr class="row-subtotal">
            <td colspan="2" style="text-align:right;">TOTAL JASA</td>
            <td class="td-harga"><?php echo $total_jasa > 0 ? number_format($total_jasa, 0, ',', '.') : '&nbsp;'; ?></td>
        </tr>
        <tr class="row-total-all">
            <td colspan="2" style="text-align:right;">TOTAL PART + JASA</td>
            <td class="td-harga"><?php echo number_format($total_all, 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="footer-catatan">
        <div>Diskon Jasa 10% Part 2,5%</div>
        <div>HARGA SEWAKTU-WAKTU BISA BERUBAH</div>
        <div>BUKAN BUKTI TRANSAKSI PEMBAYARAN</div>
    </div>

</div>

<div class="no-print" style="margin-top: 14px;">
    <button onclick="window.print()" style="padding: 8px 24px; font-size: 14px; cursor: pointer;">Cetak</button>
</div>

</body>
</html>