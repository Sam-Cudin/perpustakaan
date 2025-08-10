<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Peminjaman Guru';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4-L'); // A4 Landscape
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');
$id_anggota_guru_filter = isset($_POST['id_anggota_guru']) ? $_POST['id_anggota_guru'] : '';
$status_pinjam_filter = isset($_POST['status_pinjam']) ? $_POST['status_pinjam'] : '';

// 3. Bangun Query SQL berdasarkan filter
$sql_data = "SELECT p.*, ag.nama_guru
             FROM pinjam p
             JOIN anggota_guru ag ON p.id_anggota_guru = ag.id_anggota_guru
             WHERE p.tgl_pinjam BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";

$filter_info = "Periode: " . tgl_indo($tanggal_mulai) . " s/d " . tgl_indo($tanggal_akhir);

if (!empty($id_anggota_guru_filter)) {
    $sql_data .= " AND p.id_anggota_guru = " . intval($id_anggota_guru_filter);
    $guru_q = $con->query("SELECT nama_guru FROM anggota_guru WHERE id_anggota_guru=" . intval($id_anggota_guru_filter));
    $nama_guru = $guru_q->fetch_assoc()['nama_guru'];
    $filter_info .= " | Guru: " . htmlspecialchars($nama_guru);
}
if (!empty($status_pinjam_filter)) {
    $sql_data .= " AND p.status_pinjam = '" . mysqli_real_escape_string($con, $status_pinjam_filter) . "'";
    $filter_info .= " | Status: " . htmlspecialchars($status_pinjam_filter);
}
$sql_data .= " ORDER BY p.tgl_pinjam DESC";
$ambil = $con->query($sql_data);
?>

<html>
<head>
    <title>Laporan Peminjaman Guru</title>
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
    <table align="center" width="100%">
        <tr>
            <td align="center"> 
                <h4>Laporan Peminjaman Buku Guru</h4>
                <p>Filter: <?= $filter_info ?></p>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr>
                <th style="padding: 5px;">No.</th>
                <th style="padding: 5px;">Tanggal Pinjam</th>
                <th style="padding: 5px;">Nama Guru</th>
                <th style="padding: 5px;">Buku yang Dipinjam</th>
                <th style="padding: 5px;">Tgl Jatuh Tempo</th>
                <th style="padding: 5px;">Status</th>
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
                    <td style="padding: 5px;"><?= tgl_indo($row['tgl_pinjam']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['nama_guru']); ?></td>
                    <td style="padding: 5px;">
                        <?php
                        $id_pinjam_saat_ini = $row['id_pinjam'];
                        $sql_buku_pdf = $con->query("SELECT * FROM pinjam_detail WHERE id_pinjam = '$id_pinjam_saat_ini'");
                        while ($buku = $sql_buku_pdf->fetch_assoc()) {
                            echo '- ' . htmlspecialchars($buku['nm_book']) . ' (' . htmlspecialchars($buku['qty']) . ')<br>';
                        }
                        ?>
                    </td>
                    <td style="padding: 5px;"><?= tgl_indo($row['tgl_sampai']); ?></td>
                    <td style="padding: 5px;" align="center"><?= htmlspecialchars($row['status_pinjam']); ?></td>
                </tr>
            <?php } } else { ?>
                 <tr>
                    <td colspan="6" align="center" style="padding: 10px;">Data tidak ditemukan.</td>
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