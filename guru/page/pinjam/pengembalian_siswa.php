<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Pengembalian Peminjaman Siswa 
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Siswa</th> 
                            <th>Tanggal Meminjam</th> 
                            <th>Tanggal Pengembalian</th> 
                            <th>Selama</th> 
                            <th>Buku</th>
                            <th>Denda</th> 
                            <th>Telat</th> 
                            <th>Tanggal Dikembalikan</th> 
                            <th>Total Denda</th>  
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $id_anggota_siswa = $_SESSION['siswa']['id_anggota_siswa'];
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM kembali_siswa 
                                                            JOIN buku ON buku.id_buku=kembali_siswa.id_buku 
                                                            JOIN pinjam_siswa ON pinjam_siswa.id_pinjam_siswa=kembali_siswa.id_pinjam_siswa 
                                                            JOIN anggota_siswa ON anggota_siswa.id_anggota_siswa=pinjam_siswa.id_anggota_siswa WHERE anggota_siswa.id_anggota_siswa='$id_anggota_siswa' ORDER BY kembali_siswa.id_kembali_siswa DESC"); 

                            while ($row = $ambil->fetch_assoc()) { 
                                $hari_pinjam = getHari($row['tgl_pinjam']);
                                $tgl_pinjam = tgl_indo($row['tgl_pinjam']);
                                $hari_sampai = getHari($row['tgl_sampai']);
                                $tgl_sampai = tgl_indo($row['tgl_sampai']);
                                $hari_pengembalian = getHari($row['tgl_pengembalian']);
                                $tgl_pengembalian = tgl_indo($row['tgl_pengembalian']); 

                            ?>
                            <tr>
                                <td class="text-center"><?= $nomor; ?></td>
                                <td><?= $row['nama_siswa']; ?></td>   
                                <td><?= $tgl_pinjam; ?></td>   
                                <td><?= $tgl_sampai; ?></td>   
                                <td><?= $row['selama']; ?> Hari</td>   
                                <td><?= $row['nama_buku']; ?></td>
                                <td>Rp. <?= number_format($row['denda'], 0, ',', '.') ?></td>
                                <td><?= $row['telat']; ?> Hari</td>
                                <td><?= $tgl_pengembalian; ?></td>
                                <td>Rp. <?= number_format($row['total_denda'], 0, ',', '.') ?></td> 
                            </tr>
                            <?php 
                                $nomor++; 
                            } 
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>  