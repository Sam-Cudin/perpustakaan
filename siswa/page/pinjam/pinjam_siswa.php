<?php $id_pinjam_siswa = $_GET['id_pinjam_siswa']; ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Transaksi Peminjaman Buku (Siswa)
                </h4>
                <br><br>

                <form class="needs-validation" novalidate method="post" enctype="multipart/form-data" action="">
                    <input type="text" class="form-control bg-light" name="id_pinjam_siswa" value="<?= $id_pinjam_siswa ?>" hidden required readonly>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Keanggotaan (Siswa)</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_anggota_siswa" required data-toggle="select2"  id="id_anggota_siswa" onchange="tampilkan()">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM anggota_siswa WHERE id_anggota_siswa='$id_anggota_siswa' AND status_siswa='Aktif' ");
                                while ($kar = mysqli_fetch_array($sql))
                                {
                                    echo "<option value='$kar[id_anggota_siswa]' data-nama_siswa='$kar[nama_siswa]' data-telp_siswa='$kar[telp_siswa]'>$kar[nama_siswa]</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2" hidden>
                        <label class="col-sm-2 text-end">Nama Siswa</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control bg-light" id="nama_siswa" name="nama_siswa" required readonly>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">No Telepon Siswa (WA)</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control bg-light" id="telp_siswa" name="telp_siswa" required readonly>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Buku</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" name="id_buku" required data-toggle="select2"  id="id_buku" onchange="tampilkan1()">
                                <option selected disabled>Pilih</option>
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM buku  ");
                                while ($kar = mysqli_fetch_array($sql))
                                {
                                    echo "<option value='$kar[id_buku]' data-nama_buku='$kar[nama_buku]'>$kar[nama_buku], $kar[pengarang_buku] ($kar[stok_buku])</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2" hidden>
                        <label class="col-sm-2 text-end">Nama Buku</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control bg-light" id="nama_buku" name="nama_buku" required readonly>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Qty</label>
                        <div class="col-sm-2">
                            <div class="input-group flex-nowrap">
                                <input type="number" class="form-control" name="qty" required>
                                <span class="input-group-text">Buku</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Dari Tanggal</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="tgl_pinjam" name="tgl_pinjam" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Sampai Tanggal</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="tgl_sampai" name="tgl_sampai" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-sm-2 text-end">Selama</label>
                        <div class="col-sm-2">
                            <div class="input-group flex-nowrap">
                                <input type="text" class="form-control bg-light" id="selama" name="selama" required readonly>
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-10 ms-auto">
                            <button type="submit" name="simpan" class="btn btn-info btn-sm">Simpan</button>
                            <a href="?page=pinjam" class="btn btn-danger btn-sm">Kembali</a>
                        </div>
                    </div>
                </form>

                <?php
                if (isset($_POST['simpan'])) {
                    $id_pinjam_siswa = $_POST['id_pinjam_siswa'];
                    $id_anggota_siswa = $_POST['id_anggota_siswa'];
                    $tgl_pinjam = $_POST['tgl_pinjam'];
                    $tgl_sampai = $_POST['tgl_sampai'];
                    $selama = $_POST['selama'];
                    $nama_buku = $_POST['nama_buku'];
                    $id_buku = $_POST['id_buku'];
                    $qty = $_POST['qty'];

                    // --- VALIDASI: CEK APAKAH SISWA MASIH MEMILIKI PINJAMAN ---
                    $cek_pinjaman = mysqli_query($con, "SELECT * FROM pinjam_siswa WHERE id_anggota_siswa='$id_anggota_siswa' AND status_pinjam='Dipinjam'");
                    if (mysqli_num_rows($cek_pinjaman) > 0) {
                        echo "
                        <script type='text/javascript'>
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Meminjam',
                                text: 'Siswa ini masih memiliki tanggungan buku yang belum dikembalikan!',
                                showConfirmButton: true
                            }).then(function() {
                                window.location.href='?page=pinjam&aksi=pinjam_siswa&id_pinjam_siswa=$id_pinjam_siswa';
                            });
                        </script>";
                        return; // Hentikan eksekusi
                    }
                    // --- AKHIR VALIDASI ---

                    if ($selama > 7) {
                        echo "
                        <script type='text/javascript'>
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Menyimpan',
                                text: 'Peminjaman untuk siswa tidak boleh lebih dari 7 hari!',
                                showConfirmButton: true
                            }).then(function() {
                                window.location.href='?page=pinjam&aksi=pinjam_siswa&id_pinjam_siswa=$id_pinjam_siswa';
                            });
                        </script>";
                    } else {
                        $barang = mysqli_query($con, "SELECT * FROM buku WHERE id_buku='$id_buku'");
                        $data_barang = mysqli_fetch_assoc($barang);
                        
                        if ($data_barang) {
                            $nama_buku = $data_barang['nama_buku'];
                            $stok_buku = $data_barang['stok_buku'];

                            if ($stok_buku < $qty) {
                                echo "
                                <script type='text/javascript'>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Stok Tidak Cukup',
                                        text: 'Maaf, stok buku yang tersedia tidak mencukupi untuk permintaan ini!',
                                        showConfirmButton: true
                                    }).then(function() {
                                        window.location.href='?page=pinjam&aksi=pinjam_siswa&id_pinjam_siswa=$id_pinjam_siswa';
                                    });
                                </script>";
                            } else {
                                mysqli_query($con, "INSERT INTO pinjam_siswa (id_pinjam_siswa, id_anggota_siswa, tgl_pinjam, tgl_sampai, selama, status_pinjam) VALUES ('$id_pinjam_siswa', '$id_anggota_siswa', '$tgl_pinjam', '$tgl_sampai', '$selama', 'Pending')");
                                mysqli_query($con, "INSERT INTO pinjam_detail_siswa (id_pinjam_siswa, id_buku, nm_book, qty) VALUES ('$id_pinjam_siswa', '$id_buku', '$nama_buku', '$qty')");

                                echo "
                                <script type='text/javascript'>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: 'Barang berhasil ditambahkan ke keranjang!',
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(function() {
                                        window.location.href='?page=pinjam&aksi=pinjam_siswa&id_pinjam_siswa=$id_pinjam_siswa';
                                    });
                                </script>";
                            }
                        } else {
                            echo "
                            <script type='text/javascript'>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Buku Tidak Ditemukan',
                                    text: 'Buku yang Anda pilih tidak tersedia!',
                                    showConfirmButton: true
                                }).then(function() {
                                    window.location.href='?page=pinjam&aksi=pinjam_siswa&id_pinjam_siswa=$id_pinjam_siswa';
                                });
                            </script>";
                        }
                    }
                }
                ?>

                <br>

                <?php
                $id_pinjam_siswa = $_GET['id_pinjam_siswa'];
                $sql_pinjam = mysqli_query($con, "SELECT * FROM pinjam_siswa NATURAL JOIN anggota_siswa WHERE id_pinjam_siswa = '$id_pinjam_siswa'");
                $data_pinjam = mysqli_fetch_assoc($sql_pinjam);
                ?>

                <form enctype="multipart/form-data" method="post" id="transaksiForm">
                    <input type="hidden" name="id_pinjam_siswa" value="<?php echo $id_pinjam_siswa; ?>">

                    <table class="table card-table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <th>Buku</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Pengarang</th>
                                <th class="text-center">Penerbit</th>
                                <th class="text-center">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sqltampil = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa NATURAL JOIN buku NATURAL JOIN kategori_buku WHERE id_pinjam_siswa='$id_pinjam_siswa'");
                            
                            while ($data = mysqli_fetch_assoc($sqltampil)) {
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td><?php echo $data['nm_book']; ?></td>
                                <td class="text-center"><?php echo $data['kategori_buku']; ?></td>
                                <td class="text-center"><?php echo $data['pengarang_buku']; ?></td>
                                <td class="text-center"><?php echo $data['penerbit_buku']; ?></td>
                                <td class="text-center"><?php echo $data['qty']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tr>
                            <th colspan="6" style="text-align: right;">
                                <input type="submit" name="simpan_pm" value="Selesai" class="btn btn-primary btn-sm">
                            </th>
                        </tr>
                    </table>
                </form>

                <?php
                if (isset($_POST['simpan_pm'])) {
                    // --- Mengubah Status Pinjaman Menjadi 'Dipinjam' ---
                    mysqli_query($con, "UPDATE pinjam_siswa SET status_pinjam = 'Dipinjam' WHERE id_pinjam_siswa = '$id_pinjam_siswa'");

                    $token = "un6NHm3pzEL6P3zbHuBN";
                    $pesan = implode("\n", [
                        "📚 Peminjaman Buku 📚",
                        "----------------------",
                        "📌 Nama: {$data_pinjam['nama_siswa']}",
                        "📞 No. Telp: {$data_pinjam['telp_siswa']}",
                        "📅 Tanggal Pinjam: {$data_pinjam['tgl_pinjam']}",
                        "📆 Tanggal Kembali: {$data_pinjam['tgl_sampai']}",
                        "🕒 Durasi: {$data_pinjam['selama']} Hari",
                        "----------------------",
                        "📖 Buku yang Dipinjam:"
                    ]);
                    
                    $sqltampil = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa NATURAL JOIN buku WHERE id_pinjam_siswa='$id_pinjam_siswa'");
                    while ($data = mysqli_fetch_assoc($sqltampil)) {
                        $pesan .= "\n- {$data['nm_book']} ({$data['qty']}x)";
                    
                        $update_stok = mysqli_query($con, "UPDATE buku SET stok_buku = stok_buku - {$data['qty']} WHERE id_buku = '{$data['id_buku']}'");
                    
                    }
                    
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://api.fonnte.com/send',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => http_build_query(array(
                            'target' => $data_pinjam['telp_siswa'],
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

                    echo "<script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Data berhasil disimpan',
                                timer: 1700,
                                showConfirmButton: false
                            }).then(function() {
                                window.location = '?page=pinjam&aksi=transaksi_siswa';
                            });
                          </script>";
                }
                ?>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    function tampilkan() {
        var selectElement = document.getElementById("id_anggota_siswa");
        var selectedOption = selectElement.options[selectElement.selectedIndex];
        var nama_siswa = selectedOption.getAttribute("data-nama_siswa");
        document.getElementById("nama_siswa").value = nama_siswa;
        var telp_siswa = selectedOption.getAttribute("data-telp_siswa");
        document.getElementById("telp_siswa").value = telp_siswa;
    }

    function tampilkan1() {
        var selectElement = document.getElementById("id_buku");
        var selectedOption = selectElement.options[selectElement.selectedIndex];
        var nama_buku = selectedOption.getAttribute("data-nama_buku");
        document.getElementById("nama_buku").value = nama_buku;
    }

    document.getElementById("tgl_pinjam").addEventListener("change", hitungSelisih);
    document.getElementById("tgl_sampai").addEventListener("change", hitungSelisih);

    function hitungSelisih() {
        let tglPinjam = document.getElementById("tgl_pinjam").value;
        let tglSampai = document.getElementById("tgl_sampai").value;
        let selamaInput = document.getElementById("selama");
        let simpanButton = document.querySelector('button[name="simpan"]');

        if (tglPinjam && tglSampai) {
            let startDate = new Date(tglPinjam);
            let endDate = new Date(tglSampai);

            if (endDate < startDate) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tanggal Tidak Valid',
                    text: 'Tanggal kembali tidak boleh sebelum tanggal pinjam.'
                });
                selamaInput.value = "";
                document.getElementById("tgl_sampai").value = "";
                if(simpanButton) simpanButton.disabled = true;
                return;
            }
            
            let selisihHari = (endDate - startDate) / (1000 * 60 * 60 * 24);
            selamaInput.value = selisihHari;

            // VALIDASI 7 HARI
            if (selisihHari > 7) {
                Swal.fire({
                    icon: 'error',
                    title: 'Batas Peminjaman',
                    text: 'Peminjaman untuk siswa tidak boleh lebih dari 7 hari!'
                });
                if(simpanButton) simpanButton.disabled = true;
            } else {
                if(simpanButton) simpanButton.disabled = false;
            }
        } else {
            selamaInput.value = "";
        }
    }
</script>