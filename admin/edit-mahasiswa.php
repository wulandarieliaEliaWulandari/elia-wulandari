<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php"; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-edit-mahasiswa.php" method="POST">
                <?php
                $id=$_GET['id'];
                include "../koneksi.php";
                $tampil=$koneksi->query("select * from elia where kode_sayur='$kode_sayur'");
                $row=$tampil->fetch_assoc();
                ?>
                    <div class="form-group">
                        <label for="kode_sayur">Kode sayur</label>
                        <input type="hidden" name="kode_sayur" value="<?php echo $row['kode_sayur']?>" class="form-control">
                        <input type="number" name="" value="<?php echo $row['kode_sayur']?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="nama_sayur">Nama sayur</label>
                        <input type="text" name="nama_sayur" value="<?php echo $row['nama_sayur']?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="banyak_sayur">Banyak sayur</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="<?php echo $row['banyak_sayur']?>" selected><?php echo $row['banyak_sayur']?></option>
                            <option value="1Ikat">1 Ikat</option>
                            <option value="1KG">1 KG</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="Alamat">Alamat</label>
                        <textarea name="Alamat" class="form-control"><?php echo $row['Alamat']?></textarea>
                    </div>

                    <input type="submit" name="kirim" value="UBAH" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>

<?php include "footer.php";?>