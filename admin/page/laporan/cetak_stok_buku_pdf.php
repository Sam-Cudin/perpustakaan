<?php
// 1. Inisialisasi mPDF dan Dokumen
$nama_dokumen = 'Laporan Rekapitulasi Stok Buku';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();

// 2. Include Koneksi dan Helper & Ambil Data
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$id_kategori_filter = isset($_POST['id_kategori_buku']) && !empty($_POST['id_kategori_buku']) ? $_POST['id_kategori_buku'] : '';
$nama_kategori_filter = "";

// 3. Bangun Query SQL berdasarkan filter
$sql_data = "SELECT b.*, k.kategori_buku
             FROM buku b
             JOIN kategori_buku k ON b.id_kategori_buku = k.id_kategori_buku";

if ($id_kategori_filter) {
    $int_filter = intval($id_kategori_filter);
    $sql_data .= " WHERE b.id_kategori_buku = " . $int_filter;

    $kategori_query = $con->query("SELECT kategori_buku FROM kategori_buku WHERE id_kategori_buku = " . $int_filter);
    if ($kategori_query->num_rows > 0) {
        $nama_kategori_filter = "Kategori Buku : " . $kategori_query->fetch_assoc()['kategori_buku'];
    }
}

$sql_data .= " ORDER BY CASE WHEN b.stok_buku < 3 THEN 0 ELSE 1 END ASC, k.kategori_buku ASC, b.nama_buku ASC";
$ambil = $con->query($sql_data);

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title><?php echo $meta['instansi'] ?></title>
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
        <b>Laporan Rekapitulasi Stok Buku</b>
        <br>
        <?php if ($nama_kategori_filter) : ?>
        <small style="font-size: 12px; text-transform: none;">
            <?php echo htmlspecialchars($nama_kategori_filter); ?>
        </small>
        <?php endif; ?> 
    </p>

    <table style="width: 100%; border-collapse: collapse; white-space: nowrap; margin-top: 20px;">
        <thead>
            <tr>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">No.</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Kategori Buku</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Judul Buku</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;">Pengarang</th>
                <th style="font-size: 10px; border: 1px solid #999; padding: 5px; background-color: #f2f2f2;" align="center">Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            while ($row = $ambil->fetch_assoc()) {
                $row_style = ($row['stok_buku'] < 3) ? 'style="background-color: #ffcccc;"' : '';
            ?>
                <tr <?php echo $row_style; ?>>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;" align="center"><?= $nomor++; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= htmlspecialchars($row['kategori_buku']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= htmlspecialchars($row['nama_buku']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;"><?= htmlspecialchars($row['pengarang_buku']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 5px;" align="center"><?= number_format($row['stok_buku']); ?></td>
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