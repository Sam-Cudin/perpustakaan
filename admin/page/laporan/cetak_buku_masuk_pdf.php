<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Buku Masuk';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php";

$tanggal_mulai = isset($_POST['tanggal_mulai']) && !empty($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) && !empty($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');

// 3. --- QUERY DISESUAIKAN DENGAN TABEL 'masuk' DAN 'donatur' ---
$sql_data = "SELECT m.tgl_masuk, m.qty_masuk, b.nama_buku, d.nama_donatur
             FROM masuk m
             JOIN buku b ON m.id_buku = b.id_buku
             JOIN donatur d ON m.id_donatur = d.id_donatur
             WHERE m.tgl_masuk BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
             ORDER BY m.tgl_masuk DESC, b.nama_buku ASC";
$ambil = $con->query($sql_data);

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title>Laporan Buku Masuk - <?php echo $meta['instansi'] ?></title>
    <style>
        .horizontal_center { border-top: 2px solid black; height: 2px; }
    </style>
</head>
<body>
    <table align="left" style="width: 100%;">
        <tr>
            <td style="width: 12%;">
                <img src="../../assets/gambar/<?= $meta['logo'] ?>" style="width: 8%;">
            </td>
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
        <b>Laporan Buku Masuk (Donasi)</b>
        <br>
        <small style="font-size: 12px; text-transform: none;">
            Periode: <?= tgl_indo($tanggal_mulai) ?> s/d <?= tgl_indo($tanggal_akhir) ?>
        </small>
    </p>

    <table style="width: 100%; border-collapse: collapse; white-space: nowrap; margin-top: 20px;">
        <thead>
            <tr>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">No.</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Tanggal Masuk</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Judul Buku</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Sumber (Donatur)</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            $total_jumlah = 0;
            while ($row = $ambil->fetch_assoc()) {
                $total_jumlah += $row['qty_masuk']; // Kolom disesuaikan
            ?>
                <tr>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;" align="center"><?= $nomor++; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= tgl_indo($row['tgl_masuk']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= htmlspecialchars($row['nama_buku']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= htmlspecialchars($row['nama_donatur']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;" align="center"><?= number_format($row['qty_masuk']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="font-size: 10px; border: 1px solid #999; padding: 5px; font-weight: bold; text-align: right;">Total Buku Masuk</td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 5px; font-weight: bold; text-align: center;"><?= number_format($total_jumlah); ?></td>
            </tr>
        </tfoot>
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