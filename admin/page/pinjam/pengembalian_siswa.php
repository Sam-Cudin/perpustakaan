<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Pengembalian Peminjaman Siswa
                </h4>
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Siswa</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Seharusnya Kembali</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Buku yang Dikembalikan</th>
                            <th>Keterlambatan</th>
                            <th>Total Denda</th>
                            <th width="10" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $nomor = 1;
                            // Query utama untuk mengambil satu baris per transaksi pengembalian, diurutkan berdasarkan tanggal pengembalian terbaru
                            $ambil = $con->query("SELECT
                                                    ps.id_pinjam_siswa,
                                                    ass.nama_siswa,
                                                    ps.tgl_pinjam,
                                                    ps.tgl_sampai,
                                                    ks.tgl_pengembalian,
                                                    ks.telat,
                                                    ks.total_denda
                                                  FROM kembali_siswa ks
                                                  JOIN pinjam_siswa ps ON ks.id_pinjam_siswa = ps.id_pinjam_siswa
                                                  JOIN anggota_siswa ass ON ps.id_anggota_siswa = ass.id_anggota_siswa
                                                  GROUP BY ks.id_pinjam_siswa
                                                  ORDER BY ks.tgl_pengembalian DESC");

                            while ($row = $ambil->fetch_assoc()) {
                                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                                $tgl_sampai = tgl_indo($row['tgl_sampai']);
                                $tgl_pengembalian = tgl_indo($row['tgl_pengembalian']);
                        ?>
                        <tr>
                            <td class="text-center"><?= $nomor++; ?></td>
                            <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
                            <td><?= $tgl_pinjam; ?></td>
                            <td><?= $tgl_sampai; ?></td>
                            <td><?= $tgl_pengembalian; ?></td>
                            <td>
                                <?php
                                    // Query kedua untuk mengambil daftar buku berdasarkan id_pinjam_siswa dari loop pertama
                                    $id_pinjam_siswa_saat_ini = $row['id_pinjam_siswa'];
                                    $sql_buku = $con->query("SELECT b.nama_buku, ks.jumlah
                                                              FROM kembali_siswa ks
                                                              JOIN buku b ON ks.id_buku = b.id_buku
                                                              WHERE ks.id_pinjam_siswa = '$id_pinjam_siswa_saat_ini'");
                                    
                                    // Menampilkan daftar buku
                                    echo '<ul class="list-unstyled mb-0">';
                                    while ($buku = $sql_buku->fetch_assoc()) {
                                        echo '<li>' . htmlspecialchars($buku['nama_buku']) . ' (' . htmlspecialchars($buku['jumlah']) . ')</li>';
                                    }
                                    echo '</ul>';
                                ?>
                            </td>
                            <td><?= htmlspecialchars($row['telat']); ?> Hari</td>
                            <td>Rp. <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <a href="page/laporan/cetak_bukti_siswa.php?id_pinjam_siswa=<?= $row['id_pinjam_siswa']; ?>" target="_blank" class="btn btn-info btn-sm" title="Cetak Bukti">
                                    <i class="ri-printer-line"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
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