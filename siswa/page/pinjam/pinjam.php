
<?php 
$query = mysqli_query($con, "SELECT MAX(id_pinjam_siswa) AS max_id FROM pinjam_siswa");
$data = mysqli_fetch_assoc($query);
$id_pinjam_siswa = $data['max_id'] + 1; 
?> 


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Pinjam Buku 
                </h4> 
                <br><br>
                <div class="row"> 


                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=pinjam_siswa&id_pinjam_siswa=<?= $id_pinjam_siswa ?>">
                                    <img src="../admin/assets/gambar/siswa.png" width="100" height="100" alt=""> 
                                    <h4><br>Sebagai Siswa</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=transaksi_siswa">
                                    <img src="../admin/assets/gambar/tansaksi.png" width="100" height="100" alt=""> 
                                    <h4><br>Transaksi Pinjaman Buku (Siswa)</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=pengembalian_siswa">
                                    <img src="../admin/assets/gambar/denda.png" width="100" height="100" alt=""> 
                                    <h4><br>Pengembalian Pinjaman Buku (Siswa)</h4>
                                </a>
                            </div>
                        </div>
                    </div> 
                </div>
                
            </div>
        </div>
    </div>
</div> 