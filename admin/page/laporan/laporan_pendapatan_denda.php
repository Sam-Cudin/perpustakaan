<?php
// --- LOGIKA PHP UNTUK MENGAMBIL DATA ---

// Inisialisasi filter tanggal
$tanggal_mulai = isset($_POST['tanggal_mulai']) && !empty($_POST['tanggal_mulai']) ? $_POST['tanggal_mulai'] : date('Y-m-01');
$tanggal_akhir = isset($_POST['tanggal_akhir']) && !empty($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-t');

// Query untuk menggabungkan data denda dari guru dan siswa
$sql_data = "
    (SELECT
        k.tgl_pengembalian,
        k.total_denda,
        ag.nama_guru AS nama_peminjam,
        'Guru' AS tipe_anggota
    FROM kembali k
    JOIN pinjam p ON k.id_pinjam = p.id_pinjam
    JOIN anggota_guru ag ON p.id_anggota_guru = ag.id_anggota_guru
    WHERE k.total_denda > 0 AND k.tgl_pengembalian BETWEEN '$tanggal_mulai' AND '$tanggal_akhir')

    UNION ALL

    (SELECT
        ks.tgl_pengembalian,
        ks.total_denda,
        ags.nama_siswa AS nama_peminjam,
        'Siswa' AS tipe_anggota
    FROM kembali_siswa ks
    JOIN pinjam_siswa ps ON ks.id_pinjam_siswa = ps.id_pinjam_siswa
    JOIN anggota_siswa ags ON ps.id_anggota_siswa = ags.id_anggota_siswa
    WHERE ks.total_denda > 0 AND ks.tgl_pengembalian BETWEEN '$tanggal_mulai' AND '$tanggal_akhir')

    ORDER BY tgl_pengembalian DESC";

$ambil = $con->query($sql_data);

?>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Pendapatan Denda</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="?">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Laporan</a></li>
                    <li class="breadcrumb-item active">Pendapatan Denda</li>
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
                <h5 class="card-title mb-0"><i class="fas fa-table me-2"></i>Hasil Laporan Pendapatan Denda</h5>
                <form action="page/laporan/cetak_pendapatan_denda_pdf.php" method="POST" target="_blank" class="m-0">
                    <input type="hidden" name="tanggal_mulai" value="<?= htmlspecialchars($tanggal_mulai); ?>">
                    <input type="hidden" name="tanggal_akhir" value="<?= htmlspecialchars($tanggal_akhir); ?>">
                    <button type="submit" class="btn btn-success"><i class="fas fa-print me-1"></i> Cetak Laporan PDF</button>
                </form>
            </div>
            <div class="card-body">
                <div class="alert alert-info bg-soft-info border-0" role="alert">
                   Menampilkan laporan dari tanggal <strong><?= tgl_indo($tanggal_mulai) ?></strong> s/d <strong><?= tgl_indo($tanggal_akhir) ?></strong>.
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Tanggal</th>
                                <th>Nama Peminjam</th>
                                <th class="text-center">Tipe Anggota</th>
                                <th>Jumlah Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1;
                            $total_denda_semua = 0;
                            if ($ambil->num_rows > 0) {
                                while ($pecah = $ambil->fetch_assoc()) {
                                    $total_denda_semua += $pecah['total_denda'];
                            ?>
                                    <tr>
                                        <td class="text-center"><?= $nomor++; ?></td>
                                        <td><?= tgl_indo($pecah['tgl_pengembalian']); ?></td>
                                        <td><?= htmlspecialchars($pecah['nama_peminjam']); ?></td>
                                        <td class="text-center">
                                            <?php
                                                $tipe = $pecah['tipe_anggota'];
                                                $badge_class = ($tipe == 'Guru') ? 'bg-primary' : 'bg-info';
                                                echo "<span class='badge {$badge_class}'>{$tipe}</span>";
                                            ?>
                                        </td>
                                        <td>Rp. <?= number_format($pecah['total_denda'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada pendapatan denda pada periode yang dipilih.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="4" class="text-end">Total Pendapatan Denda:</th>
                                <th class="fw-bold">Rp. <?= number_format($total_denda_semua, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>