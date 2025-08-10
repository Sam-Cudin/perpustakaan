<?php
$nama_dokumen = 'Bukti Transaksi Peminjaman Buku';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', [125, 200]);
ob_start();
// Pastikan file koneksi dan tanggal di-include dengan benar
// Sesuaikan path jika perlu
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$id_pinjam = $_GET['id_pinjam']; 
$sql_pinjam = $con->query("SELECT p.*, g.nama_guru, m.alamat, m.email, m.telp FROM pinjam p 
                          JOIN anggota_guru g ON p.id_anggota_guru = g.id_anggota_guru 
                          CROSS JOIN meta m 
                          WHERE p.id_pinjam='$id_pinjam' LIMIT 1");

$row = mysqli_fetch_assoc($sql_pinjam);
$tgl_pinjam = tgl_indo($row['tgl_pinjam']);
$tgl_sampai = tgl_indo($row['tgl_sampai']);
$status_pinjam = $row['status_pinjam'];


// --- Logika untuk mengambil data pengembalian ---
$data_kembali = null;
if ($status_pinjam == 'Dikembalikan') {
    $sql_kembali = $con->query("SELECT * FROM kembali WHERE id_pinjam='$id_pinjam' LIMIT 1");
    if (mysqli_num_rows($sql_kembali) > 0) {
        $data_kembali = mysqli_fetch_assoc($sql_kembali);
    }
}
// --- Selesai ---

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title>Bukti Transaksi Peminjaman Buku</title>
    <link rel="icon" href="../../assets/images/logo.png"> 
    <style>
        .horizontal_center {
            border-top: 2px solid black;
            height: 5px; 
        }
        .border-left-right {
            border-left: 2px solid black;
            border-right: 2px solid black; 
        }
    </style>
</head>

<body> 
    <div class="border-left-right">
        <div class="horizontal_center"></div>
        <table align="center">
            <tr> 
                <td align="center">
                    <p style="font-size: 12px; text-transform: uppercase; line-height: 1.2;"><b>PERPUSTAKAAN SMA NEGERI 2 BARABAI</b></p> 
                    <p style="font-size: 7px; line-height: 1.2;">
                        Alamat : <?php echo $row['alamat']; ?> <br>
                        Email : <?php echo $row['email']; ?> | Telp : <?php echo $row['telp']; ?>
                    </p>
                </td> 
            </tr>
        </table>
        <div class="horizontal_center"></div>

        <p align="center" style="font-size: 12px; margin-top: 15px;"><b><u>BUKTI TRANSAKSI PEMINJAMAN BUKU</u></b></p> 

        <table class="table table-sm table-hover table-borderless" style="font-size: 10px; margin-left: 10px;">
            <tr>  
                <td width="35%">No. Transaksi</td>
                <td>: <?php echo $id_pinjam; ?></td>
            </tr>
            <tr>
                <td>Nama Guru</td>
                <td>: <?php echo $row['nama_guru']; ?></td>
            </tr>
            <tr>
                <td>Tanggal Peminjaman</td>
                <td>: <?php echo $tgl_pinjam; ?></td>
            </tr>
            <tr>
                <td>Tanggal Harus Kembali</td>
                <td>: <?php echo $tgl_sampai; ?></td>
            </tr>
            <tr>
                <td>Status Peminjaman</td>
                <td>: <?php echo $status_pinjam; ?></td>
            </tr> 
            
            <?php if ($data_kembali): ?>
            <tr>
                <td>Tanggal Kembali</td>
                <td>: <?php echo tgl_indo($data_kembali['tgl_pengembalian']); ?></td>
            </tr>
            <tr>
                <td>Keterlambatan</td>
                <td>: <?php echo $data_kembali['telat']; ?> Hari</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Total Denda</td>
                <td style="font-weight: bold;">: Rp. <?php echo number_format($data_kembali['total_denda'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Uang Bayar</td>
                <td>: Rp. <?php echo number_format($data_kembali['uang_siswa'], 0, ',', '.'); ?></td>
            </tr>
             <tr>
                <td>Kembalian</td>
                <td>: Rp. <?php echo number_format($data_kembali['kembali'], 0, ',', '.'); ?></td>
            </tr>
            <?php endif; ?>
            </table> 

        <p style="font-size: 10px; margin-left: 10px; margin-bottom: 5px; margin-top: 10px;">Detail Buku:</p>

        <table style="width: 90%; border-collapse: collapse;" align="center">
            <tr>
                <td style="font-size: 10px; border: 1px solid #999; padding: 4px; font-weight: bold;" align="center">No</td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 4px; font-weight: bold;">Judul Buku</td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 4px; font-weight: bold;" align="center">Jumlah</td>
            </tr>
            <?php
            $no = 1;
            $sql_detail = $con->query("SELECT b.nama_buku, pd.qty 
                                      FROM pinjam_detail pd
                                      JOIN buku b ON pd.id_buku = b.id_buku
                                      WHERE pd.id_pinjam='$id_pinjam'");
            while($data = mysqli_fetch_assoc($sql_detail)){
            ?>
            <tr>
                <td style="font-size: 10px; border: 1px solid #999; padding: 4px; vertical-align: top;" align="center"><?php echo $no++; ?></td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 4px; vertical-align: top;"><?php echo $data['nama_buku']; ?></td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 4px; vertical-align: top;" align="center"><?php echo $data['qty']; ?></td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <div class="horizontal_center"></div>
    </div>
</body>
</html>
<?php
$html = ob_get_contents();  
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen . ".pdf", 'I');
exit;
?>