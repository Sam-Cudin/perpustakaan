<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Transaksi Peminjaman Guru
                    <a href="?page=pinjam" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Guru</th> 
                            <th>Tanggal Meminjam</th> 
                            <th>Tanggal Pengembalian</th> 
                            <th>Sisa Waktu & Aksi Cepat</th> 
                            <th>Buku</th> 
                            <th>Kategori</th> 
                            <th>Pengarang</th> 
                            <th>Qty</th> 
                            <th>Status</th> 
                            <th width="10" class="text-center">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM pinjam ORDER BY id_pinjam DESC"); 

                            while ($row = $ambil->fetch_assoc()) { 
                                $hari_pinjam = getHari($row['tgl_pinjam']);
                                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                                $hari_sampai = getHari($row['tgl_sampai']);
                                $tgl_sampai = tgl_indo($row['tgl_sampai']);

                                // Ambil data anggota peminjam
                                $sql_anggota = mysqli_query($con, "SELECT * FROM anggota_guru WHERE id_anggota_guru = '{$row['id_anggota_guru']}'");
                                $data_anggota = mysqli_fetch_array($sql_anggota);

                                // Ambil semua detail buku yang dipinjam
                                $sql_buku = mysqli_query($con, "SELECT * FROM pinjam_detail 
                                    NATURAL JOIN buku 
                                    NATURAL JOIN kategori_buku 
                                    WHERE id_pinjam = '{$row['id_pinjam']}'");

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
                            <td><?= $data_anggota['nama_guru']; ?></td>
                            <td><?= $hari_pinjam; ?>, <?= $tgl_pinjam; ?></td> 
                            <td><?= $hari_sampai; ?>, <?= $tgl_sampai; ?></td> 
                            
                            <td>
                                <?php if ($row['status_pinjam'] == 'Dipinjam'): ?>
                                    <span class="countdown fw-bold" 
                                          data-tanggalsampai="<?= $row['tgl_sampai']; ?>" 
                                          data-idpinjam="<?= $row['id_pinjam']; ?>">
                                        Memuat...
                                    </span> 
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php foreach ($buku_list as $buku) { echo $buku['judul'] . "<br>"; } ?>
                            </td> 
                            <td>
                                <?php foreach ($buku_list as $buku) { echo $buku['kategori'] . "<br>"; } ?>
                            </td> 
                            <td>
                                <?php foreach ($buku_list as $buku) { echo $buku['pengarang'] . "<br>"; } ?>
                            </td> 
                            <td>
                                <?php foreach ($buku_list as $buku) { echo $buku['qty'] . " Buku<br>"; } ?>
                            </td> 
                            <td><?= $row['status_pinjam']; ?></td> 
                            <td class="text-center"> 

                                <a href="../admin/page/laporan/cetak_bukti.php?id_pinjam=<?= $row['id_pinjam']; ?>" target="_blank" title="Cetak Bukti">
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
    // Fungsi untuk mengupdate semua countdown di tabel
    function updateAllCountdowns() {
        const countdownElements = document.querySelectorAll('.countdown');
        const now = new Date().getTime();

        countdownElements.forEach(el => {
            const tglSampai = el.getAttribute('data-tanggalsampai');
            const idPinjam = el.getAttribute('data-idpinjam');
            if (!tglSampai || !idPinjam) return;

            const waLink = document.getElementById('wa-link-' + idPinjam);
            // Atur waktu target ke akhir hari (23:59:59)
            const countDownDate = new Date(tglSampai + "T23:59:59").getTime();
            const distance = countDownDate - now;

            // Jika waktu sudah habis
            if (distance < 0) {
                el.innerHTML = "<span class='badge bg-danger'>Waktu Habis</span>";
                if (waLink) waLink.style.display = 'inline-block'; // Tetap tampilkan link jika terlewat
                return;
            }

            // Kalkulasi sisa waktu
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Format tampilan countdown
            el.innerHTML = `${days}h ${hours}j ${minutes}m ${seconds}d`;
            
            // Tampilkan link WA jika sisa waktu <= 2 hari
            if (days <= 2) {
                if (waLink) waLink.style.display = 'inline-block';
            }
        });
    }

    // Jalankan fungsi update setiap 1 detik
    setInterval(updateAllCountdowns, 1000);

    // Panggil fungsi sekali saat halaman pertama kali dimuat
    updateAllCountdowns();
});
</script>

<script>
    // Script untuk konfirmasi hapus (jika ada)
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