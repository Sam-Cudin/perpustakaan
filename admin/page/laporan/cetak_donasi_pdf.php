<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Donatur Teraktif';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-01-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-12-31');

// 3. Bangun Query SQL
$sql_data = "SELECT
                d.nama_donatur,
                COUNT(m.id_masuk) as jumlah_transaksi,
                SUM(m.qty_masuk) as total_buku
             FROM donatur d
             JOIN masuk m ON d.id_donatur = m.id_donatur
             WHERE m.tgl_masuk BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
             GROUP BY d.id_donatur, d.nama_donatur
             ORDER BY total_buku DESC";

$ambil = $con->query($sql_data);

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title>Laporan Donatur - <?php echo $meta['instansi'] ?></title>
    <style>
        .horizontal_center { border-top: 2px solid black; height: 2px; }
    </style>
</head>
<body>
    <table align="left" style="width: 100%;">
        <tr>
            <td style="width: 12%;"><img src="../../assets/gambar/<?= $meta['logo'] ?>" style="width: 8%;"></td>
            <td style="width: 88%;">
                <p style="font-size: 20px; text-transform: uppercase;"><b><?php echo $meta['instansi'] ?></b></p>
                <p style="font-size: 11px;">
                    Alamat : <?php echo $meta['alamat'] ?> <br>
                    Email : <?php echo $meta['email'] ?> | Telp : <?php echo $meta['telp'] ?>
                </p>
            </td>
        </tr>
    </table>

    <hr class="horizontal_center">

    <p align="center" style="font-size: 14px; text-transform: uppercase;">
        <b>Laporan Donatur Teraktif</b>
        <br>
        <small style="font-size: 12px; text-transform: none;">
            Periode: <?= tgl_indo($tanggal_mulai) ?> s/d <?= tgl_indo($tanggal_akhir) ?>
        </small>
    </p>

    <table style="width: 100%; border-collapse: collapse; white-space: nowrap; margin-top: 20px;">
        <thead>
            <tr>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">Peringkat</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Nama Donatur</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">Jumlah Transaksi</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">Total Buku Didonasikan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            while ($row = $ambil->fetch_assoc()) {
            ?>
                <tr>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;" align="center"><?= $nomor++; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= htmlspecialchars($row['nama_donatur']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;" align="center"><?= number_format($row['jumlah_transaksi']); ?> kali</td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px; font-weight: bold;" align="center"><?= number_format($row['total_buku']); ?> eksemplar</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <table align="right" style="margin-top: 40px;">
        <tr>
            <th style="font-size: 12px; font-weight: normal;">Banjarbaru, <?php echo tgl_indo(date('Y-m-d')); ?></th>
        </tr>
        <tr>
            <th style="font-size: 12px; font-weight: normal;">Mengetahui <br>Pimpinan</th>
        </tr>
        <tr><td style="height: 60px;"></td></tr>
        <tr>
            <th align="center" style="font-size: 12px; font-weight: normal;"><u><?php echo $meta['pimpinan'] ?></u></th>
        </tr>
    </table>
</body>
</html>

<?php
// 5. Finalisasi dan Output PDF
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen . ".pdf", 'I');
exit;
?>