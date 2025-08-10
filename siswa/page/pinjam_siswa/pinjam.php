<?php 
$query = mysqli_query($con, "SELECT MAX(id_pinjam) AS max_id FROM pinjam");
$data = mysqli_fetch_assoc($query);
$id_pinjam = $data['max_id'] + 1; 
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
                                <a href="?page=pinjam&aksi=pinjam_guru&id_pinjam=<?= $id_pinjam ?>">
                                    <img src="assets/gambar/guru.png" width="100" height="100" alt=""> 
                                    <h4><br>Sebagai Guru</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=transaksi_guru">
                                    <img src="assets/gambar/tansaksi.png" width="100" height="100" alt=""> 
                                    <h4><br>Transaksi Pinjaman Buku (Guru)</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=pengembalian">
                                    <img src="assets/gambar/denda.png" width="100" height="100" alt=""> 
                                    <h4><br>Pengembalian Pinjaman Buku (Guru)</h4>
                                </a>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=pinjam_guru&id_pinjam=<?= $id_pinjam ?>">
                                    <img src="assets/gambar/siswa.png" width="100" height="100" alt=""> 
                                    <h4><br>Sebagai Siswa</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=transaksi_guru">
                                    <img src="assets/gambar/tansaksi.png" width="100" height="100" alt=""> 
                                    <h4><br>Transaksi Pinjaman Buku (Siswa)</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="?page=pinjam&aksi=pengembalian">
                                    <img src="assets/gambar/denda.png" width="100" height="100" alt=""> 
                                    <h4><br>Pengembalian Pinjaman Buku (Siswa)</h4>
                                </a>
                            </div>
                        </div>
                    </div>




                    <div class="col-xl-3 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="">
                                    <img src="assets/gambar/siswa.png" width="100" height="100" alt=""> 
                                    <h4><br>Sebagai Siswa</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-3 col-6">
                        <div class="card shadow-lg">
                            <div class="card-body text-center">
                                <a href="">
                                    <img src="assets/gambar/siswa.png" width="100" height="100" alt=""> 
                                    <h4><br>Sebagai Siswa</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div> 