<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tambah Data Anggota (Siswa) 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">NISN</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nisn_siswa" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_siswa" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tanggal Bergabung</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_siswa" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon (WA)</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="telp_siswa" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Password</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_siswa" id="password_siswa" required>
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
                            <input type="file" class="form-control" name="foto_siswa" accept="image/*" required>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="tambah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=anggota_siswa" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php 
                    require 'assets/phpqrcode/qrlib.php';    

                    if (isset($_POST['tambah'])) {
                        $nisn_siswa = mysqli_real_escape_string($con, $_POST['nisn_siswa']);
                        $nama_siswa = mysqli_real_escape_string($con, $_POST['nama_siswa']);
                        $tgl_siswa = mysqli_real_escape_string($con, $_POST['tgl_siswa']);
                        $telp_siswa = mysqli_real_escape_string($con, $_POST['telp_siswa']); 
                        $password_siswa = mysqli_real_escape_string($con, $_POST['password_siswa']); 
 
                        // Cek apakah ada file gambar yang diupload
                        if (!empty($_FILES['foto_siswa']['name'])) {
                            $foto_lama = "assets/gambar/siswa/" . $foto_siswa;
                            if (file_exists($foto_lama)) unlink($foto_lama);
                            
                            $foto_baru = time() . '_' . $_FILES['foto_siswa']['name'];
                            move_uploaded_file($_FILES['foto_siswa']['tmp_name'], "assets/gambar/siswa/$foto_baru");
                            $foto_siswa = $foto_baru;
                        }
 
                        $query = "INSERT INTO anggota_siswa (nisn_siswa, nama_siswa, tgl_siswa, telp_siswa, password_siswa, foto_siswa, status_siswa) VALUES ('$nisn_siswa', '$nama_siswa', '$tgl_siswa', '$telp_siswa', '$password_siswa', '$foto_siswa', 'Pending')";

                        if ($con->query($query) === TRUE) { 
                            $qr_folder = 'assets/qrcode/';
                            if (!file_exists($qr_folder)) {
                                mkdir($qr_folder, 0777, true);
                            }

                            $qr_file = $qr_folder . $nisn_siswa . '.png';
                            $qr_content = "NISN: $nisn_siswa\nNama: $nama_siswa\nTanggal Bergabung: $tgl_siswa\nNo Telepon (WA): $telp_siswa";

                            QRcode::png($qr_content, $qr_file, QR_ECLEVEL_L, 10, 2);

                            echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: 'Data berhasil disimpan.',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '?page=anggota_siswa';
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
                ?>
            </div>
        </div>
    </div>
</div>   

<script>
    function togglePassword() {
        var passwordField = document.getElementById("password_siswa");
        var toggleIcon = document.getElementById("toggleIcon");
        if (passwordField.type === "password_siswa") {
            passwordField.type = "text";
            toggleIcon.classList.remove("ri-eye-line");
            toggleIcon.classList.add("ri-eye-off-line");
        } else {
            passwordField.type = "password_siswa";
            toggleIcon.classList.remove("ri-eye-off-line");
            toggleIcon.classList.add("ri-eye-line");
        }
    }
</script>