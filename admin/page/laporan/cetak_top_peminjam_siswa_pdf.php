<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Peminjam Siswa Teraktif';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php";

$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');
$limit_filter = isset($_POST['limit']) ? intval($_POST['limit']) : 10;

// 3. Bangun Query SQL
$sql_data = "SELECT
                ags.nama_siswa, ags.nisn_siswa,ags.kelas,
                COUNT(DISTINCT ps.id_pinjam_siswa) as jumlah_transaksi,
                SUM(pds.qty) as total_buku_dipinjam
             FROM anggota_siswa ags
             JOIN pinjam_siswa ps ON ags.id_anggota_siswa = ps.id_anggota_siswa
             JOIN pinjam_detail_siswa pds ON ps.id_pinjam_siswa = pds.id_pinjam_siswa
             WHERE ps.tgl_pinjam BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
             GROUP BY ags.id_anggota_siswa, ags.nama_siswa, ags.nisn_siswa
             ORDER BY total_buku_dipinjam DESC
             LIMIT " . $limit_filter;

$ambil = $con->query($sql_data);
$filter_info = "Menampilkan Top {$limit_filter} Peminjam Teraktif Periode: " . tgl_indo($tanggal_mulai) . " s/d " . tgl_indo($tanggal_akhir);
?>

<html>
<head><title>Laporan Peminjam Siswa Teraktif</title></head>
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
                <h4>Laporan Peminjam Siswa Teraktif</h4>
                <p><?= $filter_info ?></p>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 5px;">Peringkat</th>
                <th style="padding: 5px;">Nama Siswa</th>
                <th style="padding: 5px;">NISN</th>
                <th style="padding: 5px;">Kelas</th>
                <th style="padding: 5px;" align="center">Jumlah Transaksi</th>
                <th style="padding: 5px;" align="center">Total Buku Dipinjam</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            if ($ambil->num_rows > 0) {
            while ($row = $ambil->fetch_assoc()) {
            ?>
                <tr>
                    <td style="padding: 5px;" align="center"><?= $nomor++; ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['nama_siswa']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['nisn_siswa']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['kelas']); ?></td>
                    <td style="padding: 5px;" align="center"><?= number_format($row['jumlah_transaksi']); ?> kali</td>
                    <td style="padding: 5px; font-weight: bold;" align="center"><?= number_format($row['total_buku_dipinjam']); ?> buku</td>
                </tr>
            <?php } } else { ?>
                 <tr>
                    <td colspan="5" align="center" style="padding: 10px;">Data tidak ditemukan.</td>
                </tr>
            <?php } ?>
        </tbody>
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