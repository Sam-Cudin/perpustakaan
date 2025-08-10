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


<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulan1 = $_POST['bulan1'];
    $tahun1 = $_POST['tahun1'];
} else { 
    $bulan1 = date('m');
    $tahun1 = date('Y');
}
 
$query1 = "SELECT 
            bs.nama_buku, 
            SUM(pds.qty) AS total_peminjamans
          FROM pinjam_detail_siswa pds
          JOIN pinjam_siswa ps ON pds.id_pinjam_siswa = ps.id_pinjam_siswa
          JOIN anggota_siswa ags ON ps.id_anggota_siswa = ags.id_anggota_siswa
          JOIN buku bs ON pds.id_buku = bs.id_buku
          WHERE (MONTH(ps.tgl_pinjam) = '$bulan1' AND YEAR(ps.tgl_pinjam) = '$tahun1')
          GROUP BY bs.nama_buku
          ORDER BY total_peminjamans DESC";

$result1 = mysqli_query($con, $query1);
$data1 = [];
while ($row1 = mysqli_fetch_assoc($result1)) {
    $data1[] = [
        'judul' => $row1['nama_buku'],
        'total' => (int)$row1['total_peminjamans']
    ];
}
 
$data_json1 = json_encode($data1);
 
$nama_bulan1 = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$bulan_indonesia1 = $nama_bulan1[$bulan1];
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
    <div class="col-xl-6 col-sm-6">
        <div class="card mb-4">
            <div class="card-body">
            	<!-- Formulir untuk grafik guru -->
			    <form method="GET" action="">
			    	<div class="row">
			    		<div class="col-md-4">
			    			<div class="form-floating">
			                    <select class="form-control" name="bulan_guru" id="bulan_guru" required>
			                        <option selected disabled>Pilih</option>
			                        <?php
						            foreach ($nama_bulan as $key => $nama) {
						                $selected = ($key == $bulan_guru) ? 'selected' : '';
						                echo "<option value='$key' $selected>$nama</option>";
						            }
						            ?>
			                    </select>
			                    <label for="floatingInput">Bulan</label>
			                </div>
			            </div>
			            <div class="col-md-4">
			                <div class="form-floating">
			                    <select class="form-control" name="tahun_guru" id="tahun_guru">
						            <?php
						            $tahun_sekarang = date('Y');
						            for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
						                $selected = ($t == $tahun_guru) ? 'selected' : '';
						                echo "<option value='$t' $selected>$t</option>";
						            }
						            ?>
						        </select>
			                    <label for="floatingInput">Tahun</label>
			                </div>
			    		</div>
			            <div class="col-md-4">
			                <div class="form-floating">
			                	<button type="submit" class="btn btn-primary">Tampilkan Grafik Guru</button>
			                </div>
			    		</div>
			    	</div> 
			    </form>
			    <hr>

			    <!-- Grafik guru -->
			    <div id="grafik_guru" class="chart-container"></div> 

			    
            </div>
        </div>
    </div> 
    <div class="col-xl-6 col-sm-6">
        <div class="card mb-4">
            <div class="card-body"> 

			    <!-- Formulir untuk grafik siswa -->
			    <form method="GET" action="">
			    	<div class="row">
			    		<div class="col-md-4">
			    			<div class="form-floating">
			                    <select class="form-control" name="bulan_siswa" id="bulan_siswa" required>
			                        <option selected disabled>Pilih</option>
			                        <?php
						            foreach ($nama_bulan as $key => $nama) {
						                $selected = ($key == $bulan_siswa) ? 'selected' : '';
						                echo "<option value='$key' $selected>$nama</option>";
						            }
						            ?>
			                    </select>
			                    <label for="floatingInput">Bulan</label>
			                </div>
			            </div> 
			            <div class="col-md-4">
			    			<div class="form-floating">
			                    <select class="form-control" name="tahun_siswa" id="tahun_siswa" required>
			                        <option selected disabled>Pilih</option>
			                        <?php
						            for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
						                $selected = ($t == $tahun_siswa) ? 'selected' : '';
						                echo "<option value='$t' $selected>$t</option>";
						            }
						            ?>
			                    </select>
			                    <label for="floatingInput">Tahun</label>
			                </div>
			            </div> 
			            <div class="col-md-4">
			    			<div class="form-floating">
			        			<button type="submit" class="btn btn-primary">Tampilkan Grafik Siswa</button>
			    			</div>
			            </div>  
			        </div>
			    </form>
			    <hr><br>

			    <!-- Grafik siswa -->
			    <div id="grafik_siswa" class="chart-container"></div>

			    
            </div>
        </div>
    </div> 
</div>
<script>
    // Data untuk grafik guru
    var dataGuru = <?= $data_json_guru; ?>;
    Highcharts.chart('grafik_guru', {
        chart: {
            type: 'bar'
        },
        title: {
            text: 'Trend Peminjaman Buku oleh Guru'
        },
        subtitle: {
            text: 'Bulan <?= $bulan_indonesia_guru; ?> Tahun <?= $tahun_guru; ?>'
        },
        xAxis: {
            categories: dataGuru.map(item => item.judul),
            title: {
                text: 'Judul Buku'
            }
        },
        yAxis: {
            title: {
                text: 'Jumlah Peminjaman'
            }
        },
        series: [{
            name: 'Jumlah Peminjaman',
            data: dataGuru.map(item => item.total),
            color: '#3498db'
        }]
    });

    // Data untuk grafik siswa
    var dataSiswa = <?= $data_json_siswa; ?>;
    Highcharts.chart('grafik_siswa', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Trend Peminjaman Buku oleh Siswa'
        },
        subtitle: {
            text: 'Bulan <?= $bulan_indonesia_siswa; ?> Tahun <?= $tahun_siswa; ?>'
        },
        xAxis: {
            categories: dataSiswa.map(item => item.judul),
            title: {
                text: 'Judul Buku'
            }
        },
        yAxis: {
            title: {
                text: 'Jumlah Peminjaman'
            }
        },
        series: [{
            name: 'Jumlah Peminjaman',
            data: dataSiswa.map(item => item.total),
            color: '#2ecc71'
        }]
    });
</script>