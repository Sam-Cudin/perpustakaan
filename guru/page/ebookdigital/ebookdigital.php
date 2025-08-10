<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Ebook Digital  
                </h4> 
                <hr><br>

                <div class="row"> 
                    <?php  
                    $ambil = $con->query("SELECT * FROM buku NATURAL JOIN rak NATURAL JOIN kategori_buku ORDER BY rak ASC"); 
                    while ($row = $ambil->fetch_assoc()) {
                        // $tgl = tgl_indo($row['tgl']); ?>
                        <div class="col-md-3">
                            <div class="card d-block shadow-lg">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $row['nama_buku'] ?></h5>
                                    <h6 class="card-subtitle text-muted"><?= $row['pengarang_buku'] ?> - <?= $row['penerbit_buku'] ?>, <?= $row['tahun_buku'] ?></h6>
                                </div>
                                <img class="img-fluid" src="../admin/assets/gambar/buku/<?= $row['foto_buku'] ?>" style="width: 100%; height: 370px;" alt="Card image cap">
                                <div class="card-body">
                                    <p class="card-text">
                                         <span class="badge bg-info">Kategori : <?= $row['kategori_buku'] ?></span>
                                         <span class="badge bg-info">Lokasi : <?= $row['rak'] ?></span>
                                    </p>  
                                    <a href="?page=ebookdigital&aksi=detail&id_buku=<?= $row['id_buku'] ?>" class="btn btn-sm btn-secondary">Detail Buku</a>
                                    <a href="?page=ebookdigital&aksi=baca&id_buku=<?= $row['id_buku'] ?>" class="btn btn-sm btn-success float-end">Baca Buku</a>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div><!-- end col -->
                    <?php } ?>
                </div> 
            </div>
        </div>
    </div>
</div>  