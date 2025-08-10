<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tambah Data Buku Masuk 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Donatur</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_donatur" required data-toggle="select2">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM donatur ");
                                while ($kar = mysqli_fetch_array($sql))
                                {
                                    echo "<option value='$kar[id_donatur]'>$kar[nama_donatur]</option>";
                                }
                                ?>
                            </select> 
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Buku</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_buku" required data-toggle="select2">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM buku NATURAL JOIN kategori_buku ");
                                while ($kar = mysqli_fetch_array($sql))
                                {
                                    echo "<option value='$kar[id_buku]'>$kar[nama_buku], $kar[kategori_buku]</option>";
                                }
                                ?>
                            </select> 
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tanggal Masuk</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_masuk" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Jumlah Masuk</label>
                        <div class="col-sm-2">
                            <input type="number" class="form-control" name="qty_masuk" required>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="tambah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=masuk" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php
                    if (isset($_POST['tambah'])) {
                        $id_donatur = mysqli_real_escape_string($con, $_POST['id_donatur']); 
                        $id_buku = mysqli_real_escape_string($con, $_POST['id_buku']); 
                        $tgl_masuk = mysqli_real_escape_string($con, $_POST['tgl_masuk']); 
                        $qty_masuk = mysqli_real_escape_string($con, $_POST['qty_masuk']); 
 
                        $query = "INSERT INTO masuk (id_donatur, id_buku, tgl_masuk, qty_masuk) VALUES ('$id_donatur', '$id_buku', '$tgl_masuk', '$qty_masuk')";
 
                        if (mysqli_query($con, $query)) { 
                            $sql_ubah_stok = "UPDATE buku SET stok_buku = stok_buku + $qty_masuk WHERE id_buku = '$id_buku'";
                            $query_ubah_stok = mysqli_query($con, $sql_ubah_stok);
 
                            if ($query_ubah_stok) {
                                echo "<script>
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil!',
                                            text: 'Data berhasil disimpan.',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = '?page=masuk';
                                            }
                                        });
                                      </script>";
                            } else {
                                echo "<script>
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Gagal!',
                                            text: 'Stok tidak dapat diperbarui.',
                                            confirmButtonText: 'OK'
                                        });
                                      </script>";
                            }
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
                ?>

            </div>
        </div>
    </div>
</div>   