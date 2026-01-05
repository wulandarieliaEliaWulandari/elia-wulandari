<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php";?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-input-mahasiswa.php" method="POST">
                    <div class="form-group">
                        <label for="kode">kode</label>
                        <input type="number" name="kode" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="nama_sayur">Nama sayur</label>
                        <input type="text" name="nama_sayur" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="banyak_sayur">Banyak sayur</label>
                        <select name="banyak_sayur" class="form-control">
                             <option value="-">-</option>
                            <option value="1 ikat">1 ikat</option>
                            <option value="1 KG">1 KG</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="harga_sayur">Harga sayur</label>
                        <textarea name="harga_sayur" class="form-control"></textarea>
                    </div>

                    <input type="submit" name="kirim" value="Pesan" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Batal" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>
<?php include "footer.php";?>