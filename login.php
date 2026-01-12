<!doctype HTML>
<html>
<head>
    <title>Login admin</title>

<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        background-color: #4A4A4A; 
        padding-top: 100px;
    }

    .login-panel{
        background-color: #4A4A4A;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        border-radius: 6px;
    }

    .btn-login{
        background-color: #3776ffff;
        border-color: #3776ffff;
        color: #4A4A4A;
        font-weight: bold;
    }

    .btn-login:hover{
        background-color: #3776ffff;
        color: #4A4A4A;
    }
    h5 {
        color:#ffffff;
    }
    </style>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">

            <div class="panel panel-default login-panel">
                <div class="panel-body">

                   <div class="text-center">
   <h3 class="brand-title text-center" style="color:#ffffff;">
   Resto Nusantara Luxe
</h3>

</div>

                    <p class="text-center text-muted">
                        Admin Login
                    </p>
                    <hr>

                    <form action="proses-login.php" method="POST">

                        <div class="form-group">
                            <label><h5>Username</h5></label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>

                        <div class="form-group">
                            <label><h5>Password</h5></label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>

                        <button type="submit" class="btn btn-login btn-block">
                            <span class="glyphicon glyphicon-log-in"></span> Login
                        </button>

                        <a href="index.php" class="btn btn-default btn-block">
                            <span class="glyphicon glyphicon-home"></span> Kembali ke Home
                        </a>

                    </form>

                </div>
            </div>

            <p class="text-center text-muted" style="margin-top:10px;">
                © <?php echo date('Y'); ?> Resto Nusantara Luxe 
            </p>

        </div>
    </div>
</div>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>