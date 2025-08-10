    <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Buku 
                    <a href="?page=buku&aksi=tambah" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
              
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Rak</th> 
                            <th>Kategori</th> 
                            <th>Pengarang</th>
                            <th>Penerbit</th> 
                            <th>Tahun</th> 
                            <th>Halaman</th> 
                            <th>Stok</th>  
                            <th>Link</th> 
                            <th>QRCode</th>  
                             <th width="10" class="text-center">#</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM buku NATURAL JOIN rak NATURAL JOIN kategori_buku ORDER BY rak ASC"); 
                            while ($row = $ambil->fetch_assoc()) {
                                $kode_buku = $row['kode_buku'];
                                $qr_file = "assets/qrcode/$kode_buku.png"; // Path QR Code
                                ?>
                                <tr style="vertical-align: top;">
                                    <td class="text-center"><?= $nomor; ?></td>
                                    <td><?= $row['kode_buku']; ?></td>
                                    <td><?= $row['nama_buku']; ?></td>
                                    <td><?= $row['rak']; ?></td> 
                                    <td><?= $row['kategori_buku']; ?></td> 
                                    <td><?= $row['pengarang_buku']; ?></td> 
                                    <td><?= $row['penerbit_buku']; ?></td> 
                                    <td><?= $row['tahun_buku']; ?></td> 
                                    <td><?= $row['halaman_buku']; ?> Halaman</td> 
                                    <td><?= $row['stok_buku']; ?></td> 
                                    <td>
                                        <?php if (!empty($row['link_buku'])) { ?>
                                            <a href="?page=ebookdigital&aksi=baca&id_buku=<?= $row['id_buku']; ?>" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="ri-file-pdf-line"></i> Baca
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-danger">Tidak ada file</span>
                                        <?php } ?>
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
                                                <a class="dropdown-item text-success" href="?page=buku&aksi=ubah&id_buku=<?= $row['id_buku'] ?>"><i class="ri-edit-box-line"></i> Ubah</a>
                                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete(<?= $row['id_buku']; ?>)"><i class="ri-delete-bin-5-line"></i> Hapus</a> 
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
    function confirmDelete(id_buku) {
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
                window.location.href = "?page=buku&aksi=hapus&id_buku=" + id_buku;
            }
        });
    }
</script> 