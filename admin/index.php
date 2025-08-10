<?php 
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
session_start();
include 'inc/koneksi.php';
include 'inc/tanggal.php';
include 'grafik.php';
if ($_SESSION['Admin'] || $_SESSION['Pimpinan'] || $_SESSION['Petugas']) {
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
    <link rel="shortcut icon" href="assets/gambar/<?= $meta['logo'] ?>">

    <!-- Vendor css -->
    <link href="assets/css/vendor.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    <!-- Theme Config Js -->
    <script src="assets/js/config.js"></script>

    <!-- Sweetalerts2 -->
    <script src="assets/sweetalert2@11.js"></script> 
    <script src="assets/highcharts.js"></script>

    <!-- Datatables css -->
    <link href="assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/vendor/datatables.net-fixedcolumns-bs5/css/fixedColumns.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/vendor/datatables.net-fixedheader-bs5/css/fixedHeader.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/vendor/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/vendor/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <?php  
    if (isset($_SESSION['Admin'])) { 
        $user = $_SESSION['Admin']; 
    } elseif (isset($_SESSION['Petugas'])) { 
        $user = $_SESSION['Petugas']; 
    } elseif (isset($_SESSION['Pimpinan'])) { 
        $user = $_SESSION['Pimpinan']; 
    }
 
    $sql = mysqli_query($con, "SELECT * FROM admin WHERE id_admin='$user'");
    $admin = mysqli_fetch_assoc($sql);
 
    $nama = $admin['nama'];
    $level = $admin['level'];
    $foto = $admin['foto'];
 
    $jam = date('H');
    $ucapan = 'Selamat datang';
 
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
                        <img src="assets/gambar/<?= $meta['logo'] ?>" alt="small logo">
                    </span>
                </span>

                <span class="logo-dark">
                    <span class="logo-lg">
                        <strong><?= $meta['singkat'] ?></strong>
                    </span>
                    <span class="logo-sm">
                        <img src="assets/gambar/<?= $meta['logo'] ?>" alt="small logo">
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
                            <img src="assets/gambar/admin/<?= $foto ?>" width="42" class="rounded-circle me-2 d-flex" alt="user-image">
                            <span class="d-flex flex-column gap-1 sidebar-user-name">
                                <h4 class="my-0 fw-bold fs-15"><?= $nama ?></h4>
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

                    <?php if ($_SESSION['Admin']) { ?>   

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarInvoice1" aria-expanded="false" aria-controls="sidebarInvoice1"
                            class="side-nav-link">
                            <span class="menu-icon"><i class="ri-database-2-line"></i></span>
                            <span class="menu-text"> Data Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarInvoice1">
                            <ul class="sub-menu">
                                <li class="side-nav-item">
                                    <a href="?page=pengaturan&id_meta=<?php echo $meta['id_meta'] ?>" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Pengaturan</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=admin" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Admin</span>
                                    </a>
                                </li>  
                                <li class="side-nav-item">
                                    <a href="?page=rak" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Rak Buku</span>
                                    </a>
                                </li> 
                                <li class="side-nav-item">
                                    <a href="?page=kategori_buku" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Kategori Buku</span>
                                    </a>
                                </li>  
                            </ul>
                        </div>
                    </li>     

                    <li class="side-nav-item">
                        <a href="?page=donatur" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-account-circle-line"></i></span>
                            <span class="menu-text"> Donatur </span> 
                        </a>
                    </li>    

                    <li class="side-nav-item">
                        <a href="?page=buku" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-book-2-line"></i></span>
                            <span class="menu-text"> Buku </span> 
                        </a>
                    </li>    

                    <li class="side-nav-item">
                        <a href="?page=ebookdigital" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-book-open-line"></i></span>
                            <span class="menu-text"> Ebook Digital </span> 
                        </a>
                    </li>   

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarInvoice2" aria-expanded="false" aria-controls="sidebarInvoice2"
                            class="side-nav-link">
                            <span class="menu-icon"><i class="ri-account-box-line"></i></span>
                            <span class="menu-text"> Anggota</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarInvoice2">
                            <ul class="sub-menu"> 
                                <li class="side-nav-item">
                                    <a href="?page=anggota_guru" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Guru</span>
                                    </a>
                                </li>  
                                <li class="side-nav-item">
                                    <a href="?page=anggota_siswa" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Siswa</span>
                                    </a>
                                </li>  
                            </ul>
                        </div>
                    </li>  

                    <li class="side-nav-item">
                        <a href="?page=pinjam" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-hand-coin-line"></i></span>
                            <span class="menu-text"> Pinjam Buku </span> 
                        </a>
                    </li>    

                    <li class="side-nav-item">
                        <a href="?page=masuk" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-luggage-cart-line"></i></span>
                            <span class="menu-text"> Buku Masuk </span> 
                        </a>
                    </li>

                    <?php } ?>

                    <?php if ($_SESSION['Admin'] || $_SESSION['Pimpinan']) { ?>    

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarLaporan" aria-expanded="false" aria-controls="sidebarLaporan" class="side-nav-link">
                            <span class="menu-icon"><i class="ri-printer-line"></i></span>
                            <span class="menu-text"> Laporan</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarLaporan">
                            <ul class="sub-menu">
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_stok_buku" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Stok Buku</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_buku_masuk" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Buku Masuk</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_donasi" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Donasi Buku</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_peminjaman_guru" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Peminjaman Guru</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_pengembalian_guru" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Pengembalian Guru</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_peminjaman_siswa" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Peminjaman Siswa</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_pengembalian_siswa" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Pengembalian Siswa</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_pendapatan_denda" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Pendapatan Denda</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_trend_buku" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Trend Buku</span>
                                    </a>
                                </li>
                                 <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_top_peminjam_guru" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Guru Sering Pinjam</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="?page=laporan&aksi=laporan_top_peminjam_siswa" class="side-nav-link">
                                        <span class="menu-text"><i class="ri-arrow-right-s-fill"></i> Siswa Sering Pinjam</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <?php } ?>
                   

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
                        if ($aksi == "detail_anggota_siswa") { include "page/anggota_siswa/detail_anggota_siswa.php"; }  
                        if ($aksi == "hapus") { include "page/anggota_siswa/hapus.php"; }  
                    }  

                    if ($page == "anggota_guru") 
                    {
                        if ($aksi == "") { include "page/anggota_guru/anggota_guru.php"; }
                        if ($aksi == "tambah") { include "page/anggota_guru/tambah.php"; }  
                        if ($aksi == "ubah") { include "page/anggota_guru/ubah.php"; }   
                        if ($aksi == "detail_anggota_guru") { include "page/anggota_guru/detail_anggota_guru.php"; }  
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

                    if ($page == "laporan") {
                        if ($aksi == "laporan_stok_buku") { include "page/laporan/laporan_stok_buku.php"; }
                        elseif ($aksi == "laporan_buku_masuk") { include "page/laporan/laporan_buku_masuk.php"; }
                        elseif ($aksi == "laporan_donasi") { include "page/laporan/laporan_donasi.php"; }
                        elseif ($aksi == "laporan_peminjaman_guru") { include "page/laporan/laporan_peminjaman_guru.php"; }
                        elseif ($aksi == "laporan_pengembalian_guru") { include "page/laporan/laporan_pengembalian_guru.php"; }
                        elseif ($aksi == "laporan_peminjaman_siswa") { include "page/laporan/laporan_peminjaman_siswa.php"; }
                        elseif ($aksi == "laporan_pengembalian_siswa") { include "page/laporan/laporan_pengembalian_siswa.php"; }
                        elseif ($aksi == "laporan_pendapatan_denda") { include "page/laporan/laporan_pendapatan_denda.php"; }
                        elseif ($aksi == "laporan_trend_buku") { include "page/laporan/laporan_trend_buku.php"; }
                        elseif ($aksi == "laporan_top_peminjam_guru") { include "page/laporan/laporan_top_peminjam_guru.php"; }
                        elseif ($aksi == "laporan_top_peminjam_siswa") { include "page/laporan/laporan_top_peminjam_siswa.php"; }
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
    <script src="assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="assets/js/app.js"></script> 

    <!-- Projects Analytics Dashboard App js -->
    <script src="assets/js/pages/dashboard.js"></script> <!-- Memuat JS jQuery -->
    
    <!-- Datatables js -->
    <script src="assets/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="assets/vendor/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
    <script src="assets/vendor/datatables.net-fixedcolumns-bs5/js/fixedColumns.bootstrap5.min.js"></script>
    <script src="assets/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="assets/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="assets/vendor/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
    <script src="assets/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="assets/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="assets/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="assets/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="assets/vendor/datatables.net-select/js/dataTables.select.min.js"></script>

    <!-- Datatable Demo js -->
    <script src="assets/js/components/table-datatable.js"></script>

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

<?php    
}else{
    echo '<script language="javascript">alert("Anda belum login, Klik OK untuk Login"); document.location="login.php";</script>';
    }
?>