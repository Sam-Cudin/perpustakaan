<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA ---

// Inisialisasi filter
$tanggal_mulai = isset($_POST['tanggal_mulai']) && !empty($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) && !empty($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');
$id_anggota_siswa_filter = isset($_POST['id_anggota_siswa']) ? $_POST['id_anggota_siswa'] : '';

// Query dasar
$sql_data = "SELECT
                k.tgl_pengembalian,
                k.telat,
                k.total_denda,
                p.id_pinjam_siswa,
                p.tgl_pinjam,
                p.tgl_sampai,
                ag.nama_siswa
             FROM kembali_siswa k
             JOIN pinjam_siswa p ON k.id_pinjam_siswa = p.id_pinjam_siswa
             JOIN anggota_siswa ag ON p.id_anggota_siswa = ag.id_anggota_siswa
             WHERE k.tgl_pengembalian BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";

// Tambahkan filter jika ada
$filter_info = "Periode: <strong>" . tgl_indo($tanggal_mulai) . "</strong> s/d <strong>" . tgl_indo($tanggal_akhir) . "</strong>";
if (!empty($id_anggota_siswa_filter)) {
    $sql_data .= " AND p.id_anggota_siswa = " . intval($id_anggota_siswa_filter);
    $siswa_q = $con->query("SELECT nama_siswa FROM anggota_siswa WHERE id_anggota_siswa=" . intval($id_anggota_siswa_filter));
    $nama_siswa = $siswa_q->fetch_assoc()['nama_siswa'];
    $filter_info .= ", Siswa: <strong>" . htmlspecialchars($nama_siswa) . "</strong>";
}

// Mengelompokkan berdasarkan transaksi peminjaman
$sql_data .= " GROUP BY k.id_pinjam_siswa ORDER BY k.tgl_pengembalian DESC";
$ambil = $con->query($sql_data);

?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Pengembalian Siswa</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="?">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Pengembalian Siswa</li>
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
                            <label for="tanggal_mulai" class="form-label">Dari Tanggal Pengembalian</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= htmlspecialchars($tanggal_mulai) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal_akhir" class="form-label">Sampai Tanggal Pengembalian</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="id_anggota_siswa" class="form-label">Nama Siswa</label>
                            <select name="id_anggota_siswa" id="id_anggota_siswa" class="form-control">
                                <option value="">-- Semua Siswa --</option>
                                <?php
                                $siswa_list = $con->query("SELECT * FROM anggota_siswa ORDER BY nama_siswa ASC");
                                while ($siswa = $siswa_list->fetch_assoc()) {
                                    $selected = ($siswa['id_anggota_siswa'] == $id_anggota_siswa_filter) ? 'selected' : '';
                                    echo "<option value='{$siswa['id_anggota_siswa']}' $selected>" . htmlspecialchars($siswa['nama_siswa']) . "</option>";
                                }
                                ?>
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
                <h5 class="card-title mb-0"><i class="fas fa-table me-2"></i>Hasil Laporan Pengembalian Siswa</h5>
                <form action="page/laporan/cetak_pengembalian_siswa_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="tanggal_mulai" value="<?= htmlspecialchars($tanggal_mulai); ?>">
                    <input type="hidden" name="tanggal_akhir" value="<?= htmlspecialchars($tanggal_akhir); ?>">
                    <input type="hidden" name="id_anggota_siswa" value="<?= htmlspecialchars($id_anggota_siswa_filter); ?>">
                    <button type="submit" class="btn btn-success"><i class="fas fa-print me-1"></i> Cetak Laporan PDF</button>
                </form>
            </div>
            <div class="card-body">
                <div class="alert alert-info bg-soft-info border-0" role="alert">
                   Menampilkan laporan dengan filter: <?= $filter_info ?>.
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Tanggal Kembali</th>
                                <th>Nama Siswa</th>
                                <th>Buku yang Dikembalikan</th>
                                <th>Jatuh Tempo</th>
                                <th class="text-center">Telat</th>
                                <th>Total Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1;
                            $total_seluruh_denda = 0;
                            if ($ambil->num_rows > 0) {
                                while ($pecah = $ambil->fetch_assoc()) {
                                    $total_seluruh_denda += $pecah['total_denda'];
                            ?>
                                    <tr>
                                        <td class="text-center"><?= $nomor++; ?></td>
                                        <td><?= tgl_indo($pecah['tgl_pengembalian']); ?></td>
                                        <td><?= htmlspecialchars($pecah['nama_siswa']); ?></td>
                                        <td>
                                            <?php
                                            $id_pinjam_saat_ini = $pecah['id_pinjam_siswa'];
                                            $sql_buku = $con->query("SELECT b.nama_buku, k.jumlah FROM kembali_siswa k JOIN buku b ON k.id_buku = b.id_buku WHERE k.id_pinjam_siswa = '$id_pinjam_saat_ini'");
                                            echo '<ul class="list-unstyled mb-0">';
                                            while ($buku = $sql_buku->fetch_assoc()) {
                                                echo '<li>' . htmlspecialchars($buku['nama_buku']) . ' (<b>' . htmlspecialchars($buku['jumlah']) . '</b>)</li>';
                                            }
                                            echo '</ul>';
                                            ?>
                                        </td>
                                        <td><?= tgl_indo($pecah['tgl_sampai']); ?></td>
                                        <td class="text-center"><?= htmlspecialchars($pecah['telat']); ?> hari</td>
                                        <td>Rp. <?= number_format($pecah['total_denda'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="6" class="text-end">Total Pendapatan Denda:</th>
                                <th class="fw-bold">Rp. <?= number_format($total_seluruh_denda, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>