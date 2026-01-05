<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header2.php"; ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <h1><marquee>Daftar SAYURKUU</marquee></h1>
            <?php 

            if(@$_GET['pesan']=="inputBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Penyimpanan Berhasil!
                    </div>
            <?php

            }

            ?>


            <?php 

            if(@$_GET['pesan']=="hapusBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Data Berhasil Dihapus!
                    </div>
            <?php

            }

            ?>

            <?php 

            if(@$_GET['pesan']=="editBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Perubahan Berhasil!
                    </div>
            <?php

            }

            ?>


        <table  class="table table-bordered table-hover" id="data-table">
        <thead>
            <tr>
                <th>KODE SAYUR</th><th>NAMA SAYUR</th><th>BANYAK SAYUR</th><th>HARGA SAYUR</th>
                <th>
                    <a href="input-mahasiswa.php">
                        <button class="btn btn-info glyphicon glyphicon-plus"></button>
                    </a>
                </th>
            </tr> 
        </thead> 
        <tbody>
        <?php

        include "../koneksi.php";
        $sql=$koneksi->query("select * from sayur order by kode_sayur ASC");

        while($row= $sql->fetch_assoc()){
        ?>

            <tr>
                <td><?php echo $row['kode_sayur']?></td>
                <td><?php echo $row['nama_sayur']?></td>
                <td><?php echo $row['banyak_sayur']?></td>
                <td><?php echo $row['harga_sayur']?></td>
                <td>

                   <a href="hapus-mahasiswa.php?id=<?php echo $row['kode_sayur']?>" onclick=" return confirm('Anda yakin menghapus data?')">
                    <button class="btn btn-xs btn-warning glyphicon glyphicon-remove"></button>
                </a>
                

                </td>
            </tr>

        <?php    
        }
        ?>
        </tbody>
        </table>
        </div>
    </div>
</div>
<div class="container-fluid">
        <div class="row">
            <div class="col-md-4">
            <h3><span class="glyphicon glyphicon-bullhorn"></span> Alamat Toko</h3>
            <img src="images/alamattoko.png"  width="32" height="32">
                <ul class="list-group">
                    <li class="list-group-item"><a href="#">Jalan Makmur Dusun 3 Desa Banyumas, Sumatra Utara</a></li>
                </ul>

            </div>
            <div class="col-md-4">
            <h3><span class="glyphicon glyphicon-info-sign"></span> Informasi Toko SAYURKUU</h3>
                <ul class="list-group"> 
                    <li class="list-group-item"><a href="#">Hallo customer SAYURKUU !!</a></li>
                    <li class="list-group-item"><a href="#">Sebentar lagi SAYURKUU akan masuk sayuran segar terbaru nihhh</a></li>
                    <li class="list-group-item"><a href="#">Coming Soon ya customer SAYURKUU !!</a></li>
                </ul>
                
            </div>
            <div class="col-md-4">
            <h3><span class="glyphicon glyphicon-link"></span> Metode Pembayaran SAYURKUU</h3>
                <ul class="list-group">
                    <li class="list-group-item"><a href="#"><img src="images/BRI.jpeg" width="32" height="32"> BRI </a></li>
                    <li class="list-group-item"><a href="#"><img src="images/BSI.jpeg" width="32" height="32">BSI</a></li>
                    <li class="list-group-item"><a href="#"><img src="images/BNI.png" width="32" height="32">BNI</a></li>
                </ul>
                
            </div>


<?php include "footer.php";?>