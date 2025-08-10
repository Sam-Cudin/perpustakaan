<?php
$nama_dokumen = 'Laporan Transaksi Peminjaman Buku Siswa';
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

    <p align="center"><b>Laporan Transaksi Peminjaman Buku Siswa</b> <br> <small>Berdasarkan Periode <?php echo $tgl1 ?> s/d <?php echo $tgl2 ?></small></p>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">No.</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Siswa</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Tgl.Meminjam</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Tgl.Pengembalian</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Selama</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Buku</td>  
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Qty</td> 
            <td style="font-size: 10px; border: 1px solid #999; padding: 2px; font-weight: bold;" align="center">Status</td> 
        </tr>
        <?php 
            $nomor = 1; 
            $ambil = $con->query(" SELECT * FROM pinjam_siswa 
                                    INNER JOIN anggota_siswa ON pinjam_siswa.id_anggota_siswa = anggota_siswa.id_anggota_siswa 
                                    WHERE tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'
                                    ORDER BY id_pinjam_siswa DESC
                                ");

            while ($row = $ambil->fetch_assoc()) { 
                $hari_pinjam = getHari($row['tgl_pinjam']);
                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                $hari_sampai = getHari($row['tgl_sampai']);
                $tgl_sampai = tgl_indo($row['tgl_sampai']);

                

                // Ambil semua detail buku yang dipinjam dalam satu query
                $sql_buku = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa 
                    NATURAL JOIN buku 
                    NATURAL JOIN kategori_buku 
                    WHERE id_pinjam_siswa = '{$row['id_pinjam_siswa']}'");

                $buku_list = [];
                while ($data_buku = mysqli_fetch_assoc($sql_buku)) {
                    $buku_list[] = [
                        'id_buku' => $data_buku['id_buku'],
                        'judul' => $data_buku['nm_book'],
                        'kategori' => $data_buku['kategori_buku'],
                        'pengarang' => $data_buku['pengarang_buku'],
                        'qty' => $data_buku['qty']
                    ];
                }
            ?>
            <tr>
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $nomor; ?></td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['nama_siswa']; ?></td>
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $hari_pinjam; ?>, <?= $tgl_pinjam; ?></td> 
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $hari_sampai; ?>, <?= $tgl_sampai; ?></td> 
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['selama']; ?> Hari</td> 
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center">
                    <?php foreach ($buku_list as $buku) {
                        echo $buku['judul'] . "<br>";
                    } ?>
                </td>   
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center">
                    <?php foreach ($buku_list as $buku) {
                        echo $buku['qty'] . " Buku<br>";
                    } ?>
                </td> 
                <td style="font-size: 10px; border: 1px solid #999; padding: 2px; vertical-align: top;" align="center"><?= $row['status_pinjam']; ?></td>  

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
