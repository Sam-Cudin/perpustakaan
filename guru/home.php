<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
} else { 
    $bulan = date('m');
    $tahun = date('Y');
}
 
$query = "SELECT 
            b.nama_buku, 
            SUM(pd.qty) AS total_peminjaman
          FROM pinjam_detail pd
          JOIN pinjam p ON pd.id_pinjam = p.id_pinjam
          JOIN anggota_guru ag ON p.id_anggota_guru = ag.id_anggota_guru
          JOIN buku b ON pd.id_buku = b.id_buku
          WHERE (MONTH(p.tgl_pinjam) = '$bulan' AND YEAR(p.tgl_pinjam) = '$tahun')
          GROUP BY b.nama_buku
          ORDER BY total_peminjaman DESC";

$result = mysqli_query($con, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        'judul' => $row['nama_buku'],
        'total' => (int)$row['total_peminjaman']
    ];
}
 
$data_json = json_encode($data);
 
$nama_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$bulan_indonesia = $nama_bulan[$bulan];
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

<div class="row">
    <div class="col-xl-12 col-sm-6">
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="">
                	<div class="form-floating mb-1">
                        <select name="bulan" class="form-control" id="bulan">
				            <?php
				            foreach ($nama_bulan as $key => $nama) {
				                echo "<option value='$key' " . ($key == $bulan ? 'selected' : '') . ">$nama</option>";
				            }
				            ?>
				        </select>
                        <label for="floatingInput">Pilih Bulan</label>
                    </div>


                	<div class="form-floating mb-2">
			        <select name="tahun" class="form-control" id="tahun">
				            <?php
				            $tahun_sekarang = date('Y');
				            for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
				                echo "<option value='$t' " . ($t == $tahun ? 'selected' : '') . ">$t</option>";
				            }
				            ?>
				        </select>
                        <label for="floatingInput">Pilih Tahun</label>
                    </div> 

			        <button type="submit" class="btn btn-sm btn-primary mb-2">Tampilkan</button>
			    </form>

			    <h5 class="card-tittle">Trend Buku yang Dipinjam Bulan <?= $bulan_indonesia; ?> Tahun <?= $tahun; ?></h5>

			    <div id="grafik_buku" style="width: 100%; height: 500px;"></div>

			    <script>
			        document.addEventListener('DOMContentLoaded', function () {
			            var data = <?= $data_json; ?>;
			            Highcharts.chart('grafik_buku', {
			                chart: {
			                    type: 'bar'
			                },
			                title: {
			                    text: 'Trend Peminjaman Buku oleh Guru'
			                },
			                subtitle: {
			                    text: 'Bulan <?= $bulan_indonesia; ?> Tahun <?= $tahun; ?>'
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
		$id = $_SESSION['guru']['id_anggota_guru'];
		 
		$query = mysqli_query($con, "SELECT * FROM anggota_guru WHERE id_anggota_guru = $id");
		$data = mysqli_fetch_assoc($query);
		 
		$qr_file = "../admin/assets/qrcode/" . $data['nik_guru'] . ".png";
		 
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
		                	Detail Data Keanggotaan Saya   
		                </h4>
		                <hr>

		                <div class="row mb-4">
		                    <div class="col-md-3 text-center">
		                        <img src="../admin/assets/gambar/guru/<?= $data['foto_guru']; ?>" alt="Foto Guru" class="img-thumbnail mb-2" width="150">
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
								        $pinjam_detail_query = mysqli_query($con, "SELECT * FROM pinjam_detail WHERE id_pinjam = " . $pinjam['id_pinjam'] . " LIMIT 1");
								        $pinjam_detail = mysqli_fetch_assoc($pinjam_detail_query);

								        // Mengambil data pengembalian jika ada
								        $kembali_query = mysqli_query($con, "SELECT * FROM kembali WHERE id_pinjam = " . $pinjam['id_pinjam'] . " LIMIT 1");
								        $kembali = mysqli_fetch_assoc($kembali_query);

								        $keterlambatan = 0;
								        $denda = 0;

								        // Hanya hitung denda jika buku sudah dikembalikan
								        if ($kembali) {
								            $tgl_sampai = strtotime($pinjam['tgl_sampai']);
								            $tgl_pengembalian = strtotime($kembali['tgl_pengembalian']);

								            if ($tgl_pengembalian > $tgl_sampai) {
								                // Gunakan data keterlambatan dan denda yang sudah tersimpan di database
								                $keterlambatan = $kembali['telat'];
								                $denda = $kembali['total_denda'];
								            }
								        }
								        ?>
								        <tr>
								            <td>
								                <a href="?page=ebookdigital&aksi=detail&id_buku=<?= $pinjam_detail['id_buku']; ?>">
								                    <?= htmlspecialchars($pinjam_detail['nm_book']); ?>
								                </a>
								            </td>
								            <td><?= htmlspecialchars($pinjam_detail['qty']); ?> Buku</td>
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