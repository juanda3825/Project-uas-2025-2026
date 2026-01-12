<?php include "header3.php"; ?>
		
		<!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row" >
			<div class="col-md-12"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default" style="background-color:#ffffff">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> Pemesanan(Orderer)</h2>
				<?php 

					if(@$_GET['pesan']=="inputBerhasil"){

					?>
									<div class="alert alert-success">
									Terima kasih,anda sudah reservasi!
									</div>
					<?php

					}

					?>
					<form action="proses-reservasi.php" method="post" style="background:#4A4A4A">
						<table class="table table-hover">
							<tr style="background-color :#ffffff">
								<td style="color :#000000">Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
								</td>
							</tr>
							<tr style="background-color :#ffffff">
								<td #000000>Alamat Email
								<input type="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
								</td>
							</tr>
							 <tr style="background-color :#ffffff">
                 				 <td style="color :#000000">Jenis ruangan
									<select name="jenis" class="form-control" required>
									<option value="">-- Ruangan --</option>
									<option value="Privacy room">Privacy room</option>
									<option value="Accessibility room">Accessibility room</option>
									<option value="Main room">Main room(f1)</option>
									<option value="Second room">Second room(f2)</option>
									<option value="Rooftop">Rooftop</option>
									</select>
								</td>
							</tr>
							<tr style="background-color :#ffffff">
                 				 <td style="color :#000000">Table number
									<select name="nomor" class="form-control" required>
									<option value="">-- Table --</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
									<option value="6">6</option>
									<option value="7">7</option>
									<option value="8">8</option>
									<option value="9">9</option>
									<option value="10">10</option>
									<option value="11">11</option>
									<option value="12">12</option>
									<option value="13">13</option>
									<option value="14">14</option>
									<option value="15">15</option>
									<option value="16">16</option>
									<option value="17">17</option>
									<option value="18">18</option>
									<option value="19">19</option>
									<option value="20">20</option>
									</select>
								</td>
							</tr>
							<tr style="background-color :#ffffff">
								<td style="color :#000000">Tanggal reservasi
									<input type="date" name="tanggal" class="form-control" required>
								</td>
							</tr>
							<tr style="background-color :#ffffff">
								<td style="color :#0000000">Jam kedatangan
									<input type="time" name="jam" class="form-control" required>
								</td>
							</tr>
							<tr style="background-color :#ffffff">
								<td style="color :#000000">Pesan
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
			
			
		
<?php include "footer.php"; ?>