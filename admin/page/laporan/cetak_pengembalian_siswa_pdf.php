<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Pengembalian Siswa';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4-L'); // A4 Landscape
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');
$id_anggota_siswa_filter = isset($_POST['id_anggota_siswa']) ? $_POST['id_anggota_siswa'] : '';

// 3. Bangun Query SQL berdasarkan filter
$sql_data = "SELECT
                k.tgl_pengembalian, k.telat, k.total_denda,
                p.id_pinjam_siswa, p.tgl_sampai, ag.nama_siswa
             FROM kembali_siswa k
             JOIN pinjam_siswa p ON k.id_pinjam_siswa = p.id_pinjam_siswa
             JOIN anggota_siswa ag ON p.id_anggota_siswa = ag.id_anggota_siswa
             WHERE k.tgl_pengembalian BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";

$filter_info = "Periode: " . tgl_indo($tanggal_mulai) . " s/d " . tgl_indo($tanggal_akhir);
if (!empty($id_anggota_siswa_filter)) {
    $sql_data .= " AND p.id_anggota_siswa = " . intval($id_anggota_siswa_filter);
    $siswa_q = $con->query("SELECT nama_siswa FROM anggota_siswa WHERE id_anggota_siswa=" . intval($id_anggota_siswa_filter));
    $nama_siswa = $siswa_q->fetch_assoc()['nama_siswa'];
    $filter_info .= " | Siswa: " . htmlspecialchars($nama_siswa);
}
$sql_data .= " GROUP BY k.id_pinjam_siswa ORDER BY k.tgl_pengembalian DESC";
$ambil = $con->query($sql_data);
?>

<html>
<head><title>Laporan Pengembalian Siswa</title></head>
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
                <h4>Laporan Pengembalian Buku Siswa</h4>
                <p>Filter: <?= $filter_info ?></p>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr>
                <th style="padding: 5px;">No.</th>
                <th style="padding: 5px;">Tgl Kembali</th>
                <th style="padding: 5px;">Nama Siswa</th>
                <th style="padding: 5px;">Buku yang Dikembalikan</th>
                <th style="padding: 5px;">Jatuh Tempo</th>
                <th style="padding: 5px;">Telat</th>
                <th style="padding: 5px;">Total Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            $total_seluruh_denda = 0;
            if ($ambil->num_rows > 0) {
            while ($row = $ambil->fetch_assoc()) {
                $total_seluruh_denda += $row['total_denda'];
            ?>
                <tr>
                    <td style="padding: 5px;" align="center"><?= $nomor++; ?></td>
                    <td style="padding: 5px;"><?= tgl_indo($row['tgl_pengembalian']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['nama_siswa']); ?></td>
                    <td style="padding: 5px;">
                        <?php
                        $id_pinjam_saat_ini = $row['id_pinjam_siswa'];
                        $sql_buku_pdf = $con->query("SELECT b.nama_buku, k.jumlah FROM kembali_siswa k JOIN buku b ON k.id_buku=b.id_buku WHERE k.id_pinjam_siswa = '$id_pinjam_saat_ini'");
                        while ($buku = $sql_buku_pdf->fetch_assoc()) {
                            echo '- ' . htmlspecialchars($buku['nama_buku']) . ' (' . htmlspecialchars($buku['jumlah']) . ')<br>';
                        }
                        ?>
                    </td>
                    <td style="padding: 5px;"><?= tgl_indo($row['tgl_sampai']); ?></td>
                    <td style="padding: 5px;" align="center"><?= htmlspecialchars($row['telat']); ?> hari</td>
                    <td style="padding: 5px;" align="right">Rp. <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                </tr>
            <?php } } else { ?>
                 <tr>
                    <td colspan="7" align="center" style="padding: 10px;">Data tidak ditemukan.</td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2;">
                <th colspan="6" style="padding: 5px; text-align: right;">Total Pendapatan Denda</th>
                <th style="padding: 5px; text-align: right;">Rp. <?= number_format($total_seluruh_denda, 0, ',', '.'); ?></th>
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