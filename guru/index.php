<?php  
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
session_start();
include ("../admin/inc/koneksi.php");
include ("../admin/inc/tanggal.php");   
if (!isset($_SESSION['guru'])) 
{
    echo "<script>alert('Maaf pastikan anda sudah login');</script>";
    echo "<script>location='login.php';</script>";
    exit();
} 
?> 

<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from coderthemes.com/highdmin/layouts/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 08 Feb 2025 19:19:46 GMT -->
<head>
    <meta charset="utf-8" />
    <title><?= $meta['instansi'] ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="../admin/assets/gambar/<?= $meta['logo'] ?>">

    <!-- Vendor css -->
    <link href="../admin/assets/css/vendor.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="../admin/assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="../admin/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    <!-- Theme Config Js -->
    <script src="../admin/assets/js/config.js"></script>

    <!-- Sweetalerts2 -->
    <script src="../admin/assets/sweetalert2@11.js"></script> 

    <!-- Datatables css -->
    <link href="../admin/assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../admin/assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../admin/assets/vendor/datatables.net-fixedcolumns-bs5/css/fixedColumns.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../admin/assets/vendor/datatables.net-fixedheader-bs5/css/fixedHeader.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../admin/assets/vendor/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../admin/assets/vendor/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />

    <script src="https://code.highcharts.com/highcharts.js"></script>

</head>

<body>
    <?php   
    if (isset($_SESSION['guru']['id_anggota_guru'])) { 
        $id_guru = $_SESSION['guru']['id_anggota_guru'];
        $sql = mysqli_query($con, "SELECT * FROM anggota_guru WHERE id_anggota_guru='$id_guru'");
 
        if ($sql) {
            $admin = mysqli_fetch_assoc($sql);
 
            if ($admin) {
                $id_anggota_guru = $admin['id_anggota_guru'];
                $nama_guru = $admin['nama_guru'];
                $level = 'Guru';
                $foto_guru = $admin['foto_guru'];
            } else { 
                $nama_guru = 'Pengguna Tidak Diketahui';
                $level = 'Guru'; 
            }
        } else { 
            die("Error: " . mysqli_error($con));
        }
    }  
 
    $jam = date('H');
    if ($jam >= 5 && $jam < 12) {
        $ucapan = 'Selamat pagi';
    } elseif ($jam >= 12 && $jam < 15) {
        $ucapan = 'Selamat siang';
    } elseif ($jam >= 15 && $jam < 18) {
        $ucapan = 'Selamat sore';
    } else {
        $ucapan = 'Selamat malam';
    }
    ?>

    <!-- Begin page -->
    <div class="wrapper">

        <!-- Menu -->
        <!-- Sidenav Menu Start -->
        <div class="sidenav-menu">

            <!-- Brand Logo -->
            <a href="index.php" class="logo"> 
                <span class="logo-light">
                    <span class="logo-lg text-white">
                        <strong><?= $meta['singkat'] ?></strong>
                    </span>
                    <span class="logo-sm">
                        <img src="../admin/assets/gambar/<?= $meta['logo'] ?>" alt="small logo">
                    </span>
                </span>

                <span class="logo-dark">
                    <span class="logo-lg">
                        <strong><?= $meta['singkat'] ?></strong>
                    </span>
                    <span class="logo-sm">
                        <img src="../admin/assets/gambar/<?= $meta['logo'] ?>" alt="small logo">
                    </span>
                </span>
            </a>

            <!-- Sidebar Hover Menu Toggle Button -->
            <button class="button-sm-hover">
                <i class="ri-circle-line align-middle"></i>
            </button>

            <!-- Full Sidebar Menu Close Button -->
            <button class="button-close-fullsidebar">
                <i class="ri-close-line align-middle"></i>
            </button>

            <div data-simplebar>

                <!-- User -->
                <div class="sidenav-user">
                    <div class="dropdown-center">
                        <a class="topbar-link dropdown-toggle text-reset drop-arrow-none px-2 d-flex align-items-center justify-content-center" data-bs-toggle="dropdown" data-bs-offset="0,19" type="button" aria-haspopup="false" aria-expanded="false">
                            <img src="../admin/assets/gambar/guru/<?= $foto_guru ?>" width="42" class="rounded-circle me-2 d-flex" alt="user-image">
                            <span class="d-flex flex-column gap-1 sidebar-user-name">
                                <h4 class="my-0 fw-bold fs-15"><?= $nama_guru ?></h4>
                                <h6 class="my-0"><?= $level ?></h6>
                            </span>
                            <i class="ri-arrow-down-s-line d-block sidebar-user-arrow align-middle ms-2"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <div class="dropdown-header noti-title">
                                <h6 class="text-overflow m-0">Selamat Datang</h6>
                            </div> 

                            <!-- item-->
                            <a href="javascript:void(0);" onclick="logoutConfirmation()" class="dropdown-item active fw-semibold text-danger">
                                <i class="ri-logout-box-line me-1 fs-16 align-middle"></i>
                                <span class="align-middle">Sign Out</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!--- Sidenav Menu -->
                <ul class="side-nav">
                    <li class="side-nav-title">Navigation</li>

                    <li class="side-nav-item">
                        <a href="index.php" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-home-3-line"></i></span>
                            <span class="menu-text"> Beranda </span> 
                        </a>
                    </li>     

                    <li class="side-nav-item">
                        <a href="?page=ebookdigital" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-book-open-line"></i></span>
                            <span class="menu-text"> Ebook Digital </span> 
                        </a>
                    </li>     

                    <li class="side-nav-item">
                        <a href="?page=buku" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-book-2-line"></i></span>
                            <span class="menu-text"> Buku </span> 
                        </a>
                    </li>     

                    <li class="side-nav-item">
                        <a href="?page=pinjam" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-hand-coin-line"></i></span>
                            <span class="menu-text"> Pinjam Buku </span> 
                        </a>
                    </li>    

                    <!-- 
                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarMultiLevel" aria-expanded="false"
                            aria-controls="sidebarMultiLevel" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-archive-drawer-line"></i></span>
                            <span class="menu-text"> Laporan </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarMultiLevel">
                            <ul class="sub-menu"> 
                                
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#penduduk" aria-expanded="false"
                                        aria-controls="penduduk" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Penduduk </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="penduduk">
                                        <ul class="sub-menu">
                                            <li class="side-nav-item">
                                                <a href="page/laporan/penduduk.php" target="_blank" class="side-nav-link">
                                                    <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Rekapitulasi</span>
                                                </a>
                                            </li>
                                            <li class="side-nav-item">
                                                <a href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#penduduk_rt" class="side-nav-link">
                                                    <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> RT</span>
                                                </a>
                                            </li>
                                            <li class="side-nav-item">
                                                <a href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#penduduk_pendidikan" class="side-nav-link">
                                                    <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Pendidikan</span>
                                                </a>
                                            </li>
                                            <li class="side-nav-item">
                                                <a href="javascript: void(0);" data-bs-toggle="modal" data-bs-target="#penduduk_pekerjaan" class="side-nav-link">
                                                    <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Pekerjaan</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>  
                                
                            </ul>
                        </div>
                    </li> 
                    -->

                </ul> 

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- Sidenav Menu End -->

        

        
        <!-- Color Top line -->
        <div class="color-line"></div>

        <?php include "header.php" ?>
        

        

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="page-content">
            <div class="page-container">
                <?php 
                    $page = $_GET['page'];
                    $aksi = $_GET['aksi'];   

                    if ($page == "pengaturan") 
                    {
                        if ($aksi == "") { include "page/pengaturan/pengaturan.php"; }
                        if ($aksi == "ubah") { include "page/pengaturan/ubah.php"; }   
                    }   

                    if ($page == "admin") 
                    {
                        if ($aksi == "") { include "page/admin/admin.php"; }
                        if ($aksi == "tambah") { include "page/admin/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/admin/ubah.php"; }  
                        if ($aksi == "ubah1") { include "page/admin/ubah1.php"; }  
                        if ($aksi == "hapus") { include "page/admin/hapus.php"; }  
                    }   

                    if ($page == "rak") 
                    {
                        if ($aksi == "") { include "page/rak/rak.php"; }
                        if ($aksi == "tambah") { include "page/rak/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/rak/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/rak/hapus.php"; }  
                    }   

                    if ($page == "kategori_buku") 
                    {
                        if ($aksi == "") { include "page/kategori_buku/kategori_buku.php"; }
                        if ($aksi == "tambah") { include "page/kategori_buku/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/kategori_buku/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/kategori_buku/hapus.php"; }  
                    }    

                    if ($page == "buku") 
                    {
                        if ($aksi == "") { include "page/buku/buku.php"; }
                        if ($aksi == "tambah") { include "page/buku/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/buku/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/buku/hapus.php"; }  
                    }     

                    if ($page == "ebookdigital") 
                    {
                        if ($aksi == "") { include "page/ebookdigital/ebookdigital.php"; }
                        if ($aksi == "detail") { include "page/ebookdigital/detail.php"; }  
                        if ($aksi == "baca") { include "page/ebookdigital/baca.php"; }   
                    }   

                    if ($page == "anggota_siswa") 
                    {
                        if ($aksi == "") { include "page/anggota_siswa/anggota_siswa.php"; }
                        if ($aksi == "tambah") { include "page/anggota_siswa/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/anggota_siswa/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/anggota_siswa/hapus.php"; }  
                    }  

                    if ($page == "anggota_guru") 
                    {
                        if ($aksi == "") { include "page/anggota_guru/anggota_guru.php"; }
                        if ($aksi == "tambah") { include "page/anggota_guru/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/anggota_guru/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/anggota_guru/hapus.php"; }  
                    }  

                    if ($page == "pinjam") 
                    {
                        if ($aksi == "") { include "page/pinjam/pinjam.php"; }
                        if ($aksi == "pinjam_guru") { include "page/pinjam/pinjam_guru.php"; }  
                        if ($aksi == "transaksi_guru") { include "page/pinjam/transaksi_guru.php"; }  
                        if ($aksi == "kembali") { include "page/pinjam/kembali.php"; }   
                        if ($aksi == "pengembalian") { include "page/pinjam/pengembalian.php"; } 
                        if ($aksi == "pinjam_siswa") { include "page/pinjam/pinjam_siswa.php"; }  
                        if ($aksi == "transaksi_siswa") { include "page/pinjam/transaksi_siswa.php"; }  
                        if ($aksi == "kembali_siswa") { include "page/pinjam/kembali_siswa.php"; }   
                        if ($aksi == "pengembalian_siswa") { include "page/pinjam/pengembalian_siswa.php"; } 
                    }   

                    if ($page == "donatur") 
                    {
                        if ($aksi == "") { include "page/donatur/donatur.php"; }
                        if ($aksi == "tambah") { include "page/donatur/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/donatur/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/donatur/hapus.php"; }  
                    }    

                    if ($page == "masuk") 
                    {
                        if ($aksi == "") { include "page/masuk/masuk.php"; }
                        if ($aksi == "tambah") { include "page/masuk/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/masuk/ubah.php"; }   
                        if ($aksi == "hapus") { include "page/masuk/hapus.php"; }  
                    }    

                    if ($page == "") 
                    { 
                        include "home.php"; 
                    } 
                ?> 
            </div> <!-- container -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="page-container">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start">
                            <script>document.write(new Date().getFullYear())</script> ©  Sistem Informasi Digital Library <?= $meta['instansi'] ?>
                        </div>
                        <div class="col-md-6">
                            <div class="text-md-end footer-links d-none d-md-block"> 
                                <a href="javascript: void(0);">Syamsuddin | 2210010728</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php include "theme.php" ?>
    <?php include "modal.php" ?>

    <!-- Vendor js -->
    <script src="../admin/assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="../admin/assets/js/app.js"></script> 

    <!-- Projects Analytics Dashboard App js -->
    <script src="../admin/assets/js/pages/dashboard.js"></script> <!-- Memuat JS jQuery -->
    
    <!-- Datatables js -->
    <script src="../admin/assets/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-fixedcolumns-bs5/js/fixedColumns.bootstrap5.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="../admin/assets/vendor/datatables.net-select/js/dataTables.select.min.js"></script>

    <!-- Datatable Demo js -->
    <script src="../admin/assets/js/components/table-datatable.js"></script>

    <script>
        function logoutConfirmation() {
            Swal.fire({
                title: 'Apakah Anda yakin ingin logout?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'logout.php';  
                }
            });
        }
    </script>  

</body>


<!-- Mirrored from coderthemes.com/highdmin/layouts/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 08 Feb 2025 19:19:47 GMT -->
</html> 