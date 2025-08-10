<?php
$nama_dokumen = 'Laporan Transaksi Pengembalian Buku Siswa';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();
include "../../inc/koneksi.php";
include "../../inc/tanggal.php";
$tgl_awal = $_POST['tgl_awal'];
$tgl_akhir =$_POST['tgl_akhir'];
$tgl1 = tgl_indo($tgl_awal);
$tgl2 = tgl_indo($tgl_akhir); 
?>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title><?php echo $meta['instansi'] ?></title>
    <link rel="icon" type="image/png" href="../../images/<?=$meta['logo'] ?>">
    <link rel="icon" href="../../images/<?=$meta['logo'] ?>"> 
    <style>
        .horizontal_center
        {
            border-top: 2px solid black;
            height: 5px; 
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td align="center">
                <img src="../../assets/gambar/<?= $meta['logo'] ?>" width="10%" height="9%">
            </td> 
            <td>&nbsp;</td>
            <td>&nbsp;</td> 
            <td>&nbsp;</td> 
            <td>&nbsp;</td> 
            <td align="center">
                <p style="font-size: 18px; text-transform: uppercase;"><b><?php echo $meta['instansi'] ?> </b></p>  
                <p style="font-size: 11px;">
                    Alamat : <?php echo $meta['alamat'] ?> <br>
                    Email : <?php echo $meta['email'] ?> | Telp : <?php echo $meta['telp'] ?>
                </p>
            </td> 
        </tr>
    </table>

    <p class="horizontal_center"></p> 

    <p align="center"><b>Laporan Transaksi Pengembalian Buku Siswa</b> <br> <small>Berdasarkan Periode <?php echo $tgl1 ?> s/d <?php echo $tgl2 ?></small></p>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">No.</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Siswa</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Tgl.Meminjam</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Tgl.Pengembalian</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Selama</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Buku</td>
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Denda</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Telat</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Tgl.Dikembalikan</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Total Denda</td>  
        </tr>
        <?php 
            $nomor = 1; 
            $ambil = $con->query("SELECT * FROM kembali_siswa 
                                            JOIN buku ON buku.id_buku=kembali_siswa.id_buku 
                                            JOIN pinjam_siswa ON pinjam_siswa.id_pinjam_siswa=kembali_siswa.id_pinjam_siswa 
                                            JOIN anggota_siswa ON anggota_siswa.id_anggota_siswa=pinjam_siswa.id_anggota_siswa 
                                            WHERE kembali_siswa.tgl_pengembalian BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY kembali_siswa.id_kembali_siswa DESC"); 
 

            while ($row = $ambil->fetch_assoc()) { 
                $hari_pinjam = getHari($row['tgl_pinjam']);
                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                $hari_sampai = getHari($row['tgl_sampai']);
                $tgl_sampai = tgl_indo($row['tgl_sampai']);
                $hari_pengembalian = getHari($row['tgl_pengembalian']);
                $tgl_pengembalian = tgl_indo($row['tgl_pengembalian']); 

            ?>
            <tr>
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $nomor; ?></td>
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['nama_siswa']; ?></td>   
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $tgl_pinjam; ?></td>   
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $tgl_sampai; ?></td>   
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['selama']; ?> Hari</td>   
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['nama_buku']; ?></td>
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center">Rp. <?= number_format($row['denda'], 0, ',', '.') ?></td>
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['telat']; ?> Hari</td>
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $tgl_pengembalian; ?></td>
                <td style="font-size: 9px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center">Rp. <?= number_format($row['total_denda'], 0, ',', '.') ?></td> 
            </tr>
            <?php 
                $nomor++; 
            } 
        ?> 
    </table>  

    <table align="right" style="margin-top: 20px;">
        <tr>
            <th style="font-size: 12px">Barabai, <?php echo tgl_indo(date('Y-m-d')); ?></th>
        </tr>
        <tr>
            <th style="font-size: 12px">Mengetahui <br>Kepala Sekolah</th>
        </tr>
        <tr><th>&nbsp;</th></tr>
        <tr><th>&nbsp;</th></tr>
        <tr><th>&nbsp;</th></tr> 
        <tr>
            <th align="center" style="font-size: 12px"><u><?php echo $meta['pimpinan'] ?></u></th>
        </tr>
    </table>
    <br />
</body>

<?php
$html = ob_get_contents();  
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen . ".pdf", 'I');
exit;
?>
