<?php
include "../../inc/koneksi.php";

// Daftar nama bulan dalam bahasa Indonesia
$nama_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Data untuk grafik guru
$bulan_guru = isset($_GET['bulan_guru']) ? $_GET['bulan_guru'] : date('m');
$tahun_guru = isset($_GET['tahun_guru']) ? $_GET['tahun_guru'] : date('Y');
$bulan_indonesia_guru = $nama_bulan[$bulan_guru];

$query_guru = "SELECT 
                b.nama_buku, 
                SUM(pd.qty) AS total_peminjaman
              FROM pinjam_detail pd
              JOIN pinjam p ON pd.id_pinjam = p.id_pinjam
              JOIN anggota_guru ag ON p.id_anggota_guru = ag.id_anggota_guru
              JOIN buku b ON pd.id_buku = b.id_buku
              WHERE MONTH(p.tgl_pinjam) = '$bulan_guru' AND YEAR(p.tgl_pinjam) = '$tahun_guru'
              GROUP BY b.nama_buku
              ORDER BY total_peminjaman DESC";

$result_guru = mysqli_query($con, $query_guru);
$data_guru = [];
while ($row = mysqli_fetch_assoc($result_guru)) {
    $data_guru[] = [
        'judul' => $row['nama_buku'],
        'total' => (int)$row['total_peminjaman']
    ];
}
$data_json_guru = json_encode($data_guru);

// Data untuk grafik siswa
$bulan_siswa = isset($_GET['bulan_siswa']) ? $_GET['bulan_siswa'] : date('m');
$tahun_siswa = isset($_GET['tahun_siswa']) ? $_GET['tahun_siswa'] : date('Y');
$bulan_indonesia_siswa = $nama_bulan[$bulan_siswa];

$query_siswa = "SELECT 
                bs.nama_buku, 
                SUM(pds.qty) AS total_peminjaman
              FROM pinjam_detail_siswa pds
              JOIN pinjam_siswa ps ON pds.id_pinjam_siswa = ps.id_pinjam_siswa
              JOIN anggota_siswa ags ON ps.id_anggota_siswa = ags.id_anggota_siswa
              JOIN buku bs ON pds.id_buku = bs.id_buku
              WHERE MONTH(ps.tgl_pinjam) = '$bulan_siswa' AND YEAR(ps.tgl_pinjam) = '$tahun_siswa'
              GROUP BY bs.nama_buku
              ORDER BY total_peminjaman DESC";

$result_siswa = mysqli_query($con, $query_siswa);
$data_siswa = [];
while ($row = mysqli_fetch_assoc($result_siswa)) {
    $data_siswa[] = [
        'judul' => $row['nama_buku'],
        'total' => (int)$row['total_peminjaman']
    ];
}
$data_json_siswa = json_encode($data_siswa);
?>
