<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header3.php";?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-input-menu.php" method="POST">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="int" name="harga" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <select name="stock" class="form-control">
                            <option value="-">-</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="tidak tersedia">Tidak tersedia</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jenis">Jenis</label>
                        <select name="jenis" class="form-control">
                            <option value="-">-</option>
                            <option value="pembuka">Pembuka</option>
                            <option value="utama">Utama</option>
                            <option value="penutup">Penutup</option>
                        </select>
                    </div>

                    <input type="submit" name="kirim" value="SIMPAN" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>
<?php include "footer.php";?>