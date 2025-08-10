<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Transaksi Peminjaman Siswa
                    <a href="?page=pinjam" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
                </h4>
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Siswa</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Sisa Waktu</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Pengarang</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th width="10" class="text-center">Aksi Lain</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $nomor = 1;
                            $ambil = $con->query("SELECT * FROM pinjam_siswa ORDER BY id_pinjam_siswa DESC");

                            while ($row = $ambil->fetch_assoc()) {
                                $hari_pinjam = getHari($row['tgl_pinjam']);
                                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                                $hari_sampai = getHari($row['tgl_sampai']);
                                $tgl_sampai = tgl_indo($row['tgl_sampai']);

                                // Ambil data anggota peminjam
                                $sql_anggota = mysqli_query($con, "SELECT * FROM anggota_siswa WHERE id_anggota_siswa = '{$row['id_anggota_siswa']}'");
                                $data_anggota = mysqli_fetch_array($sql_anggota);

                                // Ambil semua detail buku yang dipinjam
                                $sql_buku = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa
                                    NATURAL JOIN buku
                                    NATURAL JOIN kategori_buku
                                    WHERE id_pinjam_siswa = '{$row['id_pinjam_siswa']}'");

                                $buku_list = [];
                                while ($data_buku = mysqli_fetch_assoc($sql_buku)) {
                                    $buku_list[] = [
                                        'id_buku' => $data_buku['id_buku'],
                                        'judul' => $data_buku['nm_book'],
                                        'kategori' => $data_buku['kategori_buku'],
                                        'pengarang' => $data_buku['pengarang_buku'],
                                        'qty' => $data_buku['qty']
                                    ];
                                }
                        ?>
                        <tr>
                            <td class="text-center"><?= $nomor; ?></td>
                            <td><?= $data_anggota['nama_siswa']; ?></td>
                            <td><?= $hari_pinjam; ?>, <?= $tgl_pinjam; ?></td>
                            <td><?= $hari_sampai; ?>, <?= $tgl_sampai; ?></td>

                            <td>
                                <?php if ($row['status_pinjam'] == 'Dipinjam'): ?>
                                    <span class="countdown fw-bold"
                                          data-tanggalsampai="<?= $row['tgl_sampai']; ?>"
                                          data-idpinjam="<?= $row['id_pinjam_siswa']; ?>">
                                        Memuat...
                                    </span> 
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php foreach ($buku_list as $buku) { echo htmlspecialchars($buku['judul']) . "<br>"; } ?>
                            </td>
                            <td>
                                <?php foreach ($buku_list as $buku) { echo htmlspecialchars($buku['kategori']) . "<br>"; } ?>
                            </td>
                            <td>
                                <?php foreach ($buku_list as $buku) { echo htmlspecialchars($buku['pengarang']) . "<br>"; } ?>
                            </td>
                            <td>
                                <?php foreach ($buku_list as $buku) { echo htmlspecialchars($buku['qty']) . " Buku<br>"; } ?>
                            </td>
                            <td><?= htmlspecialchars($row['status_pinjam']); ?></td>
                            <td class="text-center"> 

                                <a href="../admin/page/laporan/cetak_bukti_siswa.php?id_pinjam_siswa=<?= $row['id_pinjam_siswa']; ?>" target="_blank" title="Cetak Bukti">
                                     <span class="badge bg-info"><i class="ri-printer-line"></i> </span>  
                                </a> 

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
document.addEventListener('DOMContentLoaded', function() {
    function updateAllCountdowns() {
        const countdownElements = document.querySelectorAll('.countdown');
        const now = new Date().getTime();

        countdownElements.forEach(el => {
            const tglSampai = el.getAttribute('data-tanggalsampai');
            const idPinjam = el.getAttribute('data-idpinjam');
            if (!tglSampai || !idPinjam) return;

            const waLink = document.getElementById('wa-link-' + idPinjam);
            const countDownDate = new Date(tglSampai + "T23:59:59").getTime();
            const distance = countDownDate - now;

            if (distance < 0) {
                el.innerHTML = "<span class='badge bg-danger'>Waktu Habis</span>";
                if (waLink) waLink.style.display = 'inline-block';
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            el.innerHTML = `${days}h ${hours}j ${minutes}m ${seconds}d`;

            if (days <= 2) {
                if (waLink) waLink.style.display = 'inline-block';
            }
        });
    }

    setInterval(updateAllCountdowns, 1000);
    updateAllCountdowns();
});
</script>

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