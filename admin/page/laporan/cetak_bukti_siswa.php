<?php
$nama_dokumen = 'Bukti Transaksi Peminjaman Buku Siswa';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', [185, 200]); // Ukuran kertas disesuaikan
ob_start();
include "../../inc/koneksi.php";
include "../../inc/tanggal.php";

// 1. Mengambil data utama transaksi peminjaman siswa dan data meta
$id_pinjam_siswa = $_GET['id_pinjam_siswa'];
$sql = $con->query("SELECT p.*, a.*, m.alamat, m.email, m.telp FROM pinjam_siswa p
                      JOIN anggota_siswa a ON p.id_anggota_siswa = a.id_anggota_siswa
                      CROSS JOIN meta m
                      WHERE p.id_pinjam_siswa='$id_pinjam_siswa' LIMIT 1");

$row = mysqli_fetch_assoc($sql);
$nama_siswa = $row['nama_siswa'];
$tgl_pinjam = tgl_indo($row['tgl_pinjam']);
$tgl_sampai = tgl_indo($row['tgl_sampai']);
$status_pinjam = $row['status_pinjam'];


// 2. Mengambil data pengembalian jika statusnya 'Dikembalikan'
$data_kembali = null;
if ($status_pinjam == 'Dikembalikan') {
    $sql_kembali = $con->query("SELECT * FROM kembali_siswa WHERE id_pinjam_siswa='$id_pinjam_siswa' LIMIT 1");
    if (mysqli_num_rows($sql_kembali) > 0) {
        $data_kembali = mysqli_fetch_assoc($sql_kembali);
    }
}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title>Bukti Transaksi Peminjaman Buku</title>
    <link rel="icon" href="../../assets/images/logo.png">
    <style>
        body { font-family: sans-serif; }
        .horizontal_center { border-top: 2px solid black; }
        .border-left-right { border-left: 2px solid black; border-right: 2px solid black; padding-bottom: 20px; }
        p { margin: 5px 0; }
        table { width: 100%; }
    </style>
</head>

<body>
    <div class="border-left-right">
        <div class="horizontal_center"></div>
        <table align="center">
            <tr>
                <td align="center">
                    <p style="font-size: 14px; text-transform: uppercase; margin-top: 15px;"><b>PERPUSTAKAAN SMA NEGERI 2 BARABAI</b></p>
                    <p style="font-size: 9px;">
                        Alamat : <?php echo htmlspecialchars($row['alamat']); ?> <br>
                        Email : <?php echo htmlspecialchars($row['email']); ?> | Telp : <?php echo htmlspecialchars($row['telp']); ?>
                    </p>
                </td>
            </tr>
        </table>
        <div class="horizontal_center" style="margin-top: 5px;"></div>

        <p align="center" style="font-size: 12px; margin-top: 15px;"><b><u>BUKTI TRANSAKSI PEMINJAMAN BUKU</u></b></p>

        <table style="font-size: 10px; margin-left: 20px;">
            <tr>
                <td width="35%">No. Transaksi</td>
                <td>: <?php echo htmlspecialchars($id_pinjam_siswa); ?></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td>: <?php echo htmlspecialchars($nama_siswa); ?></td>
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
                <td>: <?php echo htmlspecialchars($status_pinjam); ?></td>
            </tr>

            <?php if ($data_kembali): ?>
            <tr>
                <td>Tanggal Kembali</td>
                <td>: <?php echo tgl_indo($data_kembali['tgl_pengembalian']); ?></td>
            </tr>
            <tr>
                <td>Keterlambatan</td>
                <td>: <?php echo htmlspecialchars($data_kembali['telat']); ?> Hari</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Total Denda</td>
                <td style="font-weight: bold;">: Rp. <?php echo number_format($data_kembali['total_denda'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Uang Bayar</td>
                <td style="font-weight: bold;">: Rp. <?php echo number_format($data_kembali['uang_siswa'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Kembalian</td>
                <td style="font-weight: bold;">: Rp. <?php echo number_format($data_kembali['kembali'], 0, ',', '.'); ?></td>
            </tr>
            <?php endif; ?>
        </table>

        <p style="font-size: 10px; margin-left: 20px; margin-bottom: 5px; margin-top: 10px;">Detail Buku:</p>

        <table style="width: 90%; border-collapse: collapse;" align="center">
            <thead>
                <tr>
                    <th style="font-size: 10px; border: 1px solid #999; padding: 4px;" align="center">No</th>
                    <th style="font-size: 10px; border: 1px solid #999; padding: 4px;" align="left">Judul Buku</th>
                    <th style="font-size: 10px; border: 1px solid #999; padding: 4px;" align="center">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql_detail = $con->query("SELECT b.nama_buku, pd.qty
                                          FROM pinjam_detail_siswa pd
                                          JOIN buku b ON pd.id_buku = b.id_buku
                                          WHERE pd.id_pinjam_siswa='$id_pinjam_siswa'");

                while($data = mysqli_fetch_assoc($sql_detail)){
                ?>
                <tr>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 4px; vertical-align: top;" align="center"><?php echo $no++; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 4px; vertical-align: top;"><?php echo htmlspecialchars($data['nama_buku']); ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 4px; vertical-align: top;" align="center"><?php echo htmlspecialchars($data['qty']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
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