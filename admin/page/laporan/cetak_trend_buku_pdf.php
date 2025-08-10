<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Trend Buku';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$id_kategori_filter = isset($_POST['id_kategori_buku']) ? $_POST['id_kategori_buku'] : '';
$limit_filter = isset($_POST['limit']) ? intval($_POST['limit']) : 10;

// 3. Bangun Query SQL
$sql_data = "SELECT b.nama_buku, b.pengarang_buku, k.kategori_buku, SUM(p.jumlah_dipinjam) as total_dipinjam FROM
                ((SELECT id_buku, qty as jumlah_dipinjam FROM pinjam_detail) UNION ALL (SELECT id_buku, qty as jumlah_dipinjam FROM pinjam_detail_siswa)) AS p
             JOIN buku b ON p.id_buku = b.id_buku
             JOIN kategori_buku k ON b.id_kategori_buku = k.id_kategori_buku";

$filter_info = "Menampilkan Top {$limit_filter} Buku Terpopuler";
if (!empty($id_kategori_filter)) {
    $sql_data .= " WHERE b.id_kategori_buku = " . intval($id_kategori_filter);
    $kategori_q = $con->query("SELECT kategori_buku FROM kategori_buku WHERE id_kategori_buku=" . intval($id_kategori_filter));
    $nama_kategori = $kategori_q->fetch_assoc()['kategori_buku'];
    $filter_info .= " dari Kategori: " . htmlspecialchars($nama_kategori);
}

$sql_data .= " GROUP BY p.id_buku, b.nama_buku, b.pengarang_buku, k.kategori_buku ORDER BY total_dipinjam DESC LIMIT " . $limit_filter;
$ambil = $con->query($sql_data);
?>

<html>
<head><title>Laporan Trend Buku</title></head>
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
                <h4>Laporan Trend Buku Terpopuler</h4>
                <p><?= $filter_info ?></p>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 5px;">Peringkat</th>
                <th style="padding: 5px;">Judul Buku</th>
                <th style="padding: 5px;">Kategori</th>
                <th style="padding: 5px;">Pengarang</th>
                <th style="padding: 5px;">Total Dipinjam</th>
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
                    <td style="padding: 5px;"><?= htmlspecialchars($row['nama_buku']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['kategori_buku']); ?></td>
                    <td style="padding: 5px;"><?= htmlspecialchars($row['pengarang_buku']); ?></td>
                    <td style="padding: 5px;" align="center"><?= number_format($row['total_dipinjam']); ?> kali</td>
                </tr>
            <?php } } else { ?>
                 <tr>
                    <td colspan="5" align="center" style="padding: 10px;">Data peminjaman tidak ditemukan.</td>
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