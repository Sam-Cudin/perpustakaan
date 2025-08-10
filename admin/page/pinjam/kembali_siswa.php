<?php
// Mengambil id_pinjam dari URL
$id_pinjam_siswa = $_GET['id_pinjam_siswa'];

// Mengambil data utama transaksi peminjaman
$ambil = $con->query("SELECT * FROM pinjam_siswa
                      JOIN anggota_siswa ON pinjam_siswa.id_anggota_siswa = anggota_siswa.id_anggota_siswa
                      WHERE pinjam_siswa.id_pinjam_siswa ='$id_pinjam_siswa'");
$pecah = $ambil->fetch_assoc();
$tgl_pinjam_formatted = tgl_indo($pecah['tgl_pinjam']);

// Mengambil semua detail buku yang dipinjam dalam transaksi ini
$buku_dipinjam = [];
$sql_buku_detail = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa WHERE id_pinjam_siswa = '$id_pinjam_siswa'");
while ($detail = mysqli_fetch_assoc($sql_buku_detail)) {
    $buku_dipinjam[] = $detail;
}
?>

<div class="main-container">
    <div class="row gutters">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-tittle">Form Pengembalian Buku Siswa</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-5">
                                <table class="table table-sm table-borderless">
                                    <tr><th colspan="3" style="font-size: 16px; background: #e9ecef; padding: 8px;">Detail Peminjaman</th></tr>
                                    <tr>
                                        <td width="40%">Tgl Pinjam</td>
                                        <td width="5%">:</td>
                                        <td><?php echo $tgl_pinjam_formatted; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Durasi Pinjam</td>
                                        <td>:</td>
                                        <td><?php echo $pecah['selama']; ?> Hari</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Siswa</td>
                                        <td>:</td>
                                        <td><?php echo htmlspecialchars($pecah['nama_siswa']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Kontak</td>
                                        <td>:</td>
                                        <td><?php echo htmlspecialchars($pecah['telp_siswa']); ?></td>
                                    </tr>
                                    <tr style="vertical-align: top;">
                                        <td>Buku yang Dipinjam</td>
                                        <td>:</td>
                                        <td>
                                            <ul class="list-unstyled mb-0">
                                            <?php foreach ($buku_dipinjam as $buku): ?>
                                                <li>
                                                    <i class="ri-book-line"></i>
                                                    <?= htmlspecialchars($buku['nm_book']); ?>
                                                    (<b><?= htmlspecialchars($buku['qty']); ?></b>)
                                                </li>
                                            <?php endforeach; ?>
                                            </ul>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-7">
                                <input type="hidden" value="<?php echo $id_pinjam_siswa; ?>" name="id_pinjam_siswa">

                                <div class="row mb-3">
                                    <label class="col-sm-4 col-form-label">Tgl Seharusnya Kembali</label>
                                    <div class="col-sm-8">
                                    <?php
                                        $tanggal_harus_kembali = date('Y-m-d', strtotime("+" . $pecah['selama'] . " days", strtotime($pecah['tgl_pinjam'])));
                                        echo "<input class='form-control bg-light' type='date' readonly value='$tanggal_harus_kembali'>";
                                    ?>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-4 col-form-label">Tgl Pengembalian</label>
                                    <div class="col-sm-8">
                                        <input class="form-control bg-light" type="date" value="<?php echo date("Y-m-d"); ?>" name="tgl_pengembalian" required readonly>
                                    </div>
                                </div>

                                <hr>

                                <?php
                                    $tgl_kembali_seharusnya = new DateTime($tanggal_harus_kembali);
                                    $tgl_kembali_sekarang = new DateTime("today");
                                    $telat = 0;
                                    if ($tgl_kembali_sekarang > $tgl_kembali_seharusnya) {
                                        $telat = $tgl_kembali_sekarang->diff($tgl_kembali_seharusnya)->days;
                                    }
                                ?>

                                <div class="row mb-2 align-items-center">
                                    <label class="col-sm-4 col-form-label">Keterlambatan</label>
                                    <div class="col-sm-8">
                                         <div class="input-group">
                                            <input class="form-control" type="text" readonly value="<?= $telat; ?>" name="telat" id="telat" required>
                                            <span class="input-group-text">Hari</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-2 align-items-center">
                                    <label class="col-sm-4 col-form-label">Denda / Hari</label>
                                    <div class="col-sm-8">
                                         <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="text" required class="form-control" name="denda" id="denda" value="2000" onkeyup="sum()" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-4 col-form-label fw-bold">Total Denda</label>
                                    <div class="col-sm-8">
                                         <div class="input-group">
                                            <span class="input-group-text fw-bold">Rp</span>
                                            <input class="form-control fw-bold" type="text" name="total_denda" id="total_denda" readonly required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-4 col-form-label">Uang Bayar</label>
                                    <div class="col-sm-8">
                                         <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input class="form-control" type="text" name="uang_siswa" id="uang_siswa" onkeyup="sum();" onkeypress="return angka(event);" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-4 col-form-label">Kembalian</label>
                                    <div class="col-sm-8">
                                         <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input class="form-control" type="text" name="kembali" id="kembali" readonly required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-sm-8 ms-auto text-end">
                                        <a href="?page=pinjam&aksi=transaksi_siswa" class="btn btn-danger">Batal</a>
                                        <button type="submit" name="simpan" class="btn btn-info">Proses Pengembalian</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <?php
                    if (isset($_POST['simpan'])) {
                        $id_pinjam_post = $_POST['id_pinjam_siswa'];
                        $tgl_pengembalian_post = $_POST['tgl_pengembalian'];
                        $telat_post = $_POST['telat'];
                        $denda_post = str_replace([".", ","], "", $_POST['denda']);
                        $total_denda_post = str_replace([".", ","], "", $_POST['total_denda']);
                        $uang_siswa_post = str_replace([".", ","], "", $_POST['uang_siswa']);
                        $kembali_post = str_replace([".", ","], "", $_POST['kembali']);

                        // --- VALIDASI KECUKUPAN UANG DI SERVER ---
                        if ($uang_siswa_post < $total_denda_post) {
                            echo "<script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pembayaran Gagal',
                                    text: 'Uang yang dibayarkan kurang dari total denda!',
                                });
                            </script>";
                            return; // Hentikan proses
                        }

                        $sql_detail_to_return = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa WHERE id_pinjam_siswa = '$id_pinjam_post'");
                        $semua_berhasil = true;

                        while ($detail_buku = mysqli_fetch_assoc($sql_detail_to_return)) {
                            $id_buku_kembali = $detail_buku['id_buku'];
                            $jumlah_kembali = $detail_buku['qty'];

                            $sql_insert = "INSERT INTO kembali_siswa (id_pinjam_siswa, id_buku, jumlah, tgl_pengembalian, telat, denda, total_denda, uang_siswa, kembali) VALUES ('$id_pinjam_post', '$id_buku_kembali', '$jumlah_kembali', '$tgl_pengembalian_post', '$telat_post', '$denda_post', '$total_denda_post', '$uang_siswa_post', '$kembali_post')";
                            if (!mysqli_query($con, $sql_insert)) {
                                $semua_berhasil = false;
                                break;
                            }

                            $sql_update_stok = "UPDATE buku SET stok_buku = stok_buku + $jumlah_kembali WHERE id_buku = '$id_buku_kembali'";
                            if (!mysqli_query($con, $sql_update_stok)) {
                                $semua_berhasil = false;
                                break;
                            }
                        }

                        if ($semua_berhasil) {
                            $con->query("UPDATE pinjam_siswa SET status_pinjam='Dikembalikan' WHERE id_pinjam_siswa='$id_pinjam_post'");

                            echo "<script>
                                    alert('Transaksi pengembalian berhasil!');
                                    window.location='index.php?page=pinjam&aksi=transaksi_siswa';
                                  </script>";
                        } else {
                            echo "<script>alert('Terjadi kesalahan saat memproses pengembalian.');</script>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function angka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
    }

    function formatRupiah(angka) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            sisa = number_string.length % 3,
            rupiah = number_string.substr(0, sisa),
            ribuan = number_string.substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return rupiah;
    }

    // --- FUNGSI SUM() DENGAN VALIDASI ---
    function sum() {
        var uangSiswaInput = document.getElementById('uang_siswa');
        uangSiswaInput.value = formatRupiah(uangSiswaInput.value);

        var telat = document.getElementById('telat').value || '0';
        var denda = document.getElementById('denda').value || '0';
        var uang_bayar = document.getElementById('uang_siswa').value || '0';
        var simpanButton = document.querySelector('button[name="simpan"]');

        var telat_val = parseInt(telat.replace(/\./g, ''));
        var denda_val = parseInt(denda.replace(/\./g, ''));
        var uang_bayar_val = parseInt(uang_bayar.replace(/\./g, ''));

        var total_denda = telat_val * denda_val;
        var kembalian = uang_bayar_val - total_denda;

        if (!isNaN(total_denda)) {
            document.getElementById('total_denda').value = formatRupiah(total_denda.toString());
        }

        if (!isNaN(kembalian) && kembalian >= 0) {
            document.getElementById('kembali').value = formatRupiah(kembalian.toString());
        } else {
            document.getElementById('kembali').value = '0';
        }

        // Validasi tombol simpan
        if (uang_bayar_val < total_denda) {
            simpanButton.disabled = true;
        } else {
            simpanButton.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        sum();
    });
</script>