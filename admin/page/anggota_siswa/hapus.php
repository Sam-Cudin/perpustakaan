<!-- Sweet-Alert  -->
<script src="assets/sweetalert2@11.js"> </script> 

<?php   
	$id_anggota_siswa = $_GET['id_anggota_siswa'];
    $query = "DELETE FROM anggota_siswa WHERE id_anggota_siswa='$id_anggota_siswa'";
    if ($con->query($query) === TRUE) {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil dihapus.',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '?page=anggota_siswa';
                    }
                });
              </script>";
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus data.',
                    confirmButtonText: 'OK'
                });
              </script>";
    }
 
?>