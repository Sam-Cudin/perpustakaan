<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA ---

// Inisialisasi filter
$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');
$limit_filter = isset($_POST['limit']) && is_numeric($_POST['limit']) ? intval($_POST['limit']) : 10;

// Query untuk mengagregasi data peminjaman per siswa
$sql_data = "SELECT
                ags.nama_siswa,
                ags.nisn_siswa,
                ags.kelas,
                COUNT(DISTINCT ps.id_pinjam_siswa) as jumlah_transaksi,
                SUM(pds.qty) as total_buku_dipinjam
             FROM anggota_siswa ags
             JOIN pinjam_siswa ps ON ags.id_anggota_siswa = ps.id_anggota_siswa
             JOIN pinjam_detail_siswa pds ON ps.id_pinjam_siswa = pds.id_pinjam_siswa
             WHERE ps.tgl_pinjam BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
             GROUP BY
                ags.id_anggota_siswa, ags.nama_siswa, ags.nisn_siswa
             ORDER BY
                total_buku_dipinjam DESC
             LIMIT " . $limit_filter;

$ambil = $con->query($sql_data);

$filter_info = "Menampilkan <strong>Top {$limit_filter}</strong> peminjam teraktif dari periode <strong>" . tgl_indo($tanggal_mulai) . "</strong> s/d <strong>" . tgl_indo($tanggal_akhir) . "</strong>";
?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Peminjam Siswa Teraktif</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="?">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Siswa Sering Pinjam</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-filter me-2"></i>Filter Laporan</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="tanggal_mulai" class="form-label">Dari Tanggal Pinjam</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= htmlspecialchars($tanggal_mulai) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal_akhir" class="form-label">Sampai Tanggal Pinjam</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir) ?>">
                        </div>
                         <div class="col-md-4">
                            <label for="limit" class="form-label">Tampilkan</label>
                            <select name="limit" id="limit" class="form-control">
                                <option value="10" <?= ($limit_filter == 10) ? 'selected' : '' ?>>Top 10</option>
                                <option value="20" <?= ($limit_filter == 20) ? 'selected' : '' ?>>Top 20</option>
                                <option value="50" <?= ($limit_filter == 50) ? 'selected' : '' ?>>Top 50</option>
                            </select>
                        </div>
                    </div>
                     <div class="row mt-3">
                        <div class="col-md-12">
                             <button type="submit" class="btn btn-primary me-2"><i class="fas fa-search me-1"></i> Tampilkan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i>Hasil Laporan Peminjam Siswa Teraktif</h5>
                <form action="page/laporan/cetak_top_peminjam_siswa_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="tanggal_mulai" value="<?= htmlspecialchars($tanggal_mulai); ?>">
                    <input type="hidden" name="tanggal_akhir" value="<?= htmlspecialchars($tanggal_akhir); ?>">
                    <input type="hidden" name="limit" value="<?= htmlspecialchars($limit_filter); ?>">
                    <button type="submit" class="btn btn-success"><i class="fas fa-print me-1"></i> Cetak Laporan PDF</button>
                </form>
            </div>
            <div class="card-body">
                <div class="alert alert-info bg-soft-info border-0" role="alert">
                   <?= $filter_info ?>.
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Peringkat</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Kelas</th>
                                <th class="text-center">Jumlah Transaksi</th>
                                <th class="text-center">Total Buku Dipinjam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1;
                            if ($ambil->num_rows > 0) {
                                while ($pecah = $ambil->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $nomor++; ?></td>
                                        <td><?= htmlspecialchars($pecah['nama_siswa']); ?></td>
                                        <td><?= htmlspecialchars($pecah['nisn_siswa']); ?></td>
                                        <td><?= htmlspecialchars($pecah['kelas']); ?></td>
                                        <td class="text-center"><?= number_format($pecah['jumlah_transaksi']); ?> kali</td>
                                        <td class="text-center fw-bold"><?= number_format($pecah['total_buku_dipinjam']); ?> buku</td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center">Data peminjaman tidak ditemukan pada periode ini.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>