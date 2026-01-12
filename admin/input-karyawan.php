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
                <form action="proses-input-karyawan.php" method="POST">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="umur">Umur</label>
                        <input type="text" name="umur" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="sebagai">Jabatan</label>
                        <select name="sebagai" class="form-control">
                            <option value="-">-</option>
                            <option value="Ceo">CEO</option>
                            <option value="Manager">Manager</option>
                            <option value="Koki">Koki</option>
                            <option value="Waiter">Waiter</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
                    </div>

                    <input type="submit" name="kirim" value="SIMPAN" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>
<?php include "footer.php";?>