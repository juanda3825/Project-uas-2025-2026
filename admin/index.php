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
						<h2>SELAMAT DATANG IHSAN JUANDA ( <?php echo $_SESSION['username'];?> )</h2>
						<p>Website ini merupakan proyek latihan pengembangan website bertema Resto Nusantara Luxe yang dibuat oleh mahasiswa ITB Indonesia. Website digunakan sebagai media pembelajaran untuk mengelola data menu, pemesanan, serta informasi restoran berbasis web secara sederhana. </p>
						<p><a class="btn btn-warning btn-lg" href="tampil-reservasi.php" role="button">Reservasi</a>
						<a class="btn btn-danger btn-lg" href="tampil-user.php"role="button">User</a></p>
				</div>
      </div>
		</div>
</div><!-- Akhir Jumbotron -->
<?php include "footer.php";?>