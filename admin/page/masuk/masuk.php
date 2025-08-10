<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Buku Masuk
                    <a href="?page=masuk&aksi=tambah" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Tanggal Masuk</th> 
                            <th>Donatur</th> 
                            <th>Buku</th> 
                            <th>Kategori</th> 
                            <th>Jumlah Masuk</th>   
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM masuk NATURAL JOIN donatur NATURAL JOIN buku NATURAL JOIN kategori_buku ORDER BY id_masuk ASC"); 
                            while ($row = $ambil->fetch_assoc()) {
                                $tgl = tgl_indo($row['tgl_masuk']); ?>
                                <tr>
                                    <td class="text-center"><?= $nomor; ?></td>
                                    <td><?= $tgl; ?></td> 
                                    <td><?= $row['nama_donatur']; ?></td> 
                                    <td><?= $row['nama_buku']; ?></td> 
                                    <td><?= $row['kategori_buku']; ?></td> 
                                    <td><?= $row['qty_masuk']; ?> Buku</td>   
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