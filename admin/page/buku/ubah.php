<?php
$id_buku = $_GET['id_buku'];
$sql = $con->query("SELECT * FROM buku WHERE id_buku='$id_buku'");
$row = mysqli_fetch_assoc($sql);
?> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Ubah Data Buku 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Kode Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control bg-light" name="kode_buku" value="<?= $row['kode_buku'] ?>" readonly required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_buku" value="<?= $row['nama_buku'] ?>"  required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Rak Buku</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_rak" required data-toggle="select2">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM rak ");
                                while ($pend = mysqli_fetch_array($sql)) {
                                    $selected = ($pend['id_rak'] == $row['id_rak']) ? 'selected' : '';
                                    echo "<option value='$pend[id_rak]' $selected>$pend[rak]</option>";
                                }
                                ?>
                            </select> 
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Kategori Buku</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_kategori_buku" required data-toggle="select2">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM kategori_buku ");
                                while ($pend = mysqli_fetch_array($sql)) {
                                    $selected = ($pend['id_kategori_buku'] == $row['id_kategori_buku']) ? 'selected' : '';
                                    echo "<option value='$pend[id_kategori_buku]' $selected>$pend[kategori_buku]</option>";
                                }
                                ?>
                            </select> 
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Pengarang Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="pengarang_buku" value="<?= $row['pengarang_buku'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Penerbit Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="penerbit_buku" value="<?= $row['penerbit_buku'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tahun Buku</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="tahun_buku" value="<?= $row['tahun_buku'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Jumlah Halaman</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="halaman_buku" value="<?= $row['halaman_buku'] ?>" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Stok Yang Tersedia</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="stok_buku" value="<?= $row['stok_buku'] ?>" required>
                        </div>
                    </div>  
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Foto Buku</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="foto_buku" accept="image/*">
                            <span class="text-danger">File saat ini : <?= $row['foto_buku'] ?></span>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Link / FIle Buku (PDF)</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="link_buku" accept=".pdf">
                            <span class="text-danger">File saat ini : <?= $row['link_buku'] ?></span>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="ubah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=buku" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php

                    require 'assets/phpqrcode/qrlib.php'; 
                    if (isset($_POST['ubah'])) {  

                        $kode_buku = mysqli_real_escape_string($con, $_POST['kode_buku']);
                        $nama_buku = mysqli_real_escape_string($con, $_POST['nama_buku']);
                        $id_rak = mysqli_real_escape_string($con, $_POST['id_rak']);
                        $id_kategori_buku = mysqli_real_escape_string($con, $_POST['id_kategori_buku']);
                        $pengarang_buku = mysqli_real_escape_string($con, $_POST['pengarang_buku']);
                        $penerbit_buku = mysqli_real_escape_string($con, $_POST['penerbit_buku']);
                        $tahun_buku = mysqli_real_escape_string($con, $_POST['tahun_buku']);
                        $halaman_buku = mysqli_real_escape_string($con, $_POST['halaman_buku']);
                        $stok_buku = mysqli_real_escape_string($con, $_POST['stok_buku']);
                        
                        // Menyimpan nama file lama
                        $foto_buku = $row['foto_buku'];
                        $link_buku = $row['link_buku'];
                        
                        // Cek apakah ada file gambar yang diupload
                        if (!empty($_FILES['foto_buku']['name'])) {
                            $foto_lama = "assets/gambar/buku/" . $foto_buku;
                            if (file_exists($foto_lama)) unlink($foto_lama);
                            
                            $foto_baru = time() . '_' . $_FILES['foto_buku']['name'];
                            move_uploaded_file($_FILES['foto_buku']['tmp_name'], "assets/gambar/buku/$foto_baru");
                            $foto_buku = $foto_baru;
                        }
                        
                        // Cek apakah ada file PDF yang diupload
                        if (!empty($_FILES['link_buku']['name'])) {
                            $file_lama = "assets/file_pdf/" . $link_buku;
                            if (file_exists($file_lama)) unlink($file_lama);
                            
                            $file_baru = time() . '_' . $_FILES['link_buku']['name'];
                            move_uploaded_file($_FILES['link_buku']['tmp_name'], "assets/file_pdf/$file_baru");
                            $link_buku = $file_baru;
                        } 
                        
                        // Update database
                        $query = "UPDATE buku SET kode_buku='$kode_buku', nama_buku='$nama_buku', id_rak='$id_rak', id_kategori_buku='$id_kategori_buku',
                                                  pengarang_buku='$pengarang_buku', penerbit_buku='$penerbit_buku', tahun_buku='$tahun_buku', halaman_buku='$halaman_buku', stok_buku='$stok_buku', foto_buku='$foto_buku', link_buku='$link_buku' WHERE id_buku='$id_buku'";

                        if ($con->query($query) === TRUE) { 
                            $qr_folder = 'assets/qrcode/';
                            if (!file_exists($qr_folder)) {
                                mkdir($qr_folder, 0777, true);
                            }

                            $qr_file = $qr_folder . $kode_buku . '.png';
                            $qr_content = "Kode Buku: $kode_buku\nNama Buku: $nama_buku\nPengarang: $pengarang_buku\nPenerbit: $penerbit_buku\nTahun: $tahun_buku\nJumlah Halaman: $halaman_buku Halaman\nStok yang tersedia: $stok_buku Buku";

                            QRcode::png($qr_content, $qr_file, QR_ECLEVEL_L, 10, 2);
 
                                echo "<script>
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil!',
                                            text: 'Data berhasil diperbarui.',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = '?page=buku';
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