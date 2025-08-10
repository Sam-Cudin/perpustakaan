<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA BUKU ---

// Ambil filter berdasarkan kategori buku jika ada
$id_kategori_filter = isset($_POST['id_kategori_buku']) && !empty($_POST['id_kategori_buku']) ? $_POST['id_kategori_buku'] : '';

// Query untuk data utama laporan stok buku
$sql_data = "SELECT b.*, k.kategori_buku
             FROM buku b
             JOIN kategori_buku k ON b.id_kategori_buku = k.id_kategori_buku";

// Query untuk informasi tambahan (Total Buku dan Nama Filter)
$nama_filter_aktif = '';
if ($id_kategori_filter) {
    $sql_data .= " WHERE b.id_kategori_buku = " . intval($id_kategori_filter);

    $q_nama_filter = $con->query("SELECT kategori_buku FROM kategori_buku WHERE id_kategori_buku = " . intval($id_kategori_filter));
    if($q_nama_filter->num_rows > 0){
        $nama_filter_aktif = $q_nama_filter->fetch_assoc()['kategori_buku'];
    }
}

// Urutkan berdasarkan stok kritis, lalu kategori, lalu judul buku
$sql_data .= " ORDER BY CASE WHEN b.stok_buku < 3 THEN 0 ELSE 1 END ASC, k.kategori_buku ASC, b.nama_buku ASC";
$ambil = $con->query($sql_data);

$total_buku_query = $con->query("SELECT COUNT(id_buku) as total FROM buku");
$total_buku = $total_buku_query->fetch_assoc()['total'];

?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Rekapitulasi Stok Buku</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Stok Buku</li>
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
                    <div class="row">
                        <div class="col-md-5">
                            <label for="id_kategori_buku" class="form-label">Berdasarkan Kategori Buku</label>
                            <select name="id_kategori_buku" id="id_kategori_buku" class="form-control">
                                <option value="">-- Tampilkan Semua Kategori --</option>
                                <?php
                                $ambil_kategori = $con->query("SELECT * FROM kategori_buku ORDER BY kategori_buku ASC");
                                while ($kategori = $ambil_kategori->fetch_assoc()) {
                                    $selected = ($kategori['id_kategori_buku'] == $id_kategori_filter) ? 'selected' : '';
                                    echo "<option value='{$kategori['id_kategori_buku']}' $selected>" . htmlspecialchars($kategori['kategori_buku']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-7 d-flex align-items-end">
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
                <h5 class="card-title mb-0"><i class="fas fa-table me-2"></i>Hasil Laporan</h5>
                <form action="page/laporan/cetak_stok_buku_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="id_kategori_buku" value="<?php echo htmlspecialchars($id_kategori_filter); ?>">
                    <button type="submit" class="btn btn-success"><i class="fas fa-print me-1"></i> Cetak Laporan PDF</button>
                </form>
            </div>
            <div class="card-body">

                <div class="alert alert-info bg-soft-info border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                    <div>
                        <div>Menampilkan <strong><?php echo $ambil->num_rows; ?></strong> dari total <strong><?php echo $total_buku; ?></strong> judul buku.</div>
                        <?php if ($nama_filter_aktif): ?>
                            <div class="mt-1">Filter aktif: <span class="badge bg-primary"><?= htmlspecialchars($nama_filter_aktif) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="datatable" class="table table-hover table-bordered table-striped dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Kategori Buku</th>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th class="text-center">Tahun</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1;
                            if ($ambil->num_rows > 0) {
                                while ($pecah = $ambil->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td class="text-center"><?php echo $nomor++; ?></td>
                                        <td><?php echo htmlspecialchars($pecah['kategori_buku']); ?></td>
                                        <td><?php echo htmlspecialchars($pecah['nama_buku']); ?></td>
                                        <td><?php echo htmlspecialchars($pecah['pengarang_buku']); ?></td>
                                        <td><?php echo htmlspecialchars($pecah['penerbit_buku']); ?></td>
                                        <td class="text-center"><?php echo htmlspecialchars($pecah['tahun_buku']); ?></td>
                                        <td class="text-center">
                                            <?php
                                            $stok = $pecah['stok_buku'];
                                            $badge_class = 'bg-success';
                                            if ($stok < 3) {
                                                $badge_class = 'bg-danger';
                                            } else if ($stok < 10) {
                                                $badge_class = 'bg-warning text-dark';
                                            }
                                            echo "<span class='badge {$badge_class} p-2'>{$stok}</span>";
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="7" class="text-center">Data tidak ditemukan. Silakan coba filter yang lain atau reset.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>