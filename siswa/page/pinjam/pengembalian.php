<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Pengembalian Peminjaman Guru 
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Guru</th> 
                            <th>Tanggal Meminjam</th> 
                            <th>Tanggal Pengembalian</th> 
                            <th>Selama</th> 
                            <th>Buku</th>
                            <th>Denda</th> 
                            <th>Telat</th> 
                            <th>Tanggal Dikembalikan</th> 
                            <th>Total Denda</th> 
                            <th width="10" class="text-center">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM kembali 
                                                            JOIN buku ON buku.id_buku=kembali.id_buku 
                                                            JOIN pinjam ON pinjam.id_pinjam=kembali.id_pinjam 
                                                            JOIN anggota_guru ON anggota_guru.id_anggota_guru=pinjam.id_anggota_guru ORDER BY kembali.id_kembali DESC"); 

                            while ($row = $ambil->fetch_assoc()) { 
                                $hari_pinjam = getHari($row['tgl_pinjam']);
                                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                                $hari_sampai = getHari($row['tgl_sampai']);
                                $tgl_sampai = tgl_indo($row['tgl_sampai']);
                                $hari_pengembalian = getHari($row['tgl_pengembalian']);
                                $tgl_pengembalian = tgl_indo($row['tgl_pengembalian']); 

                            ?>
                            <tr>
                                <td class="text-center"><?= $nomor; ?></td>
                                <td><?= $row['nama_guru']; ?></td>   
                                <td><?= $tgl_pinjam; ?></td>   
                                <td><?= $tgl_sampai; ?></td>   
                                <td><?= $row['selama']; ?> Hari</td>   
                                <td><?= $row['nama_buku']; ?></td>
                                <td>Rp. <?= number_format($row['denda'], 0, ',', '.') ?></td>
                                <td><?= $row['telat']; ?> Hari</td>
                                <td><?= $tgl_pengembalian; ?></td>
                                <td>Rp. <?= number_format($row['total_denda'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-warning btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ri-settings-5-line"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> 
                                            <a href="page/laporan/cetak_bukti.php?id_pinjam=<?= $row['id_pinjam']; ?>" target="_blank" class="dropdown-item text-primary">
                                                <i class="ri-printer-line"></i> Cetak Bukti
                                            </a> 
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
    function confirmDelete(id_rak) {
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
                window.location.href = "?page=rak&aksi=hapus&id_rak=" + id_rak;
            }
        });
    }
</script> 