<?php
    include "inc/koneksi.php";
    if(isset($_GET['id_anggota_guru']) || isset($_GET['nik_guru']) || isset($_GET['nama_guru']) || isset($_GET['telp_guru']) || isset($_GET['username_guru']) || isset($_GET['password_guru']) || isset($_GET['status_guru'])){

        $id_anggota_guru = mysqli_real_escape_string($con, $_GET['id_anggota_guru']);
        $nik_guru = mysqli_real_escape_string($con, $_GET['nik_guru']);
        $nama_guru = mysqli_real_escape_string($con, $_GET['nama_guru']);
        $telp_guru = mysqli_real_escape_string($con, $_GET['telp_guru']);
        $username_guru = mysqli_real_escape_string($con, $_GET['username_guru']);
        $password_guru = mysqli_real_escape_string($con, $_GET['password_guru']); 

        $sql_ubah = "UPDATE anggota_guru SET status_guru='Ditolak' WHERE id_anggota_guru='$id_anggota_guru'";
        $query_ubah = mysqli_query($con, $sql_ubah);
        
        if ($query_ubah) {
            $token = "un6NHm3pzEL6P3zbHuBN"; 
            $pesan = "Verifikasi akun anda sudah diverifikasi:\n\n" . 
                                                 " - NIK : $nik_guru\n" . 
                                                 " - Nama : $nama_guru\n" . 
                                                 " - Nomor Telepon : $telp_guru\n" . 
                                                 " - Username : $username_guru\n" . 
                                                 " - Password : $password_guru\n" . 
                                                 " - Status Akun : Ditolak\n\n.".
                                                 "Silahkan menghubungi admin untuk menanyakan status pendaftaran keanggotaan anda" ;

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query(array(
                    'target' => $telp_guru,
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
        mysqli_close($con);
        ?>
        <script type="text/javascript">
            alert("Berhasil Verifikasi");
            window.location.href="index.php?page=anggota_guru";
        </script>
    <?php }  ?>
