<?php 
$id_pinjam_siswa = $_GET['id_pinjam_siswa'];
$id_buku = $_GET['id_buku'];
$qty = $_GET['qty'];
$ambil = $con->query("SELECT * FROM pinjam_siswa NATURAL JOIN anggota_siswa WHERE id_pinjam_siswa ='$_GET[id_pinjam_siswa]'");
$pecah = $ambil->fetch_assoc();  
$tgl1 = tgl_indo($pecah['tgl_pinjam']);  
?>  

<!-- Main container start -->
<div class="main-container">

    <!-- Row start -->
    <div class="row gutters"> 
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-tittle">
                        Form Pengembalian Buku
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            
                            <div class="col-md-5">
                                <table class="table table-sm table-borderless">
                                    <tr><th colspan="3"  style="font-size: 16px; background: lightblue;">Transaksi Pinjaman</th></tr> 
                                    <tr>
                                        <th>Tanggal Pinjam</th>
                                        <th>:</th>
                                        <th><?php echo $tgl1 ?></th>
                                    </tr> 
                                    <tr>
                                        <th>Dipinjam Selama</th>
                                        <th>:</th>
                                        <th><?php echo $pecah['selama'] ?> Hari</th>
                                    </tr>   
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>:</th>
                                        <th><?php echo $pecah['nama_siswa'] ?></th>
                                    </tr>  
                                    <tr>
                                        <th>Kontak</th>
                                        <th>:</th>
                                        <th><?php echo $pecah['telp_siswa'] ?></th>
                                    </tr>  
                                    <tr style="vertical-align: top;">
                                        <th>Buku - (Jumlah)</th>
                                        <th>:</th>
                                        <th>
                                            <?php 
                                            $sql_barang = mysqli_query($con, "SELECT * FROM pinjam_detail_siswa WHERE id_pinjam_siswa = '$pecah[id_pinjam_siswa]'");
                                                while ($data_barang = mysqli_fetch_array($sql_barang)){
                                                echo $data_barang['nm_book']." - "; echo "("; echo $data_barang['qty'].")<br>";                                               
                                            } 
                                            ?>
                                        </th>
                                    </tr>  
                                </table>
                            </div> 

                            <div class="col-md-7">
                                <form class="form-valide" action="#" method="post" enctype="multipart/form-data">
                                    <div class="box-body">

                                            <input class="form-control" type="text" value="<?php echo $id_pinjam_siswa; ?>" hidden name="id_pinjam_siswa" required readonly>        
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">Buku</label>
                                                <div class="col-sm-9">
                                                    <select name="id_buku" class="js-example-basic-single form-control" required>
                                                        <option>Nama Buku / Pengarang - Penerbit - Tahun Terbit</option>
                                                        <?php
                                                            $sql_barang=mysqli_query($con, "SELECT * FROM pinjam_detail_siswa NATURAL JOIN buku WHERE id_pinjam_siswa='$id_pinjam_siswa' ORDER BY nama_buku ASC");
                                                            while ($brg=mysqli_fetch_array($sql_barang))
                                                            {
                                                                echo "<option value='$brg[id_buku]'>$brg[nama_buku] / ($brg[pengarang_buku] - $brg[penerbit_buku] - $brg[tahun_buku])</option>";
                                                            }
                                                       ?>
                                                    </select>
                                                </div>
                                            </div>  
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">Jumlah dikembalikan</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" type="number" name="jumlah" required>
                                                </div>
                                            </div>   
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">Tanggal Pengembalian</label>
                                                <div class="col-sm-9">
                                                <?php 
                                                    $tanggal_sekarang = $pecah['tgl_pinjam'];
                                                    $jumlah_hari_kedepan = $pecah['selama'];
                                                    $tanggal_berikutnya = date('Y-m-d', strtotime('+'.$jumlah_hari_kedepan .'days', strtotime($tanggal_sekarang)));

                                                    echo "<input class='form-control bg-light' type='date' readonly value='$tanggal_berikutnya' required>";
                                                ?>                                                     
                                                </div>
                                            </div>   
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">Tanggal Sekarang</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control bg-light" type="date" value="<?php echo date("Y-m-d"); ?>" name="tgl_pengembalian" required readonly>    
                                                </div>
                                            </div>    
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">&nbsp;</label>
                                                <div class="col-sm-4">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Telat Selama</div>
                                                        </div> 
                                                        <?php
                                                            $tgl1 = new DateTime($tanggal_berikutnya);
                                                            $tgl2 = new DateTime("today");

                                                            if ($tgl2 > $tgl1) {
                                                                $telat = $tgl2->diff($tgl1)->days;
                                                            } else {
                                                                $telat = 0;
                                                            }

                                                            echo "<input class='form-control' type='text' readonly value='$telat' onkeypress='return angka(event);' onkeyup='sum()' name='telat' id='telat' required>";

                                                        ?> 
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Hari</div>
                                                        </div>
                                                    </div>
                                                </div>  
                                                <div class="col-sm-4">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Masukan Denda /Hari</div>
                                                        </div>
                                                        <input type="number" required class="form-control" name="denda" id="denda" value="2000" onkeypress="return angka(event);" onkeyup="sum()" readonly placeholder="....">
                                                    </div>
                                                </div>  
                                                <div class="col-sm-1"></div>
                                            </div>  
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">Total Denda Dibayarkan</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" type="text" name="total_denda" id="total_denda" readonly onkeypress="return angka(event);" onkeyup="sum()" required>
                                                </div>
                                            </div>  
                                            <div class="row mb-2">
                                                <label class="col-sm-3 col-form-label">&nbsp;</label>
                                                <div class="col-sm-9">
                                                    <input type="submit" name="simpan" value="Kembalikan" class="btn btn-info btn-md">  
                                                </div>
                                            </div>    

                                    
                                    </div>
                                </form>
                                <?php 

                                    if (isset($_POST['simpan'])) {  
                                    $id_pinjam_siswa = $_POST['id_pinjam_siswa'];
                                    $tgl_pengembalian = $_POST['tgl_pengembalian'];
                                    $denda1     = $_POST['denda'];
                                    $denda      = str_replace(".", "", $denda1); 
                                    $total_denda1     = $_POST['total_denda'];
                                    $total_denda      = str_replace(".", "", $total_denda1); 
                                    $id_buku = $_POST['id_buku'];
                                    $jumlah = $_POST['jumlah']; 
                                    $telat = $_POST['telat']; 
                                    
                                    mysqli_query($con, "INSERT INTO kembali_siswa (id_pinjam_siswa,id_buku,jumlah,tgl_pengembalian,telat,denda,total_denda)VALUES('$id_pinjam_siswa','$id_buku','$jumlah','$tgl_pengembalian','$telat','$denda','$total_denda')");

                                    $con->query("UPDATE pinjam_siswa SET status_pinjam='Dikembalikan' WHERE id_pinjam_siswa='$id_pinjam_siswa'"); 
                                           
                                     $sql_update_buku = "UPDATE buku SET stok_buku = stok_buku + $jumlah WHERE id_buku='$id_buku'";
                                     mysqli_query($con, $sql_update_buku) or die("Error pada query update buku: " . mysqli_error($con));
                                    }   

                                ?>  

                                <hr> 

                                
                            </div> 

                            <div class="col-md-12">
                                <form class="form-valide" action="#" method="post" enctype="multipart/form-data">
                                    <div class="box-body pb-0">
                                        <div class="row">  

                                            <div class="col-md-12 col-12">

                                                <div class="table-responsive">

                                                    <table class="table card-table table-bordered">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th class="text-left" width="3%" style="vertical-align: middle;">No</th> 
                                                                <th style="vertical-align: middle;">Buku</th> 
                                                                <th width="10%" style="vertical-align: middle;">Kategori</th> 
                                                                <th class="text-center">Tanggal Pengembalian</th>
                                                                <th class="text-center" width="10%"  style="vertical-align: middle;">Jumlah Pinjam</th> 
                                                            </tr> 
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                                $no= 1;
                                                                $sqltampil = mysqli_query($con, "SELECT * FROM kembali_siswa
                                                                    NATURAL JOIN buku NATURAL JOIN kategori_buku WHERE id_pinjam_siswa='$id_pinjam_siswa'");
                                                                while ($data = mysqli_fetch_assoc($sqltampil)){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $no++; ?></td> 
                                                                <td align="center"><?php echo $data['nama_buku'] ?></td> 
                                                                <td align="center"><?php echo $data['kategori_buku'] ?></td> 
                                                                <td align="right"><?php echo $data['tgl_pengembalian'] ?></td> 
                                                                <td align="right"><?php echo $data['jumlah'] ?></td>  
                                                            </tr> 
                                                            <?php
                                                                $total_b = $total_b+$data['jumlah']; 
                                                                } 
                                                            ?>
                                                        </tbody>
                                                        <tr>
                                                            <th colspan="4" style="text-align: right;">Total buku yang dikembalikan</th>
                                                            <td><input class="form-control form-control-sm" type="text" style="text-align: right;" onkeyup="hitung();" readonly="" name="total_b" id="total_b" value="<?php echo $total_b; ?>"></td>
                                                        </tr> 

                                                        <td colspan="5">
                                                            <div class="row">
                                                                <div class="col-sm-12 text-right">
                                                                    <input type="submit" name="simpan_pj" value="Selesai" class="btn btn-info"> 
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </table>
                                                </div>

                                            </div> 

                                        </div>
                                    </div>
                                </form>
                                <?php
                                    if (isset($_POST['simpan_pj'])) 
                                    { 

                                        echo "<script>
                                                window.alert('Transaksi Berhasil')
                                                window.location='index.php?page=pinjam&aksi=transaksi_siswa'
                                            </script>";
                                    }
                                ?>  
                            </div>
                        </div> 
                    </form> 
                </div>
            </div>
        </div>
    </div>
    <!-- Row end -->  

</div>

<script type="text/javascript">
    function angka(evt) 
    {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57)) 
        {
            return false;
        }
        return true;
    }
</script>


<script type="text/javascript">

    var denda = document.getElementById('denda');
    denda.addEventListener('keyup', function(e)
    {
        denda.value = formatRupiah(this.value);
    });

    var total_denda = document.getElementById('total_denda');
    total_denda.addEventListener('keyup', function(e)
    {
        total_denda.value = formatRupiah(this.value);
    }); 
    
    /* Fungsi */
    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }

    function sum()
    {
        //tunjangan
        var telat = document.getElementById('telat').value;
        var denda = document.getElementById('denda').value;  
        var total_denda = document.getElementById('total_denda').value; 

        if(telat=="")
        {
            var telat = 0;
        }else{
            var telat = parseInt(telat.split(".").join(""));
        }

        if(denda=="")
        {
            var denda =0;
        }else{
            var denda = parseInt(denda.split(".").join(""));
        } 

        var total_denda = telat*denda;

        if(!isNaN(total_denda))
        {
            document.getElementById('total_denda').value = total_denda.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
        }   
    
    }

</script> 