<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <script src="../admin/assets/sweetalert2@11.js"></script> 
</head>
<body>
    <script>  
        Swal.fire({
            title: 'Logout Berhasil',
            text: 'Anda Telah Logout.',
            icon: 'success', 
            position: 'center',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location = 'login.php';
        });
    </script>
</body>
</html>
