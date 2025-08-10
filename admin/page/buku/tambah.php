<?php 
$today = date('ym');
$char = $today;
$query = mysqli_query($con, "SELECT max(kode_buku) as max_id FROM buku WHERE kode_buku LIKE '{$char}%' ORDER BY kode_buku DESC LIMIT 1");
$data = mysqli_fetch_assoc($query); 
$getId = $data['max_id']; 
$no = substr($getId, -4, 4); 
$no = (int) $no; 
$no += 1; 
$newId = $char . sprintf("%05s", $no); 
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tambah Data Buku 
                </h4> 
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Kode Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control bg-light" name="kode_buku" value="<?= $newId ?>" readonly required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Nama Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nama_buku" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Rak Buku</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_rak" required data-toggle="select2">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM rak ");
                                while ($kar = mysqli_fetch_array($sql))
                                {
                                    echo "<option value='$kar[id_rak]'>$kar[rak]</option>";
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
                                while ($kar = mysqli_fetch_array($sql))
                                {
                                    echo "<option value='$kar[id_kategori_buku]'>$kar[kategori_buku]</option>";
                                }
                                ?>
                            </select> 
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Pengarang Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="pengarang_buku" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Penerbit Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="penerbit_buku" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Tahun Buku</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="tahun_buku" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Jumlah Halaman</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="halaman_buku" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Stok Yang Tersedia</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="stok_buku" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Foto Buku</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="foto_buku" accept="image/*" required>
                        </div>
                    </div> 
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Link / FIle Buku (PDF)</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" name="link_buku" accept=".pdf" required>
                        </div>
                    </div> 
                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="tambah" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=buku" class="btn btn-danger btn-sm">Kembali</a> 
                        </div>
                    </div> 
                </form>
                <?php 
                    require 'assets/phpqrcode/qrlib.php';    

                    if (isset($_POST['tambah'])) {
                        $kode_buku = mysqli_real_escape_string($con, $_POST['kode_buku']);
                        $nama_buku = mysqli_real_escape_string($con, $_POST['nama_buku']);
                        $id_rak = mysqli_real_escape_string($con, $_POST['id_rak']);
                        $id_kategori_buku = mysqli_real_escape_string($con, $_POST['id_kategori_buku']);
                        $pengarang_buku = mysqli_real_escape_string($con, $_POST['pengarang_buku']);
                        $penerbit_buku = mysqli_real_escape_string($con, $_POST['penerbit_buku']);
                        $tahun_buku = mysqli_real_escape_string($con, $_POST['tahun_buku']);
                        $halaman_buku = mysqli_real_escape_string($con, $_POST['halaman_buku']);
                        $stok_buku = mysqli_real_escape_string($con, $_POST['stok_buku']);
 
                        $foto_buku = $_FILES['foto_buku']['name'];
                        $file_tmp_foto = $_FILES['foto_buku']['tmp_name'];
                        $ext_foto = pathinfo($foto_buku, PATHINFO_EXTENSION);
                        $foto_baru = $kode_buku . '.' . $ext_foto;
                        $folder_foto = 'assets/gambar/buku/' . $foto_baru;
                        move_uploaded_file($file_tmp_foto, $folder_foto);
 
                        $link_buku = $_FILES['link_buku']['name'];
                        $file_tmp_pdf = $_FILES['link_buku']['tmp_name'];
                        $ext_pdf = pathinfo($link_buku, PATHINFO_EXTENSION);
                        $pdf_baru = $kode_buku . '.' . $ext_pdf;
                        $folder_pdf = 'assets/file_pdf/' . $pdf_baru;
                        move_uploaded_file($file_tmp_pdf, $folder_pdf);
 
                        $query = "INSERT INTO buku (kode_buku, nama_buku, id_rak, id_kategori_buku, pengarang_buku, penerbit_buku, tahun_buku, halaman_buku, stok_buku, foto_buku, link_buku) 
                                  VALUES ('$kode_buku', '$nama_buku', '$id_rak', '$id_kategori_buku', '$pengarang_buku', '$penerbit_buku', '$tahun_buku', '$halaman_buku', '$stok_buku', '$foto_baru', '$pdf_baru')";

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
                                        text: 'Data berhasil disimpan.',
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