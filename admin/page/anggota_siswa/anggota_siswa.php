    <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Anggota (Siswa) 
                    <a href="?page=anggota_siswa&aksi=tambah" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
              
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Tanggal Bergabung</th> 
                            <th>No. Telepon (WA)</th>  
                            <th>Status</th> 
                            <th>Foto</th> 
                            <th>QRCode</th>  
                             <th width="10" class="text-center">#</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM anggota_siswa ORDER BY nisn_siswa ASC"); 
                            while ($row = $ambil->fetch_assoc()) {
                                $nisn_siswa = $row['nisn_siswa'];
                                $qr_file = "assets/qrcode/$nisn_siswa.png"; // Path QR Code
                                $hari = getHari($row['tgl_siswa']);
                                $tgl = tgl_indo($row['tgl_siswa']);
                                ?>
                                <tr style="vertical-align: top;">
                                    <td class="text-center"><?= $nomor; ?></td>
                                    <td><?= $row['nisn_siswa']; ?></td>
                                    <td><?= $row['nama_siswa']; ?></td>
                                    <td><?= $row['kelas']; ?></td>
                                    <td><?= $hari; ?>, <?= $tgl; ?></td> 
                                    <td><?= $row['telp_siswa']; ?></td>  
                                    <td><?= $row['status_siswa']; ?></td>   
                                    <td>
                                        <a href="assets/gambar/siswa/<?= $row['foto_siswa']; ?>" target="_blank"> Lihat</a> 
                                    </td>  
                                    <td>
                                        <?php if (file_exists($qr_file)) { ?>
                                            <img src="<?= $qr_file; ?>" width="100">
                                        <?php } else { ?>
                                            <span style="color: red;">QR Code belum dibuat</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-warning btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ri-settings-5-line"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> 

                                                <?php if($row['status_siswa'] == 'Pending'){ ?> 
                                                    <a class="dropdown-item text-success" href="verifikasis.php?id_anggota_siswa=<?= $row['id_anggota_siswa'] ?>&nik_siswa=<?= $row['nik_siswa'] ?>&nama_siswa=<?= $row['nama_siswa'] ?>&telp_siswa=<?= $row['telp_siswa'] ?>&username_siswa=<?= $row['username_siswa'] ?>&password_siswa=<?= $row['password_siswa'] ?>&status_siswa=<?= $row['status_siswa'] ?>"><i class="ri-whatsapp-line"></i> Verifikasi (ACC)</a>

                                                    <a class="dropdown-item text-warning" href="verifikasits.php?id_anggota_siswa=<?= $row['id_anggota_siswa'] ?>&nik_siswa=<?= $row['nik_siswa'] ?>&nama_siswa=<?= $row['nama_siswa'] ?>&telp_siswa=<?= $row['telp_siswa'] ?>&username_siswa=<?= $row['username_siswa'] ?>&password_siswa=<?= $row['password_siswa'] ?>&status_siswa=<?= $row['status_siswa'] ?>"><i class="ri-whatsapp-line"></i> Verifikasi (Tolak)</a>
                                                <?php } ?> 

                                                <?php if($row['status_siswa'] == 'Aktif'){ ?> 
                                                    <a class="dropdown-item text-info" href="page/laporan/ka_siswa.php?id_anggota_siswa=<?= $row['id_anggota_siswa'] ?>" target="_blank"><i class="ri-whatsapp-line"></i> Cetak Kartu Anggota</a>
                                                <?php } ?>

                                                <a class="dropdown-item text-success" href="?page=anggota_siswa&aksi=ubah&id_anggota_siswa=<?= $row['id_anggota_siswa'] ?>"><i class="ri-edit-box-line"></i> Ubah</a>
                                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete(<?= $row['id_anggota_siswa']; ?>)"><i class="ri-delete-bin-5-line"></i> Hapus</a> 
                                            </div>
                                        </div> 
                                    </td> 
                                </tr>
                            <?php 
                            $nomor++; 
                            } 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div> 

<script>
    function confirmDelete(id_anggota_siswa) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda tidak bisa mengembalikan data yang telah dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "?page=anggota_siswa&aksi=hapus&id_anggota_siswa=" + id_anggota_siswa;
            }
        });
    }
</script> 