<?php
$id_donatur = $_GET['id_donatur'];
$sql = $con->query("SELECT * FROM donatur WHERE id_donatur='$id_donatur'");
$row = mysqli_fetch_assoc($sql);
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Ubah Data Donatur
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">  
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Donatur</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_donatur" value="<?= $row['nama_donatur']; ?>" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="telp_donatur" value="<?= $row['telp_donatur']; ?>" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Alamat</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="alamat_donatur" value="<?= $row['alamat_donatur']; ?>" required>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="ubah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=donatur" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php 
                    if (isset($_POST['ubah'])) {
                        $nama_donatur = mysqli_real_escape_string($con, $_POST['nama_donatur']); 
                        $telp_donatur = mysqli_real_escape_string($con, $_POST['telp_donatur']); 
                        $alamat_donatur = mysqli_real_escape_string($con, $_POST['alamat_donatur']); 
                     
                        $query = "UPDATE donatur SET nama_donatur='$nama_donatur',telp_donatur='$telp_donatur',alamat_donatur='$alamat_donatur' WHERE id_donatur='$id_donatur'";
                        if ($con->query($query) === TRUE) {
                            echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: 'Data berhasil diperbarui.',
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
                                        text: 'Terjadi kesalahan saat memperbarui data.',
                                        confirmButtonText: 'OK'
                                    });
                                  </script>";
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>   