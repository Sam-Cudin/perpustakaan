<?php
include 'inc/koneksi.php';
include 'inc/tanggal.php';

if (isset($_GET['id_pinjam_siswa'])) {
    $id_pinjam_siswa = $_GET['id_pinjam_siswa'];

    // Ambil data peminjaman
    $sql_pinjam = $con->query("SELECT * FROM pinjam_siswa WHERE id_pinjam_siswa = '$id_pinjam_siswa'");
    $row_pinjam = mysqli_fetch_assoc($sql_pinjam);
    $tgl_sampai = $row_pinjam['tgl_sampai'];

    // Hitung tanggal pengingat (2 hari sebelum tgl_sampai)
    $tgl_pengingat = date('Y-m-d', strtotime($tgl_sampai . ' -2 days'));

    // Ambil data anggota guru
    $id_anggota_siswa = $row_pinjam['id_anggota_siswa'];
    $sql_guru = $con->query("SELECT * FROM anggota_siswa WHERE id_anggota_siswa = '$id_anggota_siswa'");
    $row_guru = mysqli_fetch_assoc($sql_guru);
    $nama_siswa = $row_guru['nama_siswa'];
    $telp_siswa = $row_guru['telp_siswa'];

    // Format pesan
    $token = "un6NHm3pzEL6P3zbHuBN"; 
    $pesan = "Halo $nama_siswa,\n\n"
           . "Ini adalah pengingat bahwa buku yang Anda pinjam akan jatuh tempo pada $tgl_sampai.\n"
           . "Mohon untuk segera mengembalikan buku tersebut sebelum tanggal tersebut.\n\n"
           . "Terima kasih.";

    // Cek apakah tgl_sampai sudah lewat
    $current_date = date('Y-m-d');
    if (strtotime($current_date) > strtotime($tgl_sampai)) {
        // Menghitung keterlambatan
        $late_days = (strtotime($current_date) - strtotime($tgl_sampai)) / (60 * 60 * 24);
        $pesan = "Halo $nama_siswa,\n\n"
               . "Pemberitahuan: Buku yang Anda pinjam sudah melewati tanggal pengembalian yang seharusnya pada $tgl_sampai.\n"
               . "Anda sudah terlambat selama $late_days hari.\n"
               . "Mohon untuk segera mengembalikan buku tersebut.\n\n"
               . "Terima kasih.";
    }

    // Kirim pesan menggunakan API Fonnte
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(array(
            'target' => $telp_siswa,
            'message' => $pesan,
            'countryCode' => '62',
            'delay' => '5-10',
        )),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token",
            "Content-Type: application/x-www-form-urlencoded"
        ),
    ));

    $response = curl_exec($curl); 
    if ($response === false) {
        echo "Gagal mengirim pesan: " . curl_error($curl);
    }
    curl_close($curl); 
}
?>

<script type="text/javascript">
    alert("Berhasil mengirim pesan");
    window.location.href="index.php?page=pinjam&aksi=transaksi_siswa";
</script>
