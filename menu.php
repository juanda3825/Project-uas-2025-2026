<?php include "header4.php"; ?>
		
		<!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-8"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default" >
				<div class="panel-body">
				<h2 class="text-muted"><span class="glyphicon glyphicon-list"></span> Daftar Menu</h2>
					<table class="table table-bordered table-hover" id="data-table">
						<thead>
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Harga</th>
							<th>Stok</th>
							<th>Jenis</th>
						</tr>
						</thead>
						<?php

						include "konek.php";
						$sql=$koneksi->query("select * from menu order by id ASC");

						while($row= $sql->fetch_assoc()){
						?>
						<tr>
							<td><?php echo $row['id']?></td>
							<td><?php echo $row['nama']?></td>
							<td><?php echo $row['harga']?></td>
							<td><?php echo $row['stock']?></td>
							<td><?php echo $row['jenis']?></td>
							
						</tr>
						<?php } ?>
						</table>
				</div>
      </div>
			</div><!-- Akhir Kolom Pertama -->
			
			<div class="col-md-4"><!-- Awal kolom kedua -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 class="text-muted"><span class="glyphicon glyphicon-tasks"></span>Owner</h2>
				<img src="images/mukaceo.jpeg" class="img-thumbnail img-responsive">
				<p><h4>Nusantara luxe di dirikan oleh <b>Ihsan Juanda</b> pada tahun 2019 di pulau sumatera dengan tujuan untuk mengenalkan makanan khas nusantara ke manca negara.<br></h4></p>
				</div>
      </div>
			</div><!-- Akhir Kolom Kedua -->
		</div><!-- Akhir Baris -->
		</div><!--  Akhir Page -->
		<?php include "footer.php";?>