<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Pendapatan Denda';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');

// 3. Bangun Query SQL
$sql_data = "
    (SELECT
        k.tgl_pengembalian, k.total_denda, ag.nama_guru AS nama_peminjam, 'Guru' AS tipe_anggota
    FROM kembali k
    JOIN pinjam p ON k.id_pinjam = p.id_pinjam
    JOIN anggota_guru ag ON p.id_anggota_guru = ag.id_anggota_guru
    WHERE k.total_denda > 0 AND k.tgl_pengembalian BETWEEN '$tanggal_mulai' AND '$tanggal_akhir')
    UNION ALL
    (SELECT
        ks.tgl_pengembalian, ks.total_denda, ags.nama_siswa AS nama_peminjam, 'Siswa' AS tipe_anggota
    FROM kembali_siswa ks
    JOIN pinjam_siswa ps ON ks.id_pinjam_siswa = ps.id_pinjam_siswa
    JOIN anggota_siswa ags ON ps.id_anggota_siswa = ags.id_anggota_siswa
    WHERE ks.total_denda > 0 AND ks.tgl_pengembalian BETWEEN '$tanggal_mulai' AND '$tanggal_akhir')
    ORDER BY tgl_pengembalian DESC";

$ambil = $con->query($sql_data);
$filter_info = "Periode: " . tgl_indo($tanggal_mulai) . " s/d " . tgl_indo($tanggal_akhir);
?>

<html>
<head><title>Laporan Pendapatan Denda</title></head>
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
    <table align="center" width="100%">
        <tr>
            <td align="center"> 
                <h4>Laporan Pendapatan Denda</h4>
                <p><?= $filter_info ?></p>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 5px;">No.</th>
                <th style="padding: 5px;">Tanggal</th>
                <th style="padding: 5px;">Nama Peminjam</th>
                <th style="padding: 5px;">Tipe Anggota</th>
                <th style="padding: 5px;">Jumlah Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            $total_denda_semua = 0;
            if ($ambil->num_rows > 0) {
            while ($row = $ambil->fetch_assoc()) {
                $total_denda_semua += $row['total_denda'];
            ?>
                <tr>
                    <td style="padding: 5px;" align="center"><?= $nomor++; ?></td>
                    <td style="padding: 5px;"><?= tgl_indo($row['tgl_pengembalian']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['nama_peminjam']); ?></td>
                    <td style="padding: 5px;" align="center"><?= htmlspecialchars($row['tipe_anggota']); ?></td>
                    <td style="padding: 5px;" align="right">Rp. <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                </tr>
            <?php } } else { ?>
                 <tr>
                    <td colspan="5" align="center" style="padding: 10px;">Data tidak ditemukan.</td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2;">
                <th colspan="4" style="padding: 5px; text-align: right;">Total Pendapatan Denda</th>
                <th style="padding: 5px; text-align: right;">Rp. <?= number_format($total_denda_semua, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>

    <table align="right" style="margin-top: 40px;">
        <tr>
            <th style="font-size: 12px; font-weight: normal;">Banjarbaru, <?= tgl_indo(date('Y-m-d')); ?></th>
        </tr>
        <tr>
            <th style="font-size: 12px; font-weight: normal; padding-top: 10px;">Mengetahui <br>Pimpinan</th>
        </tr>
        <tr><td style="height: 60px;"></td></tr>
        <tr>
            <th align="center" style="font-size: 12px; font-weight: normal;"><u><?= $meta['pimpinan'] ?></u></th>
        </tr>
    </table>
</body>
</html>

<?php
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen . ".pdf", 'I');
exit;
?>