<?php
    include "inc/koneksi.php";
    if(isset($_GET['id_anggota_siswa']) || isset($_GET['nisn_siswa']) || isset($_GET['nama_siswa']) || isset($_GET['telp_siswa']) || isset($_GET['password_siswa']) || isset($_GET['status_siswa'])){

        $id_anggota_siswa = mysqli_real_escape_string($con, $_GET['id_anggota_siswa']);
        $nisn_siswa = mysqli_real_escape_string($con, $_GET['nisn_siswa']);
        $nama_siswa = mysqli_real_escape_string($con, $_GET['nama_siswa']);
        $telp_siswa = mysqli_real_escape_string($con, $_GET['telp_siswa']); 
        $password_siswa = mysqli_real_escape_string($con, $_GET['password_siswa']); 

        $sql_ubah = "UPDATE anggota_siswa SET status_siswa='Ditolak' WHERE id_anggota_siswa='$id_anggota_siswa'";
        $query_ubah = mysqli_query($con, $sql_ubah);
        
        if ($query_ubah) {
            $token = "un6NHm3pzEL6P3zbHuBN"; 
            $pesan = "Verifikasi akun anda sudah diverifikasi:\n\n" . 
                                                 " - NISN : $nisn_siswa\n" . 
                                                 " - Nama : $nama_siswa\n" . 
                                                 " - Nomor Telepon : $telp_siswa\n" .  
                                                 " - Password : $password_siswa\n" . 
                                                 " - Status Akun : Ditolak\n\n."
                                                 "Silahkan menghubungi admin untuk menanyakan status pendaftaran keanggotaan anda" ;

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
        mysqli_close($con);
        ?>
        <script type="text/javascript">
            alert("Berhasil Verifikasi");
            window.location.href="index.php?page=anggota_siswa";
        </script>
    <?php }  ?>
