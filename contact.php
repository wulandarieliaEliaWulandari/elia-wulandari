<?php include "header3.php"; ?>
		
		<!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-8"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> Contact</h2>
				<?php 

					if(@$_GET['pesan']=="inputBerhasil"){

					?>
									<div class="alert alert-success">
									Terima kasih, pesan anda sudah terkirim!
									</div>
					<?php

					}

					?>
					<form action="proses-komentar.php" method="post">
						<table class="table table-hover">
							<tr>
								<td>Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
								</td>
							</tr>
							<tr>
								<td>Alamat Email
								<input type="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
								</td>
							</tr>
							<tr>
								<td>Pesan
								<textarea name="pesan" class="form-control input-md" required> </textarea>
								</td>
							</tr>
							<tr>
								<td>
								<input type="submit" value="Kirim" class="btn btn-lg btn-info"> <input type="reset" value="Batal" class="btn btn-lg btn-warning">
								</td>
							</tr>
						</table>
					</form>
				</div>
      </div>
			</div><!-- Akhir Kolom Pertama -->
			
			<div class="col-md-4"><!-- Awal kolom kedua -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-tasks"></span>Contact</h2>
				<img src="images/contac1.jpg" class="img-thumbnail img-responsive">
				<p>JANGAN LUPA ISI KONTAK JIKA INGIN MEMBELI SAYUR SEGAR DAN SAYUR ORGANIK DI SAYURKUU YA TEMAN TEMAN!!</p>
				</div>
      </div>
			</div><!-- Akhir Kolom Kedua -->
		</div><!-- Akhir Baris -->
		</div><!--  Akhir Page -->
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
		
<?php include "footer.php"; ?>