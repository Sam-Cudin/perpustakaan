<?php
$nama_dokumen = 'Kartu Keanggotaan';
define('_MPDF_PATH', 'mpdf/');
include(_MPDF_PATH . "mpdf.php");
$mpdf = new mPDF('utf-8', [125, 200]);
ob_start();
include "../../inc/koneksi.php";
include "../../inc/tanggal.php"; 

$id_anggota_siswa = $_GET['id_anggota_siswa']; 
$sql = $con->query("SELECT * FROM anggota_siswa WHERE id_anggota_siswa='$id_anggota_siswa'");
$row = mysqli_fetch_assoc($sql);
$nik_siswa = $row['nik_siswa'];
$qr_file = "../../assets/qrcode/$nik_siswa.png"; 
$hari = getHari($row['tgl_siswa']); 
$tgl_siswa = tgl_indo($row['tgl_siswa']); 

?>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <title><?php echo $meta['instansi'] ?></title>
    <link rel="icon" type="image/png" href="../../assets/images/<?= $meta['logo'] ?>">
    <link rel="icon" href="../../assets/images/<?= $meta['logo'] ?>"> 
    <style>
        .horizontal_center
        {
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
                    <p style="font-size: 12px; text-transform: uppercase; line-height: 100px;"><b><?php echo $meta['instansi'] ?></b></p> 
                    <p style="font-size: 7px;">
                        Alamat : <?php echo $meta['alamat'] ?> <br>
                        Email : <?php echo $meta['email'] ?> | Telp : <?php echo $meta['telp'] ?>
                    </p>
                </td> 
            </tr>
        </table>

        <div class="horizontal_center"></div>

        <p align="center" style="font-size: 12px;"><b><u>KARTU KEANGGOTAAN</u> <br> <small>PERPUSTAKAAN SMA NEGERI 2 BARABAI</small></b></p> 

        <table class="table table-sm table-hover table-borderless">
            <tr>  
                <td>NISN</td>
                <td>: <?php echo $row['nisn_siswa'] ?></td>
                <td rowspan="5" width="20%" class="text-center">
                    <img src="<?= $qr_file; ?>" width="100">
                </td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: <?php echo $row['nama_siswa'] ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>: <?php echo $row['kelas'] ?></td>
            </tr>
            <tr>
                <td>Tanggal Bergabung</td>
                <td>: <?php echo $tgl_siswa ?></td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>: <?php echo $row['telp_siswa'] ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: <?php echo $row['status_siswa'] ?></td>
            </tr> 
        </table>

        
        
        

         

        <div class="horizontal_center"></div>

    </div>
</body>

<?php
$html = ob_get_contents();  
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen . ".pdf", 'I');
exit;
?>
