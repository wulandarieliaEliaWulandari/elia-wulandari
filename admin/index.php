<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php"; ?>
<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
					<div class="jumbotron">

						<h2><marquee>SELAMAT DATANG!!! </marquee> </h2>
						<p>PELANGGAN SETIA SAYURKUU </p>
						<p>SELAMAT BERBELANJA DI WEBSITE SAYURKUU </p>
						<p>DISINI ADMIN SAYURKUU MENGUCAPKAN TERIMAKASIH KARNA SUDAH SETIA BERBELANJA DISINI</p>
						<img src="images/logo.jpg" alt="Berisi keterangan gambar" width="1300" height="600">


				</div>
      </div>
		</div>
</div><!-- Akhir Jumbotron -->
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