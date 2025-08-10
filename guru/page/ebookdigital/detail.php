<?php
$id_buku = $_GET['id_buku'];
$sql = $con->query("SELECT * FROM buku NATURAL JOIN rak NATURAL JOIN kategori_buku WHERE id_buku='$id_buku'");
$row = mysqli_fetch_assoc($sql);
$kode_buku = $row['kode_buku'];
$qr_file = "../admin/assets/qrcode/$kode_buku.png"; // Path QR Code
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Detail Buku "<?= $row['nama_buku'] ?>" <br>
                    <code><?= $row['pengarang_buku'] ?> - <?= $row['penerbit_buku'] ?>, <?= $row['tahun_buku'] ?></code><br>
                    <code>Kategori : <?= $row['kategori_buku'] ?> - Lokasi : <?= $row['rak'] ?></code>
                </h4> 
                <br><br>

                <div class="card d-block shadow-lg">
                    <div class="card-body">  
                        <table class="table table-borderless table-striped table-hover">
                            <tr>
                                <th width="15%">Kode Buku</th>
                                <th><?php echo $row['kode_buku'] ?></th>
                                <th rowspan="10">
                                    <img src="../admin/assets/gambar/buku/<?php echo $row['foto_buku'] ?>" class="img-fluid" width="350px" height="400px" style="vertical-align: middle; text-align: center;" >
                                </th>
                            </tr>
                            <tr>
                                <th width="15%">Nama Buku</th>
                                <th><?php echo $row['nama_buku'] ?></th>
                            </tr>
                            <tr>
                                <th width="15%">Rak Buku (Posisi)</th>
                                <th><?php echo $row['rak'] ?></th>
                            </tr>
                            <tr>
                                <th width="15%">Kategori Buku</th>
                                <th><?php echo $row['kategori_buku'] ?></th>
                            </tr>
                            <tr>
                                <th width="15%">Pengarang</th>
                                <th><?php echo $row['pengarang_buku'] ?></th>
                            </tr>  
                            <tr>
                                <th width="15%">Penerbit</th>
                                <th><?php echo $row['penerbit_buku'] ?></th>
                            </tr> 
                            <tr>
                                <th width="15%">Tahun</th>
                                <th><?php echo $row['tahun_buku'] ?></th>
                            </tr> 
                            <tr>
                                <th width="15%">Jumlah Halaman</th>
                                <th><?php echo $row['halaman_buku'] ?> Halaman</th>
                            </tr> 
                            <tr>
                                <th width="15%">Stok Yang Tersedia</th>
                                <th><?php echo $row['stok_buku'] ?> Buku</th>
                            </tr> 
                            <tr style="vertical-align: top;">
                                <th>QR Code</th>
                                <th>
                                    <?php if (file_exists($qr_file)) { ?>
                                        <img src="<?= $qr_file; ?>" width="100">
                                    <?php } else { ?>
                                        <span style="color: red;">QR Code belum dibuat</span>
                                    <?php } ?>
                                </th>
                            </tr>
                        </table>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>    