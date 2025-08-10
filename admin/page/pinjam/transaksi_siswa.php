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
                            <th>Sisa Waktu & Aksi Cepat</th>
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

                            // --- MODIFIKASI DIMULAI (1. PENGURUTAN PRIORITAS) ---
                            $ambil = $con->query("SELECT * FROM pinjam_siswa
                                ORDER BY
                                    CASE
                                        WHEN status_pinjam = 'Dipinjam' AND tgl_sampai <= CURDATE() + INTERVAL 2 DAY THEN 0
                                        ELSE 1
                                    END ASC,
                                    id_pinjam_siswa DESC");
                            // --- MODIFIKASI SELESAI ---


                            while ($row = $ambil->fetch_assoc()) {
                                $hari_pinjam = getHari($row['tgl_pinjam']);
                                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                                $hari_sampai = getHari($row['tgl_sampai']);
                                $tgl_sampai_formatted = tgl_indo($row['tgl_sampai']);

                                $sql_anggota = mysqli_query($con, "SELECT * FROM anggota_siswa WHERE id_anggota_siswa = '{$row['id_anggota_siswa']}'");
                                $data_anggota = mysqli_fetch_array($sql_anggota);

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

                                // --- MODIFIKASI DIMULAI (2. LOGIKA PEWARNAAN BARIS) ---
                                $kelas_prioritas = '';
                                if ($row['status_pinjam'] == 'Dipinjam') {
                                    $tgl_sampai_obj = new DateTime($row['tgl_sampai']);
                                    $hari_ini = new DateTime();
                                    $hari_ini->setTime(0, 0, 0);

                                    $selisih = $hari_ini->diff($tgl_sampai_obj)->days;

                                    if ($tgl_sampai_obj < $hari_ini || $selisih <= 2) {
                                        $kelas_prioritas = 'bg-danger';
                                    }
                                }
                                // --- MODIFIKASI SELESAI ---
                        ?>

                        <tr class="<?= $kelas_prioritas; ?>">
                            <td class="text-center"><?= $nomor++; ?></td>
                            <td><?= htmlspecialchars($data_anggota['nama_siswa']); ?></td>
                            <td><?= $tgl_pinjam; ?></td>
                            <td><?= $tgl_sampai_formatted; ?></td>
                            <td>
                                <?php if ($row['status_pinjam'] == 'Dipinjam'): ?>
                                    <span class="countdown fw-bold"
                                          data-tanggalsampai="<?= $row['tgl_sampai']; ?>"
                                          data-idpinjam="<?= $row['id_pinjam_siswa']; ?>">
                                        Memuat...
                                    </span>
                                    <br>
                                    <a href="ingatkan_siswa.php?id_pinjam_siswa=<?= $row['id_pinjam_siswa']; ?>"
                                       class="badge bg-success wa-reminder-link"
                                       id="wa-link-<?= $row['id_pinjam_siswa']; ?>"
                                       style="display:none; margin-top: 5px;"
                                       title="Ingatkan via Whatsapp">
                                        <i class="ri-whatsapp-line"></i> Ingatkan
                                    </a>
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
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <?php if ($row['status_pinjam'] == "Pending"): ?>
                                            <li>
                                                <a href="verifikasi_pinjam_siswa.php?id_pinjam_siswa=<?= $row['id_pinjam_siswa']; ?>" class="dropdown-item">
                                                    <i class="ri-check-line"></i> Verifikasi
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php if ($row['status_pinjam'] == "Dipinjam"): ?>
                                            <li>
                                                <a href="?page=pinjam&aksi=kembali_siswa&id_pinjam_siswa=<?= $row['id_pinjam_siswa']; ?>" class="dropdown-item">
                                                    <i class="ri-refresh-line"></i> Pengembalian
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li>
                                            <a href="page/laporan/cetak_bukti_siswa.php?id_pinjam_siswa=<?= $row['id_pinjam_siswa']; ?>" target="_blank" class="dropdown-item">
                                                <i class="ri-printer-line"></i> Cetak Bukti
                                            </a>
                                        </li>
                                    </ul>
                                </div>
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