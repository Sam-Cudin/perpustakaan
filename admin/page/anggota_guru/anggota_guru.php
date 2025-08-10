    <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Anggota (Guru) 
                    <a href="?page=anggota_guru&aksi=tambah" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
              
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tanggal</th> 
                            <th>No. Telepon (WA)</th> 
                            <th>Username</th>
                            <th>Status</th> 
                            <th>Foto</th> 
                            <th>QRCode</th>  
                             <th width="10" class="text-center">#</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM anggota_guru ORDER BY nik_guru ASC"); 
                            while ($row = $ambil->fetch_assoc()) {
                                $nik_guru = $row['nik_guru'];
                                $qr_file = "assets/qrcode/$nik_guru.png"; // Path QR Code
                                $hari = getHari($row['tgl_guru']);
                                $tgl = tgl_indo($row['tgl_guru']);
                                ?>
                                <tr style="vertical-align: top;">
                                    <td class="text-center"><?= $nomor; ?></td>
                                    <td><?= $row['nik_guru']; ?></td>
                                    <td><?= $row['nama_guru']; ?></td>
                                    <td><?= $hari; ?>, <?= $tgl; ?></td> 
                                    <td><?= $row['telp_guru']; ?></td> 
                                    <td><?= $row['username_guru']; ?></td> 
                                    <td><?= $row['status_guru']; ?></td>  
                                    <td>
                                        <a href="assets/gambar/guru/<?= $row['foto_guru']; ?>" target="_blank"> Lihat</a> 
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
                                                <?php if($row['status_guru'] == 'Pending'){ ?> 
                                                    <a class="dropdown-item text-success" href="verifikasi.php?id_anggota_guru=<?= $row['id_anggota_guru'] ?>&nik_guru=<?= $row['nik_guru'] ?>&nama_guru=<?= $row['nama_guru'] ?>&telp_guru=<?= $row['telp_guru'] ?>&username_guru=<?= $row['username_guru'] ?>&password_guru=<?= $row['password_guru'] ?>&status_guru=<?= $row['status_guru'] ?>"><i class="ri-whatsapp-line"></i> Verifikasi (ACC)</a>

                                                    <a class="dropdown-item text-warning" href="verifikasit.php?id_anggota_guru=<?= $row['id_anggota_guru'] ?>&nik_guru=<?= $row['nik_guru'] ?>&nama_guru=<?= $row['nama_guru'] ?>&telp_guru=<?= $row['telp_guru'] ?>&username_guru=<?= $row['username_guru'] ?>&password_guru=<?= $row['password_guru'] ?>&status_guru=<?= $row['status_guru'] ?>"><i class="ri-whatsapp-line"></i> Verifikasi (Tolak)</a>
                                                <?php } ?>
                                                <?php if($row['status_guru'] == 'Aktif'){ ?> 
                                                    <a class="dropdown-item text-info" href="page/laporan/ka_guru.php?id_anggota_guru=<?= $row['id_anggota_guru'] ?>" target="_blank"><i class="ri-whatsapp-line"></i> Cetak Kartu Anggota</a>
                                                <?php } ?>
                                                <a class="dropdown-item text-success" href="?page=anggota_guru&aksi=ubah&id_anggota_guru=<?= $row['id_anggota_guru'] ?>"><i class="ri-edit-box-line"></i> Ubah</a>
                                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete(<?= $row['id_anggota_guru']; ?>)"><i class="ri-delete-bin-5-line"></i> Hapus</a> 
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
    function confirmDelete(id_anggota_guru) {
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
                window.location.href = "?page=anggota_guru&aksi=hapus&id_anggota_guru=" + id_anggota_guru;
            }
        });
    }
</script> 