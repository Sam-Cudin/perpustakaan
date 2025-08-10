<?php
$nama_dokumen = 'Laporan Buku';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', 'A4');
ob_start();
include "../../inc/koneksi.php";
include "../../inc/tanggal.php";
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

    <p align="center"><b>Laporan Buku</b></p>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">No.</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Kode</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Nama</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Kategori Buku</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Pengarang</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Penerbit</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Tahun</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Halaman</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;">Stok</td>  
        </tr>

        <?php 
            $nomor = 1; 
            $ambil = $con->query("SELECT * FROM buku NATURAL JOIN kategori_buku ORDER BY nama_buku ASC"); 
            while ($row = $ambil->fetch_assoc()) {
                $tgl = tgl_indo($row['tgl_siswa']); ?>
                <tr>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $nomor; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['kode_buku']; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['nama_buku']; ?></td>
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['kategori_buku']; ?></td>  
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['pengarang_buku']; ?></td>  
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['penerbit_buku']; ?></td>  
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['tahun_buku']; ?></td>  
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['halaman_buku']; ?> Hal</td>  
                    <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;"><?= $row['stok_buku']; ?> Buku</td>    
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
