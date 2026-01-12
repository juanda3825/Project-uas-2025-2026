<?php include "header7.php"; ?>
		
		<!-- Awal Page -->
		<div class="container" >
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-8 col-md-offset-2"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default" style="background:#4A4A4A">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> Kritik & saran</h2>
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
								<td><h4>Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
                            </h4></td>
							</tr>
							<tr>
								<td><h4>Alamat Email
								<input type="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
                            </h4></td>
							</tr>
							<tr>
								<td><h4>Pesan
								<textarea name="pesan" class="form-control input-md" required> </textarea>
                            </h4></td>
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
			</div><!-- Akhir Kolom Pertama --><!-- Akhir Kolom Kedua -->
		</div><!-- Akhir Baris -->
		</div><!--  Akhir Page -->
		
<?php include "footer.php"; ?>