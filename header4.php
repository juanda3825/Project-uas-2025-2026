<!DOCTYPE html>
<html>
  <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resto Nusantara Luxe</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/dataTables.bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/styles.css" rel="stylesheet">
		<style>
      body {
        padding-top: 60px;
      }
      h1{
			color: #ffffffff;
			font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
		}
		h2{
			color: #00000000;
			font-family: bold;
		}
		
		h3{
			color: #010000ff;
		}
		h4{
			color: #000000ff;
			font-family: 'Times New Roman', Times, serif;
		}
		h5{
			color: #ffffffff;
			font-family: 'Times New Roman', Times, serif;
		}
        p{
			color: #000000ff;
		}
        li{
            color: #ffffff;
        }
		</style>
  </head>
  <body style="background:#4A4A4A">
    
	<!-- Awal script Navbar -->
    <nav class="navbar navbar-inverse navbar-fixed-top" id="scrollspy">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <marquee><a class="navbar-brand" href="index.php" style="color : #5e6fccff">Resto Nusantara Luxe</a></marquee>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li>
							<a href="index.php"><span class="glyphicon glyphicon-home"></span> Home <span class="sr-only">(current)</span></a>
						</li>
            <li>
							<a href="tentang.php"><span class="glyphicon glyphicon-user"></span> About</a>
						</li>
            <li>
							<a href="pemesanan.php"><span class="glyphicon glyphicon-info-sign"></span> Pemesanan(Orderer)</a>
						</li>
            <li class="active">
							<a href="menu.php"><span class="glyphicon glyphicon-hand-down"></span> Menu</a>
						</li>
			<li>
							<a href="komentar.php"><span class="glyphicon glyphicon-home"></span> Kriti & saran<span class="sr-only">(current)</span></a>
						</li>
						<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-tasks"></span> List <span class="caret"></span>
						</a>
							<ul class="dropdown-menu" style = "background:#000000">
								<li><a href="index.php"><h5>Home</h5></a>
								<li><a href="tentang.php"><h5>About</h5></a></li>
								<li><a href="pemesanan.php"><h5>Pemesanan</h5></a></li>
								<li><a href="komentar.php"><h5>Kriti & saran</h5></a></li>
								<li><a href="galeri.php"><h5>Galeri</h5></a></li>
							</ul>
						</li>
						<li>
							<a href="galeri.php"><span class="glyphicon glyphicon-picture"></span> Galeri</a>
						</li>
            <li>
							<a href="login.php"><span class="glyphicon glyphicon-lock"></span> Login</a>
						</li>
          </ul>
        </div>
      </div>
    </nav><!-- Akhir script Navbar -->