<?php
$nama_dokumen = 'Laporan Buku Masuk';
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

    <p align="center"><b>Laporan Buku Masuk</b> <br> <small>Berdasarkan Periode <?php echo $tgl1 ?> s/d <?php echo $tgl2 ?></small></p>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">No.</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Donatur</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Tanggal Masuk</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Buku</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Kategori</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Jumlah Masuk</td>  
        </tr>

        <?php 
            $nomor = 1; 
            $ambil = $con->query("SELECT * FROM masuk NATURAL JOIN donatur NATURAL JOIN buku NATURAL JOIN kategori_buku WHERE tgl_masuk BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_masuk ASC"); 
            while ($row = $ambil->fetch_assoc()) {
                $tgl = tgl_indo($row['tgl_masuk']); ?>
                <tr>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $nomor; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['nama_donatur']; ?></td> 
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $tgl; ?></td> 
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['nama_buku']; ?></td> 
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['kategori_buku']; ?></td> 
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['qty_masuk']; ?> Buku</td>   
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
