<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA ---

// Inisialisasi filter
$tanggal_mulai = isset($_POST['tanggal_mulai']) && !empty($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) && !empty($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');
$id_anggota_siswa_filter = isset($_POST['id_anggota_siswa']) ? $_POST['id_anggota_siswa'] : '';
$status_pinjam_filter = isset($_POST['status_pinjam']) ? $_POST['status_pinjam'] : '';

// Query dasar
$sql_data = "SELECT p.*, ag.nama_siswa, ag.kelas
             FROM pinjam_siswa p
             JOIN anggota_siswa ag ON p.id_anggota_siswa = ag.id_anggota_siswa
             WHERE p.tgl_pinjam BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";

// Tambahkan filter jika ada
$filter_info = "Periode: <strong>" . tgl_indo($tanggal_mulai) . "</strong> s/d <strong>" . tgl_indo($tanggal_akhir) . "</strong>";

if (!empty($id_anggota_siswa_filter)) {
    $sql_data .= " AND p.id_anggota_siswa = " . intval($id_anggota_siswa_filter);
    $siswa_q = $con->query("SELECT nama_siswa FROM anggota_siswa WHERE id_anggota_siswa=" . intval($id_anggota_siswa_filter));
    $nama_siswa = $siswa_q->fetch_assoc()['nama_siswa'];
    $filter_info .= ", Siswa: <strong>" . htmlspecialchars($nama_siswa) . "</strong>";
}

if (!empty($status_pinjam_filter)) {
    $sql_data .= " AND p.status_pinjam = '" . mysqli_real_escape_string($con, $status_pinjam_filter) . "'";
    $filter_info .= ", Status: <strong>" . htmlspecialchars($status_pinjam_filter) . "</strong>";
}

$sql_data .= " ORDER BY p.tgl_pinjam DESC";
$ambil = $con->query($sql_data);

?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Peminjaman Siswa</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="?">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Peminjaman Siswa</li>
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
                        <div class="col-md-3">
                            <label for="tanggal_mulai" class="form-label">Dari Tanggal</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= htmlspecialchars($tanggal_mulai) ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="tanggal_akhir" class="form-label">Sampai Tanggal</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir) ?>">
                        </div>
                        <div class="col-md-3">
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
                         <div class="col-md-3">
                            <label for="status_pinjam" class="form-label">Status</label>
                            <select name="status_pinjam" id="status_pinjam" class="form-control">
                                <option value="">-- Semua Status --</option>
                                <option value="Pending" <?= ($status_pinjam_filter == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="Dipinjam" <?= ($status_pinjam_filter == 'Dipinjam') ? 'selected' : ''; ?>>Dipinjam</option>
                                <option value="Dikembalikan" <?= ($status_pinjam_filter == 'Dikembalikan') ? 'selected' : ''; ?>>Dikembalikan</option>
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
                <h5 class="card-title mb-0"><i class="fas fa-table me-2"></i>Hasil Laporan Peminjaman Siswa</h5>
                <form action="page/laporan/cetak_peminjaman_siswa_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="tanggal_mulai" value="<?= htmlspecialchars($tanggal_mulai); ?>">
                    <input type="hidden" name="tanggal_akhir" value="<?= htmlspecialchars($tanggal_akhir); ?>">
                    <input type="hidden" name="id_anggota_siswa" value="<?= htmlspecialchars($id_anggota_siswa_filter); ?>">
                    <input type="hidden" name="status_pinjam" value="<?= htmlspecialchars($status_pinjam_filter); ?>">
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
                                <th>Tanggal Pinjam</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Buku yang Dipinjam</th>
                                <th>Tgl Jatuh Tempo</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1;
                            if ($ambil->num_rows > 0) {
                                while ($pecah = $ambil->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td class="text-center"><?= $nomor++; ?></td>
                                        <td><?= tgl_indo($pecah['tgl_pinjam']); ?></td>
                                        <td><?= htmlspecialchars($pecah['nama_siswa']); ?></td>
                                        <td><?= htmlspecialchars($pecah['kelas']); ?></td>
                                        <td>
                                            <?php
                                            $id_pinjam_saat_ini = $pecah['id_pinjam_siswa'];
                                            $sql_buku = $con->query("SELECT * FROM pinjam_detail_siswa WHERE id_pinjam_siswa = '$id_pinjam_saat_ini'");
                                            echo '<ul class="list-unstyled mb-0">';
                                            while ($buku = $sql_buku->fetch_assoc()) {
                                                echo '<li>' . htmlspecialchars($buku['nm_book']) . ' (<b>' . htmlspecialchars($buku['qty']) . '</b>)</li>';
                                            }
                                            echo '</ul>';
                                            ?>
                                        </td>
                                        <td><?= tgl_indo($pecah['tgl_sampai']); ?></td>
                                        <td class="text-center">
                                            <?php
                                                $status = $pecah['status_pinjam'];
                                                $badge_class = 'bg-secondary';
                                                if ($status == 'Pending') $badge_class = 'bg-warning text-dark';
                                                else if ($status == 'Dipinjam') $badge_class = 'bg-primary';
                                                else if ($status == 'Dikembalikan') $badge_class = 'bg-success';
                                                echo "<span class='badge {$badge_class}'>{$status}</span>";
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>