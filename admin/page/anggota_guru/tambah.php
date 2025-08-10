<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tambah Data Anggota (Guru) 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">NIK</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nik_guru" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_guru" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tanggal Bergabung</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_guru" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon (WA)</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="telp_guru" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Username</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="username_guru" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Password</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_guru" id="password_guru" required>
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
                            <input type="file" class="form-control" name="foto_guru" accept="image/*" required>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="tambah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=anggota_guru" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php 
                    require 'assets/phpqrcode/qrlib.php';    

                    if (isset($_POST['tambah'])) {
                        // Ambil data dari form dan lakukan sanitasi
                        $nik_guru = mysqli_real_escape_string($con, $_POST['nik_guru']);
                        $nama_guru = mysqli_real_escape_string($con, $_POST['nama_guru']);
                        $tgl_guru = mysqli_real_escape_string($con, $_POST['tgl_guru']);
                        $telp_guru = mysqli_real_escape_string($con, $_POST['telp_guru']);
                        $username_guru = mysqli_real_escape_string($con, $_POST['username_guru']);
                        $password_guru = mysqli_real_escape_string($con, $_POST['password_guru']); 

                        // Foto guru (jika ada)
                        $foto_guru = '';
                        if (!empty($_FILES['foto_guru']['name'])) {
                            $foto_baru = time() . '_' . $_FILES['foto_guru']['name'];
                            // Pindahkan file foto ke folder yang sesuai
                            move_uploaded_file($_FILES['foto_guru']['tmp_name'], "assets/gambar/guru/$foto_baru");
                            $foto_guru = $foto_baru;
                        }

                        // Query untuk memasukkan data guru
                        $query = "INSERT INTO anggota_guru (nik_guru, nama_guru, tgl_guru, telp_guru, username_guru, password_guru, foto_guru, status_guru) 
                                  VALUES ('$nik_guru', '$nama_guru', '$tgl_guru', '$telp_guru', '$username_guru', '$password_guru', '$foto_guru', 'Aktif')";

                        if ($con->query($query) === TRUE) {  
                            // Ambil ID guru yang baru saja dimasukkan
                            $id = $con->insert_id;

                            // Buat folder untuk QR Code jika belum ada
                            $qr_folder = 'assets/qrcode/';
                            if (!file_exists($qr_folder)) {
                                mkdir($qr_folder, 0777, true);
                            }

                            // Base URL untuk QR Code
                            $base_url = "localhost/syamsuddin/admin"; 
                            $qr_content = "$base_url/index.php?page=anggota_guru&aksi=detail_anggota_guru&id_anggota_guru=$id";

                            // Tentukan nama file QR Code
                            $qr_file = $qr_folder . $nik_guru . '.png';
                            // Buat QR Code
                            QRcode::png($qr_content, $qr_file, QR_ECLEVEL_L, 10, 2);

                            // Berhasil menyimpan data
                            echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: 'Data berhasil disimpan.',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '?page=anggota_guru';
                                        }
                                    });
                                  </script>";
                        } else {
                            // Gagal menyimpan data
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