<div id="buku_masuk_donatur" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="buku_masuk_donatur" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="buku_masuk_donatur">Laporan Buku Masuk <br> <small><code>Berdasarkan Donatur</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/buku_masuk_donatur.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <select class="form-control" name="nama_donatur" required>
                                    <option selected disabled>Pilih</option>
                                    <?php  
                                    $sql = mysqli_query($con, "SELECT * FROM donatur");
                                     
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo "<option value='$row[nama_donatur]'>$row[nama_donatur]</option>";
                                    }
                                    ?>
                                </select>
                                <label for="floatingInput">Nama Donatur</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="buku_masuk_periode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="buku_masuk_periode" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="buku_masuk_periode">Laporan Buku Masuk <br> <small><code>Berdasarkan Periode</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/buku_masuk_periode.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_awal" required="" type="date">
                                <label for="floatingInput">Dari Tanggal</label>
                            </div>

                            <br>

                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_akhir" required="" type="date">
                                <label for="floatingInput">Sampai Tanggal</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

<div id="pinjam_buku_guru_nama" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="pinjam_buku_guru_nama" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="pinjam_buku_guru_nama">Laporan Transaksi Peminjaman Buku Guru <br> <small><code>Berdasarkan Guru</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/pinjam_buku_guru_nama.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <select class="form-control" name="nama_guru" required>
                                    <option selected disabled>Pilih</option>
                                    <?php  
                                    $sql = mysqli_query($con, "SELECT * FROM anggota_guru");
                                     
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo "<option value='$row[nama_guru]'>$row[nama_guru]</option>";
                                    }
                                    ?>
                                </select>
                                <label for="floatingInput">Nama Guru</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="pinjam_buku_guru_periode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="pinjam_buku_guru_periode" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="pinjam_buku_guru_periode">Laporan Transaksi Peminjaman Buku Guru <br> <small><code>Berdasarkan Periode</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/pinjam_buku_guru_periode.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_awal" required="" type="date">
                                <label for="floatingInput">Dari Tanggal</label>
                            </div>

                            <br>

                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_akhir" required="" type="date">
                                <label for="floatingInput">Sampai Tanggal</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

<div id="kembali_buku_guru_nama" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="kembali_buku_guru_nama" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="kembali_buku_guru_nama">Laporan Transaksi Pengembalian Buku Guru <br> <small><code>Berdasarkan Guru</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/kembali_buku_guru_nama.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <select class="form-control" name="nama_guru" required>
                                    <option selected disabled>Pilih</option>
                                    <?php  
                                    $sql = mysqli_query($con, "SELECT * FROM anggota_guru");
                                     
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo "<option value='$row[nama_guru]'>$row[nama_guru]</option>";
                                    }
                                    ?>
                                </select>
                                <label for="floatingInput">Nama Guru</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="kembali_buku_guru_periode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="kembali_buku_guru_periode" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="kembali_buku_guru_periode">Laporan Transaksi Pengembalian Buku Guru <br> <small><code>Berdasarkan Periode</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/kembali_buku_guru_periode.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_awal" required="" type="date">
                                <label for="floatingInput">Dari Tanggal</label>
                            </div>

                            <br>

                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_akhir" required="" type="date">
                                <label for="floatingInput">Sampai Tanggal</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

<div id="pinjam_buku_siswa_nama" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="pinjam_buku_siswa_nama" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="pinjam_buku_siswa_nama">Laporan Transaksi Peminjaman Buku Siswa <br> <small><code>Berdasarkan Siswa</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/pinjam_buku_siswa_nama.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <select class="form-control" name="nama_siswa" required>
                                    <option selected disabled>Pilih</option>
                                    <?php  
                                    $sql = mysqli_query($con, "SELECT * FROM anggota_siswa");
                                     
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo "<option value='$row[nama_siswa]'>$row[nama_siswa]</option>";
                                    }
                                    ?>
                                </select>
                                <label for="floatingInput">Nama Siswa</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="pinjam_buku_siswa_periode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="pinjam_buku_siswa_periode" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="pinjam_buku_siswa_periode">Laporan Transaksi Peminjaman Buku Siswa <br> <small><code>Berdasarkan Periode</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/pinjam_buku_siswa_periode.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_awal" required="" type="date">
                                <label for="floatingInput">Dari Tanggal</label>
                            </div>

                            <br>

                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_akhir" required="" type="date">
                                <label for="floatingInput">Sampai Tanggal</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

<div id="kembali_buku_siswa_nama" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="kembali_buku_siswa_nama" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="kembali_buku_siswa_nama">Laporan Transaksi Pengembalian Buku Siswa <br> <small><code>Berdasarkan Siswa</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/kembali_buku_siswa_nama.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <select class="form-control" name="nama_siswa" required>
                                    <option selected disabled>Pilih</option>
                                    <?php  
                                    $sql = mysqli_query($con, "SELECT * FROM anggota_siswa");
                                     
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo "<option value='$row[nama_siswa]'>$row[nama_siswa]</option>";
                                    }
                                    ?>
                                </select>
                                <label for="floatingInput">Nama Siswa</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="kembali_buku_siswa_periode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="kembali_buku_siswa_periode" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="kembali_buku_siswa_periode">Laporan Transaksi Pengembalian Buku Siswa <br> <small><code>Berdasarkan Periode</code></small></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="page/laporan/kembali_buku_siswa_periode.php" target="_blank"> 
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-12">
                            
                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_awal" required="" type="date">
                                <label for="floatingInput">Dari Tanggal</label>
                            </div>

                            <br>

                            <div class="form-floating">
                                <input class="form-control" value="<?php echo date('Y-m-01'); ?>" name="tgl_akhir" required="" type="date">
                                <label for="floatingInput">Sampai Tanggal</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Tampilkan, Cetak</button>
                </div>
            </form> 
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 