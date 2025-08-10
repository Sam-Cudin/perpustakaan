<?php 
$id_meta = $_GET['id_meta'];
$ambil  = $con->query("SELECT * FROM meta WHERE id_meta ='$_GET[id_meta]'");
$row  = $ambil->fetch_assoc();    ?>  

<div class="row">
    <div class="col-2"></div>
    <div class="col-8">
        <div class="card">
            <div class="card-header border-bottom border-dashed d-flex align-items-center">
                <h4 class="header-title">Pengaturan</h4>
            </div>

            <div class="card-body table-responsive">
                <a href="?page=pengaturan&aksi=ubah&id_meta=<?= $row['id_meta'] ?>" class="btn btn-success btn-sm text-end mb-2"> Ubah Data</a>
                <table class="table table-sm table-hover table-borderless">
                    <tr> 
                        <td rowspan="7" width="20%" class="text-center">
                            <img src="assets/gambar/<?php echo $row['logo'] ?>" alt="Logo" class="img-fluid" width="100">
                        </td>
                        <td width="12%">Instansi</td>
                        <td>: <?php echo $row['instansi'] ?></td>
                    </tr>
                    <tr>
                        <td>Nomor Telepon</td>
                        <td>: <?php echo $row['telp'] ?></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>: <?php echo $row['email'] ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>: <?php echo $row['alamat'] ?></td>
                    </tr>
                    <tr>
                        <td>Kepala Sekolah</td>
                        <td>: <?php echo $row['pimpinan'] ?></td>
                    </tr>
                    <tr>
                        <td>Singkatan</td>
                        <td>: <?php echo $row['singkat'] ?></td>
                    </tr> 
                </table>

            </div>
        </div>
    </div>
    <div class="col-2"></div>
</div>