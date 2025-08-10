<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA ---

// Ambil filter tanggal jika ada, jika tidak, set default tahun ini
$tanggal_mulai = isset($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-01-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-12-31');

// Query untuk mengagregasi data donasi
$sql_data = "SELECT
                d.nama_donatur,
                COUNT(m.id_masuk) as jumlah_transaksi,
                SUM(m.qty_masuk) as total_buku
             FROM donatur d
             JOIN masuk m ON d.id_donatur = m.id_donatur
             WHERE m.tgl_masuk BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
             GROUP BY d.id_donatur, d.nama_donatur
             ORDER BY total_buku DESC";

$ambil = $con->query($sql_data);

?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Donatur Teraktif</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="?">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Donasi Buku</li>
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
                <form  method="POST">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="tanggal_mulai" class="form-label">Dari Tanggal</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= htmlspecialchars($tanggal_mulai) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal_akhir" class="form-label">Sampai Tanggal</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir) ?>">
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
                <h5 class="card-title mb-0"><i class="fas fa-table me-2"></i>Hasil Laporan Donatur Teraktif</h5>
                <form action="page/laporan/cetak_donasi_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="tanggal_mulai" value="<?php echo htmlspecialchars($tanggal_mulai); ?>">
                    <input type="hidden" name="tanggal_akhir" value="<?php echo htmlspecialchars($tanggal_akhir); ?>">
                    <button type="submit" class="btn btn-success"><i class="fas fa-print me-1"></i> Cetak Laporan PDF</button>
                </form>
            </div>
            <div class="card-body">

                <div class="alert alert-info bg-soft-info border-0 d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                    <div>
                        Menampilkan laporan donatur teraktif dari tanggal <strong><?= tgl_indo($tanggal_mulai) ?></strong> sampai <strong><?= tgl_indo($tanggal_akhir) ?></strong>.
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="datatable" class="table table-hover table-bordered table-striped dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center">Peringkat</th>
                                <th>Nama Donatur</th>
                                <th class="text-center">Jumlah Transaksi Donasi</th>
                                <th class="text-center">Total Buku Didonasikan</th>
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
                                        <td><?php echo htmlspecialchars($pecah['nama_donatur']); ?></td>
                                        <td class="text-center"><?php echo number_format($pecah['jumlah_transaksi']); ?> kali</td>
                                        <td class="text-center fw-bold"><?php echo number_format($pecah['total_buku']); ?> eksemplar</td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="4" class="text-center">Data donasi tidak ditemukan pada rentang tanggal yang dipilih.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>