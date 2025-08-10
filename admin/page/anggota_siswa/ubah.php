<?php
$id_anggota_siswa = $_GET['id_anggota_siswa'];
// Menggunakan prepared statement untuk keamanan yang lebih baik
$stmt = $con->prepare("SELECT * FROM anggota_siswa WHERE id_anggota_siswa=?");
$stmt->bind_param("i", $id_anggota_siswa);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Ubah Data Anggota (Siswa) 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action=""> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">NISN</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nisn_siswa" value="<?= $row['nisn_siswa'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_siswa" value="<?= $row['nama_siswa'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tanggal Bergabung</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_siswa" value="<?= $row['tgl_siswa'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon (WA)</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="telp_siswa" value="<?= $row['telp_siswa'] ?>" required>
                        </div>
                    </div> 

                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Kelas</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="kelas" required>
                                <?php $current_kelas = $row['kelas']; ?>
                                <option value="Kelas X A" <?= ($current_kelas == 'Kelas X A') ? 'selected' : ''; ?>>Kelas X A</option>
                                <option value="Kelas X B" <?= ($current_kelas == 'Kelas X B') ? 'selected' : ''; ?>>Kelas X B</option>
                                <option value="Kelas X C" <?= ($current_kelas == 'Kelas X C') ? 'selected' : ''; ?>>Kelas X C</option>
                                <option value="Kelas XI A" <?= ($current_kelas == 'Kelas XI A') ? 'selected' : ''; ?>>Kelas XI A</option>
                                <option value="Kelas XI B" <?= ($current_kelas == 'Kelas XI B') ? 'selected' : ''; ?>>Kelas XI B</option>
                                <option value="Kelas XI C" <?= ($current_kelas == 'Kelas XI C') ? 'selected' : ''; ?>>Kelas XI C</option>
                                <option value="Kelas XII A" <?= ($current_kelas == 'Kelas XII A') ? 'selected' : ''; ?>>Kelas XII A</option>
                                <option value="Kelas XII B" <?= ($current_kelas == 'Kelas XII B') ? 'selected' : ''; ?>>Kelas XII B</option>
                                <option value="Kelas XII C" <?= ($current_kelas == 'Kelas XII C') ? 'selected' : ''; ?>>Kelas XII C</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Password</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_siswa" id="password_siswa" value="<?= $row['password_siswa'] ?>" required>
                                <div class="input-group-append">
                                    <button class="btn btn-warning" type="button" onclick="togglePassword()" data-toggle="tooltip" data-placement="top" title="Lihat password">
                                        <i id="toggleIcon" class="ri-eye-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Foto Siswa</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="foto_siswa" accept="image/*">
                            <span class="text-danger">File saat ini : <?= $row['foto_siswa'] ?></span>
                        </div>
                    </div>  
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Status</label>
                        <div class="col-sm-10">
                            <select name="status_siswa" class="form-control">
                                <option value="Aktif" <?= ($row['status_siswa'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Tidak Aktif" <?= ($row['status_siswa'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="ubah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=anggota_siswa" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php
                    require 'assets/phpqrcode/qrlib.php'; 
                    if (isset($_POST['ubah'])) {  

                        $nisn_siswa = mysqli_real_escape_string($con, $_POST['nisn_siswa']);
                        $nama_siswa = mysqli_real_escape_string($con, $_POST['nama_siswa']);
                        $tgl_siswa = mysqli_real_escape_string($con, $_POST['tgl_siswa']);
                        $telp_siswa = mysqli_real_escape_string($con, $_POST['telp_siswa']); 
                        $password_siswa = mysqli_real_escape_string($con, $_POST['password_siswa']);
                        $status_siswa = mysqli_real_escape_string($con, $_POST['status_siswa']); 
                        
                        // ===== PERUBAHAN: Mengambil data 'kelas' dari form =====
                        $kelas = mysqli_real_escape_string($con, $_POST['kelas']);
                        
                        // Menyimpan nama file lama
                        $foto_siswa = $row['foto_siswa']; 
                        
                        // Cek apakah ada file gambar yang diupload
                        if (!empty($_FILES['foto_siswa']['name'])) {
                            $foto_lama = "assets/gambar/siswa/" . $foto_siswa;
                            if (file_exists($foto_lama) && $foto_siswa != "") unlink($foto_lama);
                            
                            $foto_baru = time() . '_' . $_FILES['foto_siswa']['name'];
                            move_uploaded_file($_FILES['foto_siswa']['tmp_name'], "assets/gambar/siswa/$foto_baru");
                            $foto_siswa = $foto_baru;
                        }
                        
                        // ===== PERUBAHAN: Menambahkan 'kelas' ke dalam query UPDATE =====
                        $query = "UPDATE anggota_siswa SET 
                                    nisn_siswa='$nisn_siswa', 
                                    nama_siswa='$nama_siswa', 
                                    tgl_siswa='$tgl_siswa', 
                                    telp_siswa='$telp_siswa', 
                                    kelas='$kelas', 
                                    password_siswa='$password_siswa', 
                                    foto_siswa='$foto_siswa', 
                                    status_siswa='$status_siswa' 
                                  WHERE id_anggota_siswa='$id_anggota_siswa'";

                        if ($con->query($query) === TRUE) { 
                            // ... (sisa kode sweet alert tidak perlu diubah, sudah benar) ...
                            echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: 'Data berhasil diperbarui.',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '?page=anggota_siswa';
                                        }
                                    });
                                </script>";
                        } else {
                             // ... (sisa kode sweet alert tidak perlu diubah, sudah benar) ...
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
        var passwordField = document.getElementById("password_siswa");
        var toggleIcon = document.getElementById("toggleIcon");
        // FIX: Tipe input password seharusnya "password"
        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.classList.remove("ri-eye-line");
            toggleIcon.classList.add("ri-eye-off-line");
        } else {
            passwordField.type = "password";
            toggleIcon.classList.remove("ri-eye-off-line");
            toggleIcon.classList.add("ri-eye-line");
        }
    }
</script>