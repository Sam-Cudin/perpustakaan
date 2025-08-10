<?php
$id_buku = $_GET['id_buku'];
$sql = $con->query("SELECT * FROM buku NATURAL JOIN rak NATURAL JOIN kategori_buku WHERE id_buku='$id_buku'");
$row = mysqli_fetch_assoc($sql);
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Baca Buku "<?= $row['nama_buku'] ?>" <br>
                    <code><?= $row['pengarang_buku'] ?> - <?= $row['penerbit_buku'] ?>, <?= $row['tahun_buku'] ?></code><br>
                    <code>Kategori : <?= $row['kategori_buku'] ?> - Lokasi : <?= $row['rak'] ?></code>
                </h4> 
                <br><br>

                <div class="card d-block shadow-lg">
                    <div class="card-body">  
                         <embed src="../admin/assets/file_pdf/<?= $row['link_buku'] ?>" type="application/pdf" width="100%" height="730px"/>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>   