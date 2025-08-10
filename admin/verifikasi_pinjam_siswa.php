<?php
include "inc/koneksi.php";

// Cek apakah id_pinjam_siswa ada di URL
if (isset($_GET['id_pinjam_siswa'])) {

    $id_pinjam_siswa = mysqli_real_escape_string($con, $_GET['id_pinjam_siswa']);

    // 1. Ambil semua detail buku yang dipinjam dalam transaksi ini
    $sql_get_details = "SELECT id_buku, qty FROM pinjam_detail_siswa WHERE id_pinjam_siswa = '$id_pinjam_siswa'";
    $query_get_details = mysqli_query($con, $sql_get_details);

    if (!$query_get_details || mysqli_num_rows($query_get_details) == 0) {
        echo "<script>alert('Gagal menemukan detail peminjaman atau tidak ada buku untuk diverifikasi.'); window.history.back();</script>";
        exit;
    }

    $semua_berhasil = true; // Flag untuk melacak keberhasilan semua query

    // 2. Looping melalui setiap buku untuk mengurangi stoknya
    while ($detail = mysqli_fetch_assoc($query_get_details)) {
        $id_buku = $detail['id_buku'];
        $qty = $detail['qty'];

        $sql_ubah_stok = "UPDATE buku SET stok_buku = stok_buku - $qty WHERE id_buku = '$id_buku'";
        $query_ubah_stok = mysqli_query($con, $sql_ubah_stok);

        if (!$query_ubah_stok) {
            // Jika satu saja query gagal, hentikan proses
            $semua_berhasil = false;
            echo "<script>alert('Gagal mengurangi stok untuk buku ID: $id_buku. Error: " . mysqli_error($con) . "'); window.history.back();</script>";
            exit;
        }
    }

    // 3. Jika semua stok berhasil diubah, update status pinjaman utama
    if ($semua_berhasil) {
        $sql_ubah_status = "UPDATE pinjam_siswa SET status_pinjam = 'Dipinjam' WHERE id_pinjam_siswa = '$id_pinjam_siswa'";
        $query_ubah_status = mysqli_query($con, $sql_ubah_status);

        if (!$query_ubah_status) {
            echo "<script>alert('Gagal mengubah status peminjaman: " . mysqli_error($con) . "'); window.history.back();</script>";
            exit;
        }

        // Jika semua berhasil, beri notifikasi dan arahkan kembali
        echo "<script>
            alert('Berhasil Verifikasi Seluruh Buku dalam Transaksi Ini');
            window.location.href='index.php?page=pinjam&aksi=transaksi_siswa';
        </script>";
    }

    mysqli_close($con);

} else {
    // Jika tidak ada id_pinjam_siswa di URL
    echo "<script>alert('ID Transaksi tidak ditemukan.'); window.history.back();</script>";
}
?>