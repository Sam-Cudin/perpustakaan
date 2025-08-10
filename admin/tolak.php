<?php

    include "inc/koneksi.php";
    if(isset($_GET['id_kondisi_rumah'])){

    $sql_ubah = "UPDATE kondisi_rumah SET status_rumah='Ditolak' WHERE id_kondisi_rumah='".$_GET['id_kondisi_rumah']."'";
    $query_ubah = mysqli_query($con, $sql_ubah);
    mysqli_close($con);

    if ($query_ubah) {
    
    ?>

    <script type="text/javascript">
        alert("Berhasil Verifikasi");
        window.location.href="index.php?page=kondisi_rumah";
    </script>

<?php } } ?> 