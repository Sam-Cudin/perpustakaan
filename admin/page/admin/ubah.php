<?php
$id_admin = $_GET['id_admin'];
$sql = $con->query("SELECT * FROM admin WHERE id_admin='$id_admin'");
$row = mysqli_fetch_assoc($sql);
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Ubah Data Admin 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <input type="hidden" name="foto_lama" value="<?= $row['foto']; ?>">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama" value="<?= $row['nama']; ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Username</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="username" value="<?= $row['username']; ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Password</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="password" value="<?= $row['password']; ?>" required>
                                <div class="input-group-append">
                                    <button class="btn btn-warning" type="button" onclick="togglePassword()" data-toggle="tooltip" data-placement="top" title="Lihat password">
                                        <i id="toggleIcon" class="ri-eye-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Level</label>
                        <div class="col-sm-10">
                            <select name="level" class="form-control">
                                <option value="Admin" <?= ($row['level'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="Petugas" <?= ($row['level'] == 'Petugas') ? 'selected' : ''; ?>>Petugas</option>
                                <option value="Pimpinan" <?= ($row['level'] == 'Pimpinan') ? 'selected' : ''; ?>>Pimpinan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Status</label>
                        <div class="col-sm-10">
                            <select name="status" class="form-control">
                                <option value="Aktif" <?= ($row['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Non-Aktif" <?= ($row['status'] == 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Foto</label>
                        <div class="col-sm-10">
                            <img src="assets/gambar/admin/<?= $row['foto']; ?>" width="100"> <br>
                            <input type="file" class="form-control" name="foto">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="ubah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=admin" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php 
                    if (isset($_POST['ubah'])) {
                    $nama = mysqli_real_escape_string($con, $_POST['nama']);
                    $username = mysqli_real_escape_string($con, $_POST['username']);
                    $password = mysqli_real_escape_string($con, $_POST['password']); 
                    $level = mysqli_real_escape_string($con, $_POST['level']);
                    $status = mysqli_real_escape_string($con, $_POST['status']);
                    $foto = $_FILES['foto']['name'];
                 
                    if ($foto != '') { 
                        $result = $con->query("SELECT foto FROM admin WHERE id_admin='$id_admin'");
                        $data = $result->fetch_assoc();
                        if ($data['foto'] != '') {
                            unlink("assets/gambar/admin/" . $data['foto']);
                        }
                 
                        $foto_tmp = $_FILES['foto']['tmp_name'];
                        $foto_dir = "assets/gambar/admin/" . $foto;
                        move_uploaded_file($foto_tmp, $foto_dir);
                    } else { 
                        $foto = $_POST['foto_lama'];
                    }
                 
                        $query = "UPDATE admin SET nama='$nama', username='$username', password='$password', level='$level', status='$status', foto='$foto' WHERE id_admin='$id_admin'";
                        if ($con->query($query) === TRUE) {
                            echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: 'Data berhasil diperbarui.',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '?page=admin';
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

<script>
    function togglePassword() {
        var passwordField = document.getElementById("password");
        var toggleIcon = document.getElementById("toggleIcon");
        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.classList.remove("ti ti-eye");
            toggleIcon.classList.add("ti ti-eye-slash");
        } else {
            passwordField.type = "password";
            toggleIcon.classList.remove("ti ti-eye-slash");
            toggleIcon.classList.add("ti ti-eye");
        }
    }
</script>