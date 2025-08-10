<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulan = $_POST['bulan1'];
    $tahun = $_POST['tahun1'];
} else { 
    $bulan = date('m');
    $tahun = date('Y');
} 

$nama_bulan10 = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$bulan_indonesia10 = $nama_bulan10[$bulan];

$query10 = "SELECT 
            bs.nama_buku, 
            SUM(pds.qty) AS total_peminjamans
          FROM pinjam_detail_siswa pds
          JOIN pinjam_siswa ps ON pds.id_pinjam_siswa = ps.id_pinjam_siswa
          JOIN anggota_siswa ags ON ps.id_anggota_siswa = ags.id_anggota_siswa
          JOIN buku bs ON pds.id_buku = bs.id_buku
          WHERE (MONTH(ps.tgl_pinjam) = '$bulan' AND YEAR(ps.tgl_pinjam) = '$tahun')
          GROUP BY bs.nama_buku
          ORDER BY total_peminjamans DESC";

$result10 = mysqli_query($con, $query10);
$data10 = [];
while ($row10 = mysqli_fetch_assoc($result10)) {
    $data10[] = [
        'judul' => $row10['nama_buku'],
        'total' => (int)$row10['total_peminjamans']
    ];
}

$data_json10 = json_encode($data10);
?>



 <div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 justify-content-between">
                    <div>
                        <h5 class="text-muted fs-13 fw-bold text-uppercase" title="Number of Orders">Data Buku</h5>
                        <?php 
						$sql = mysqli_query($con,"SELECT * FROM buku "); 
						$jum = mysqli_num_rows($sql);
						?>
                        <h3 class="my-2 py-1 fw-bold"><?= $jum ?></h3> 
                    </div>
                    <div class="avatar-xl flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-42"> 
                            <iconify-icon icon="solar:book-2-bold-duotone"></iconify-icon>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- end col -->

    <div class="col">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 justify-content-between">
                    <div>
                        <h5 class="text-muted fs-13 fw-bold text-uppercase" title="Revenue">Keanggotaan</h5>
                        <?php 
						$sql1 = mysqli_query($con,"SELECT * FROM anggota_guru WHERE status_guru='Aktif' "); 
						$jum1 = mysqli_num_rows($sql1);

						$sql2 = mysqli_query($con,"SELECT * FROM anggota_siswa WHERE status_siswa='Aktif' "); 
						$jum2 = mysqli_num_rows($sql2);

						$jum3 = $jum1 + $jum2;
						?>
                        <h3 class="my-2 py-1 fw-bold"><?= $jum3 ?></h3> 
                    </div>
                    <div class="avatar-xl flex-shrink-0">
                        <span class="avatar-title bg-success-subtle text-success rounded-circle fs-42">
                            <iconify-icon icon="solar:user-bold"></iconify-icon>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- end col -->

    <div class="col">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 justify-content-between">
                    <div>
                        <h5 class="text-muted fs-13 fw-bold text-uppercase" title="New Users">Pinjaman</h5>
                        <?php 
						$sql1 = mysqli_query($con,"SELECT * FROM pinjam WHERE status_pinjam='Dipinjam' "); 
						$jum1 = mysqli_num_rows($sql1);

						$sql2 = mysqli_query($con,"SELECT * FROM pinjam_siswa WHERE status_pinjam='Dipinjam' "); 
						$jum2 = mysqli_num_rows($sql2);

						$jum3 = $jum1 + $jum2;
						?>
                        <h3 class="my-2 py-1 fw-bold"><?= $jum3 ?></h3> 
                    </div>
                    <div class="avatar-xl flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-42">
                            <iconify-icon icon="solar:user-plus-bold-duotone"></iconify-icon>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- end col --> 
</div><!-- end row -->

<!-- Pastikan file ini berada dalam halaman HTML dan sudah memuat Highcharts -->
<div class="row">  
    <div class="col-xl-12 col-sm-6">
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="form-floating mb-1">
                        <select name="bulan1" class="form-control" id="bulan1">
                            <?php
                            foreach ($nama_bulan10 as $key => $nama) {
                                echo "<option value='$key' " . ($key == $bulan ? 'selected' : '') . ">$nama</option>";
                            }
                            ?>
                        </select>
                        <label for="bulan1">Pilih Bulan</label>
                    </div>

                    <div class="form-floating mb-2">
                        <select name="tahun1" class="form-control" id="tahun1">
                            <?php
                            $tahun_sekarang1 = date('Y');
                            for ($t = $tahun_sekarang1; $t >= $tahun_sekarang1 - 5; $t--) {
                                echo "<option value='$t' " . ($t == $tahun ? 'selected' : '') . ">$t</option>";
                            }
                            ?>
                        </select>
                        <label for="tahun1">Pilih Tahun</label>
                    </div> 

                    <button type="submit" class="btn btn-sm btn-primary mb-2">Tampilkan</button>
                </form>

                <h5 class="card-title">Trend Buku yang Dipinjam Bulan <?= $bulan_indonesia10; ?> Tahun <?= $tahun; ?></h5>
                <div id="grafik_buku_siswa" style="width: 100%; height: 500px;"></div>

                <script src="https://code.highcharts.com/highcharts.js"></script>
                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var data = <?= $data_json10; ?>;
                    Highcharts.chart('grafik_buku_siswa', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'Trend Peminjaman Buku oleh Siswa'
                        },
                        subtitle: {
                            text: 'Bulan <?= $bulan_indonesia10; ?> Tahun <?= $tahun; ?>'
                        },
                        xAxis: {
                            categories: data.map(item => item.judul),
                            title: { text: 'Judul Buku' }
                        },
                        yAxis: {
                            title: { text: 'Jumlah Peminjaman' }
                        },
                        series: [{
                            name: 'Jumlah Peminjaman',
                            data: data.map(item => item.total),
                            color: '#3498db'
                        }]
                    });
                });
                </script>
            </div>
        </div>
    </div>
    <div class="col-xl-12 col-sm-6">
        <?php 
            $id = $_SESSION['siswa']['id_anggota_siswa']; 
             
            $query = mysqli_query($con, "SELECT * FROM anggota_siswa WHERE id_anggota_siswa = $id");
            $data = mysqli_fetch_assoc($query);
             
            $qr_file = "../admin/assets/qrcode/" . $data['nisn_siswa'] . ".png";
             
            $riwayat_query = mysqli_query($con, "SELECT * FROM pinjam_siswa WHERE id_anggota_siswa = $id ORDER BY tgl_pinjam DESC");
             
            $jumlah_peminjaman_query = mysqli_query($con, "SELECT COUNT(*) as total_peminjaman FROM pinjam_siswa WHERE id_anggota_siswa = $id");
            $jumlah_peminjaman = mysqli_fetch_assoc($jumlah_peminjaman_query)['total_peminjaman'];
             
            $jumlah_pengembalian_query = mysqli_query($con, "SELECT COUNT(*) as total_pengembalian FROM kembali_siswa ks JOIN pinjam_siswa ps ON ks.id_pinjam_siswa = ps.id_pinjam_siswa WHERE ps.id_anggota_siswa = $id");
            $jumlah_pengembalian = mysqli_fetch_assoc($jumlah_pengembalian_query)['total_pengembalian'];
             
            $total_denda_query = mysqli_query($con, "SELECT SUM(total_denda) as total_denda FROM kembali_siswa ks JOIN pinjam_siswa ps ON ks.id_pinjam_siswa = ps.id_pinjam_siswa WHERE ps.id_anggota_siswa = $id");
            $total_denda = mysqli_fetch_assoc($total_denda_query)['total_denda'];
             
            $jumlah_telat_query = mysqli_query($con, "SELECT COUNT(*) as total_telat FROM kembali_siswa ks JOIN pinjam_siswa ps ON ks.id_pinjam_siswa = ps.id_pinjam_siswa WHERE ps.id_anggota_siswa = $id AND ks.tgl_pengembalian > ps.tgl_sampai");
            $jumlah_telat = mysqli_fetch_assoc($jumlah_telat_query)['total_telat'];
             
            $persentase_pengembalian = ($jumlah_peminjaman > 0) ? ($jumlah_pengembalian / $jumlah_peminjaman) * 100 : 0;

             
            $persentase_telat = ($jumlah_pengembalian > 0) ? ($jumlah_telat / $jumlah_pengembalian) * 100 : 0;
        ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">
                            Detail Data Keanggotaan Saya  
                        </h4> 
                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <img src="../admin/assets/gambar/siswa/<?= $data['foto_siswa']; ?>" alt="Foto Siswa" class="img-thumbnail mb-2" width="150">
                                <br>
                                <strong><?= $data['nama_siswa']; ?></strong>
                                <p class="text-muted">NISN: <?= $data['nisn_siswa']; ?></p>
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
                                        <td><?= $data['nama_siswa']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>NISN</th>
                                        <td><?= $data['nisn_siswa']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Kelas</th>
                                        <td><?= $data['kelas']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Bergabung</th>
                                        <td><?= $data['tgl_siswa']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>No. Telepon (WA)</th>
                                        <td><?= $data['telp_siswa']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td><?= $data['status_siswa']; ?></td>
                                    </tr> 
                                </table>
                            </div>
                        </div>

                        <h5 class="mt-4">Riwayat Peminjaman Buku</h5>
                        <?php if (mysqli_num_rows($riwayat_query) > 0): ?>
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Nama Buku</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Keterlambatan (Hari)</th>
                                        <th>Denda</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($pinjam = mysqli_fetch_assoc($riwayat_query)): ?>
                                        <?php
                                        // Mengambil detail buku pertama dari peminjaman ini
                                        $pinjam_detail_query = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa WHERE id_pinjam_siswa = " . $pinjam['id_pinjam_siswa'] . " LIMIT 1");
                                        $pinjam_detail_siswa = mysqli_fetch_assoc($pinjam_detail_query);

                                        // Mengambil data pengembalian jika ada
                                        $kembali_query = mysqli_query($con, "SELECT * FROM kembali_siswa WHERE id_pinjam_siswa = " . $pinjam['id_pinjam_siswa'] . " LIMIT 1");
                                        $kembali_siswa = mysqli_fetch_assoc($kembali_query);

                                        $keterlambatan = 0;
                                        $denda = 0;

                                        // Hanya hitung denda jika buku sudah dikembalikan
                                        if ($kembali_siswa) {
                                            $tgl_sampai = strtotime($pinjam['tgl_sampai']);
                                            $tgl_pengembalian = strtotime($kembali_siswa['tgl_pengembalian']);

                                            if ($tgl_pengembalian > $tgl_sampai) {
                                                // Gunakan data keterlambatan dan denda yang sudah tersimpan di database
                                                $keterlambatan = $kembali_siswa['telat'];
                                                $denda = $kembali_siswa['total_denda'];
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <a href="?page=ebookdigital&aksi=detail&id_buku=<?= $pinjam_detail_siswa['id_buku']; ?>">
                                                    <?= htmlspecialchars($pinjam_detail_siswa['nm_book']); ?>
                                                </a>
                                            </td>
                                            <td><?= htmlspecialchars($pinjam_detail_siswa['qty']); ?> Buku</td>
                                            <td><?= tgl_indo($pinjam['tgl_pinjam']); ?></td>
                                            <td><?= tgl_indo($pinjam['tgl_sampai']); ?></td>
                                            <td><?= $keterlambatan; ?> Hari</td>
                                            <td>Rp <?= number_format($denda, 0, ',', '.'); ?></td>
                                            <td><?= htmlspecialchars($pinjam['status_pinjam']); ?></td>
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
    </div>  
</div>
