<?php
$id_anggota_guru = $_GET['id_anggota_guru'];
$sql = $con->query("SELECT * FROM anggota_guru WHERE id_anggota_guru='$id_anggota_guru'");
$row = mysqli_fetch_assoc($sql);
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Ubah Data Anggota (Guru) 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action=""> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">NIK</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nik_guru" value="<?= $row['nik_guru'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_guru" value="<?= $row['nama_guru'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tanggal Bergabung</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_guru" value="<?= $row['tgl_guru'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon (WA)</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="telp_guru" value="<?= $row['telp_guru'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Username</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="username_guru" value="<?= $row['username_guru'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Password</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_guru" id="password_guru" value="<?= $row['password_guru'] ?>" required>
                                <div class="input-group-append">
                                    <button class="btn btn-warning" type="button" onclick="togglePassword()" data-toggle="tooltip" data-placement="top" title="Lihat password">
                                        <i id="toggleIcon" class="ri-eye-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Foto Guru</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="foto_guru" accept="image/*">
                            <span class="text-danger">File saat ini : <?= $row['foto_guru'] ?></span>
                        </div>
                    </div>  
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Status</label>
                        <div class="col-sm-10">
                            <select name="status_guru" class="form-control">
                                <option value="Aktif" <?= ($row['status_guru'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Tidak Aktif" <?= ($row['status_guru'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="ubah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=anggota_guru" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php

                    require 'assets/phpqrcode/qrlib.php'; 
                    if (isset($_POST['ubah'])) {  

                        $nik_guru = mysqli_real_escape_string($con, $_POST['nik_guru']);
                        $nama_guru = mysqli_real_escape_string($con, $_POST['nama_guru']);
                        $tgl_guru = mysqli_real_escape_string($con, $_POST['tgl_guru']);
                        $telp_guru = mysqli_real_escape_string($con, $_POST['telp_guru']);
                        $username_guru = mysqli_real_escape_string($con, $_POST['username_guru']);
                        $password_guru = mysqli_real_escape_string($con, $_POST['password_guru']);
                        $status_guru = mysqli_real_escape_string($con, $_POST['status_guru']); 
                        
                        // Menyimpan nama file lama
                        $foto_guru = $row['foto_guru']; 
                        
                        // Cek apakah ada file gambar yang diupload
                        if (!empty($_FILES['foto_guru']['name'])) {
                            $foto_lama = "assets/gambar/guru/" . $foto_guru;
                            if (file_exists($foto_lama)) unlink($foto_lama);
                            
                            $foto_baru = time() . '_' . $_FILES['foto_guru']['name'];
                            move_uploaded_file($_FILES['foto_guru']['tmp_name'], "assets/gambar/guru/$foto_baru");
                            $foto_guru = $foto_baru;
                        }
                         
                        
                        // Update database
                        $query = "UPDATE anggota_guru SET nik_guru='$nik_guru', nama_guru='$nama_guru', tgl_guru='$tgl_guru', telp_guru='$telp_guru', username_guru='$username_guru', password_guru='$password_guru', foto_guru='$foto_guru', status_guru='$status_guru' WHERE id_anggota_guru='$id_anggota_guru'";

                        if ($con->query($query) === TRUE) { 
                            $qr_folder = 'assets/qrcode/';
                            if (!file_exists($qr_folder)) {
                                mkdir($qr_folder, 0777, true);
                            }

                            $qr_file = $qr_folder . $nik_guru . '.png';
                            $qr_content = "NIK : $nik_guru\nNama : $nama_guru\nTanggal Bergabung : $tgl_guru\nNo Telepon (WA): $telp_guru";

                            QRcode::png($qr_content, $qr_file, QR_ECLEVEL_L, 10, 2);
 
                                echo "<script>
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil!',
                                            text: 'Data berhasil diperbarui.',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = '?page=anggota_guru';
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
        var passwordField = document.getElementById("password_guru");
        var toggleIcon = document.getElementById("toggleIcon");
        if (passwordField.type === "password_guru") {
            passwordField.type = "text";
            toggleIcon.classList.remove("ri-eye-line");
            toggleIcon.classList.add("ri-eye-off-line");
        } else {
            passwordField.type = "password_guru";
            toggleIcon.classList.remove("ri-eye-off-line");
            toggleIcon.classList.add("ri-eye-line");
        }
    }
</script>