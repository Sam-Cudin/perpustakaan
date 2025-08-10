<?php
$id_kategori_buku = $_GET['id_kategori_buku'];
$sql = $con->query("SELECT * FROM kategori_buku WHERE id_kategori_buku='$id_kategori_buku'");
$row = mysqli_fetch_assoc($sql);
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Ubah Data Kategori Buku 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action=""> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Kategori Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="kategori_buku" value="<?= $row['kategori_buku']; ?>" required>
                        </div>
                    </div> 
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="ubah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=kategori_buku" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php 
                    if (isset($_POST['ubah'])) {
                        $kategori_buku = mysqli_real_escape_string($con, $_POST['kategori_buku']); 
                     
                        $query = "UPDATE kategori_buku SET kategori_buku='$kategori_buku' WHERE id_kategori_buku='$id_kategori_buku'";
                        if ($con->query($query) === TRUE) {
                            echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: 'Data berhasil diperbarui.',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '?page=kategori_buku';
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