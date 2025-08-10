<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA ---

// Inisialisasi filter
$id_kategori_filter = isset($_POST['id_kategori_buku']) && !empty($_POST['id_kategori_buku']) ? $_POST['id_kategori_buku'] : '';
$limit_filter = isset($_POST['limit']) && is_numeric($_POST['limit']) ? intval($_POST['limit']) : 10;

// Query untuk menggabungkan data peminjaman guru dan siswa, lalu mengagregasinya
$sql_data = "
    SELECT
        b.nama_buku,
        b.pengarang_buku,
        k.kategori_buku,
        SUM(peminjaman.jumlah_dipinjam) as total_dipinjam
    FROM
        (
            (SELECT id_buku, qty as jumlah_dipinjam FROM pinjam_detail)
            UNION ALL
            (SELECT id_buku, qty as jumlah_dipinjam FROM pinjam_detail_siswa)
        ) AS peminjaman
    JOIN buku b ON peminjaman.id_buku = b.id_buku
    JOIN kategori_buku k ON b.id_kategori_buku = k.id_kategori_buku
";

// Tambahkan filter jika ada
$filter_info = "Menampilkan <strong>Top {$limit_filter}</strong> buku terpopuler";
if (!empty($id_kategori_filter)) {
    $sql_data .= " WHERE b.id_kategori_buku = " . intval($id_kategori_filter);
    $kategori_q = $con->query("SELECT kategori_buku FROM kategori_buku WHERE id_kategori_buku=" . intval($id_kategori_filter));
    $nama_kategori = $kategori_q->fetch_assoc()['kategori_buku'];
    $filter_info .= " dari kategori <strong>" . htmlspecialchars($nama_kategori) . "</strong>";
}

$sql_data .= "
    GROUP BY
        peminjaman.id_buku, b.nama_buku, b.pengarang_buku, k.kategori_buku
    ORDER BY
        total_dipinjam DESC
    LIMIT " . $limit_filter;

$ambil = $con->query($sql_data);

?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Trend Buku Terpopuler</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="?">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Trend Buku</li>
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
                        <div class="col-md-5">
                            <label for="id_kategori_buku" class="form-label">Berdasarkan Kategori Buku</label>
                            <select name="id_kategori_buku" id="id_kategori_buku" class="form-control">
                                <option value="">-- Semua Kategori --</option>
                                <?php
                                $kategori_list = $con->query("SELECT * FROM kategori_buku ORDER BY kategori_buku ASC");
                                while ($kategori = $kategori_list->fetch_assoc()) {
                                    $selected = ($kategori['id_kategori_buku'] == $id_kategori_filter) ? 'selected' : '';
                                    echo "<option value='{$kategori['id_kategori_buku']}' $selected>" . htmlspecialchars($kategori['kategori_buku']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="limit" class="form-label">Tampilkan</label>
                            <select name="limit" id="limit" class="form-control">
                                <option value="10" <?= ($limit_filter == 10) ? 'selected' : '' ?>>Top 10</option>
                                <option value="20" <?= ($limit_filter == 20) ? 'selected' : '' ?>>Top 20</option>
                                <option value="50" <?= ($limit_filter == 50) ? 'selected' : '' ?>>Top 50</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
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
                <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>Hasil Laporan Trend Buku</h5>
                <form action="page/laporan/cetak_trend_buku_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="id_kategori_buku" value="<?= htmlspecialchars($id_kategori_filter); ?>">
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
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Pengarang</th>
                                <th class="text-center">Total Dipinjam</th>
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
                                        <td><?= htmlspecialchars($pecah['nama_buku']); ?></td>
                                        <td><?= htmlspecialchars($pecah['kategori_buku']); ?></td>
                                        <td><?= htmlspecialchars($pecah['pengarang_buku']); ?></td>
                                        <td class="text-center fw-bold"><?= number_format($pecah['total_dipinjam']); ?> kali</td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center">Data peminjaman tidak ditemukan.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>