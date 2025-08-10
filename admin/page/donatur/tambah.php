<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tambah Data Donatur 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Donatur</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_donatur" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="telp_donatur" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Alamat</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="alamat_donatur" required>
                        </div>
                    </div> 
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="tambah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=donatur" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php
                    if (isset($_POST['tambah'])) {
                        $nama_donatur = mysqli_real_escape_string($con, $_POST['nama_donatur']); 
                        $telp_donatur = mysqli_real_escape_string($con, $_POST['telp_donatur']); 
                        $alamat_donatur = mysqli_real_escape_string($con, $_POST['alamat_donatur']); 
 
                        $cek_query = "SELECT COUNT(*) AS jumlah FROM donatur WHERE nama_donatur = '$nama_donatur'";
                        $cek_result = $con->query($cek_query);
                        $cek_data = $cek_result->fetch_assoc();

                        if ($cek_data['jumlah'] > 0) { 
                            echo "<script>
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Peringatan!',
                                        text: 'Data sudah terdaftar.',
                                        confirmButtonText: 'OK'
                                    });
                                  </script>";
                        } else { 
                            $query = "INSERT INTO donatur (nama_donatur,telp_donatur,alamat_donatur) VALUES ('$nama_donatur','$telp_donatur','$alamat_donatur')";
                            
                            if ($con->query($query) === TRUE) {
                                echo "<script>
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil!',
                                            text: 'Data berhasil disimpan.',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = '?page=donatur';
                                            }
                                        });
                                      </script>";
                            } else {
                                echo "<script>
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Gagal!',
                                            text: 'Terjadi kesalahan saat menyimpan data.',
                                            confirmButtonText: 'OK'
                                        });
                                      </script>";
                            }
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>   