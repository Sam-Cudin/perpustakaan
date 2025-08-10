<?php 
$id = isset($_GET['id_anggota_guru']) ? intval($_GET['id_anggota_guru']) : 0;
 
$query = mysqli_query($con, "SELECT * FROM anggota_guru WHERE id_anggota_guru = $id");
$data = mysqli_fetch_assoc($query);
 
$qr_file = "assets/qrcode/" . $data['nik_guru'] . ".png";
 
$riwayat_query = mysqli_query($con, "SELECT * FROM pinjam WHERE id_anggota_guru = $id ORDER BY tgl_pinjam DESC");
 
$jumlah_peminjaman_query = mysqli_query($con, "SELECT COUNT(*) as total_peminjaman FROM pinjam WHERE id_anggota_guru = $id");
$jumlah_peminjaman = mysqli_fetch_assoc($jumlah_peminjaman_query)['total_peminjaman'];
 
$jumlah_pengembalian_query = mysqli_query($con, "SELECT COUNT(*) as total_pengembalian FROM kembali kg JOIN pinjam pg ON kg.id_pinjam = pg.id_pinjam WHERE pg.id_anggota_guru = $id");
$jumlah_pengembalian = mysqli_fetch_assoc($jumlah_pengembalian_query)['total_pengembalian'];
 
$total_denda_query = mysqli_query($con, "SELECT SUM(total_denda) as total_denda FROM kembali kg JOIN pinjam pg ON kg.id_pinjam = pg.id_pinjam WHERE pg.id_anggota_guru = $id");
$total_denda = mysqli_fetch_assoc($total_denda_query)['total_denda'];
 
$jumlah_telat_query = mysqli_query($con, "SELECT COUNT(*) as total_telat FROM kembali kg JOIN pinjam pg ON kg.id_pinjam = pg.id_pinjam WHERE pg.id_anggota_guru = $id AND kg.tgl_pengembalian > pg.tgl_sampai");
$jumlah_telat = mysqli_fetch_assoc($jumlah_telat_query)['total_telat'];
 
$persentase_pengembalian = ($jumlah_peminjaman > 0) ? ($jumlah_pengembalian / $jumlah_peminjaman) * 100 : 0;
$persentase_telat = ($jumlah_pengembalian > 0) ? ($jumlah_telat / $jumlah_pengembalian) * 100 : 0;
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Detail Data Anggota (Guru)
                    <a href="?page=anggota_guru" class="btn btn-danger btn-sm float-end">
                        <i class="ri-arrow-go-back-line"></i> Kembali
                    </a>
                </h4>
                <hr>

                <div class="row mb-4">
                    <div class="col-md-3 text-center">
                        <img src="assets/gambar/guru/<?= $data['foto_guru']; ?>" alt="Foto Guru" class="img-thumbnail mb-2" width="150">
                        <br>
                        <strong><?= $data['nama_guru']; ?></strong>
                        <p class="text-muted">NIP: <?= $data['nik_guru']; ?></p>
                        <?php if (file_exists($qr_file)) : ?>
                            <img src="<?= $qr_file; ?>" alt="QR Code" width="150">
                            <p class="text-muted mt-1">QR Detail</p>
                        <?php else : ?>
                            <span class="text-danger">QR Code tidak tersedia</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-9">
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th width="30%">Nama Lengkap</th>
                                <td><?= $data['nama_guru']; ?></td>
                            </tr>
                            <tr>
                                <th>NIP</th>
                                <td><?= $data['nik_guru']; ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Bergabung</th>
                                <td><?= $data['tgl_guru']; ?></td>
                            </tr>
                            <tr>
                                <th>No. Telepon (WA)</th>
                                <td><?= $data['telp_guru']; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><?= $data['status_guru']; ?></td>
                            </tr> 
                        </table>
                    </div>
                </div>

                <h5 class="mt-4">Riwayat Peminjaman Buku</h5>
                <?php if (mysqli_num_rows($riwayat_query) > 0): ?>
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Nama Buku</th>
                                <th>Keterlambatan (Hari)</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pinjam = mysqli_fetch_assoc($riwayat_query)): ?>
                                <?php
                                $pinjam_detail_query = mysqli_query($con, "SELECT * FROM pinjam_detail WHERE id_pinjam = " . $pinjam['id_pinjam']);
                                $pinjam_detail = mysqli_fetch_assoc($pinjam_detail_query);

                                $kembali_query = mysqli_query($con, "SELECT * FROM kembali WHERE id_pinjam = " . $pinjam['id_pinjam']);
                                $kembali = mysqli_fetch_assoc($kembali_query);

                                $tgl_sampai = strtotime($pinjam['tgl_sampai']);
                                $tgl_pengembalian = strtotime($kembali['tgl_pengembalian']);
                                $keterlambatan = 0;
                                $denda = 0;
                                if ($tgl_pengembalian > $tgl_sampai) {
                                    $keterlambatan = ($tgl_pengembalian - $tgl_sampai) / (60 * 60 * 24);
                                    $denda = $kembali['total_denda'] ? $kembali['total_denda'] : ($keterlambatan * 500);
                                }
                                ?>
                                <tr>
                                    <td><?= tgl_indo($pinjam['tgl_pinjam']); ?></td>
                                    <td><?= tgl_indo($pinjam['tgl_sampai']); ?></td>
                                    <td><?= $pinjam['status_pinjam']; ?></td>
                                    <td><?= $pinjam_detail['nm_book']; ?></td>
                                    <td><?= $keterlambatan > 0 ? $keterlambatan : 0; ?> Hari</td>
                                    <td>Rp <?= number_format($denda, 0, ',', '.'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">Tidak ada riwayat peminjaman buku.</p>
                <?php endif; ?>

                <h5 class="mt-4">Informasi Pengembalian Buku</h5>
                <table class="table table-bordered table-sm">
                    <tr>
                        <th>Total Peminjaman Buku</th>
                        <td><?= $jumlah_peminjaman; ?> kali</td>
                    </tr>
                    <tr>
                        <th>Total Pengembalian Buku</th>
                        <td><?= $jumlah_pengembalian; ?> kali</td>
                    </tr>
                    <tr>
                        <th>Jumlah Pengembalian Terlambat</th>
                        <td><?= $jumlah_telat; ?> kali</td>
                    </tr>
                    <tr>
                        <th>Persentase Pengembalian</th>
                        <td><?= number_format($persentase_pengembalian, 2); ?>%</td>
                    </tr>
                    <tr>
                        <th>Persentase Keterlambatan</th>
                        <td><?= number_format($persentase_telat, 2); ?>%</td>
                    </tr>
                    <tr>
                        <th>Total Denda</th>
                        <td>Rp <?= number_format($total_denda, 0, ',', '.'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
