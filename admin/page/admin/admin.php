    <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Data Admin
                    <a href="?page=admin&aksi=tambah" class="btn btn-primary btn-sm float-end"><i class="ri-add-line"></i> Tambah</a>
                </h4> 
                <br><br>

                <table id="alternative-page-datatable" class="table table-sm table-striped dt-responsive nowrap w-100">
                    <thead class="bg-light fw-bold">
                        <tr>
                            <th width="5" class="text-center">No.</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th class="text-center">Level</th>
                            <th class="text-center">Status</th> 
                            <th width="10" class="text-center">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $nomor = 1; 
                            $ambil = $con->query("SELECT * FROM admin ORDER BY id_admin ASC"); 
                            while ($row = $ambil->fetch_assoc()) { ?>
                                <tr>
                                    <td class="text-center"><?= $nomor; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['username']; ?></td>
                                    <td class="text-center"><?= $row['level']; ?></td>
                                    <td class="text-center"><?= $row['status']; ?></td> 
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-warning btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ri-settings-5-line"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item text-success" href="?page=admin&aksi=ubah&id_admin=<?= $row['id_admin'] ?>"><i class="ri-edit-box-line"></i> Ubah</a>
                                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete(<?= $row['id_admin']; ?>)"><i class="ri-delete-bin-5-line"></i> Hapus</a> 
                                            </div>
                                        </div> 
                                    </td>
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

<script>
    function confirmDelete(id_admin) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda tidak bisa mengembalikan data yang telah dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "?page=admin&aksi=hapus&id_admin=" + id_admin;
            }
        });
    }
</script> 