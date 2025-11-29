<div class="card">
    <div class="card-body row">
        <div class="card-title h3 col-8">Edit Data Siswa</div>
        <div class="col-4 mb-3">
            <a href="?m=siswa&s=view" class="btn btn-md btn-primary float-end">Kembali</a>
        </div>
        <?php
        include_once "setting.php";
        $nis = $_GET['nis'];
        $sql = "SELECT * FROM siswa JOIN jurusan ON siswa.jurusan_id=jurusan.id WHERE nis= '$nis'";
        $query = mysqli_query($koneksi, $sql);
        $r = mysqli_fetch_array($query);
        ?>
         <form action="?m=siswa&s=update" method="post">
            <div class="mb-2">
                <input type="text" class="form-control" name="nis" value="<?= $r['nis'];?>" placeholder="Nomor induk siswa" autofocus required>
            </div>
            <div class="mb-2">
                <input type="text" class="form-control" name="nama" value="<?= $r['nama']; ?>" placeholder="Nama" autofocus required>
            </div>
            <div class="mb-2">
                <label for="jk">Jenis Kelamin</label>&nbsp;
                <input type="radio" name="jk" value="Laki-Laki"
                <?php 
                if ($r['jk'] =="laki-laki"){
                    echo "checked";
                }
                ?>
                >Laki-Laki
                <input type="radio" name="jk" <?= $r['jk'] == 'Perempuan' ? 'checked' : '' ?> value="Perempuan" >Perempuan
            </div>
            <div class="mb-2">
                <input type="text" class="form-control" name="tempat_lahir" value="<?= $r['tempat_lahir']; ?>" placeholder="Tempat Lahir">
            </div>
            <div class="mb-2">
                <input type="date" class="form-control" name="tanggal_lahir" value="<?= $r['tanggal_lahir']; ?>" placeholder="Tanggal Lahir">
            </div>
            <div class="mb-2">
                <textarea name="alamat" class="form-control" placeholder="Alamat" rows="4"><?= $r['alamat'];?></textarea>
            </div>
            <div class="mb-2">
                <input type="number" class="form-control" name="telepon" value="<?= $r['telepon']; ?>" placeholder="Telepon" autofocus required>
            </div>
            <div class="mb-2">
                <input type="email" class="form-control" name="email" value="<?= $r['email']; ?>" placeholder="Email" autofocus required>
            </div>
            <div class="mb-2">
                <select name="jurusan_id" class="form-control" require>
                    <option value="">-- Pilih Jurusan--</option>
                    <?php
                    include_once "setting.php";
                    $jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan");
                    while ($j = mysqli_fetch_array($jurusan)) {
                        echo "<option value='$j[id]' " . ($r['jurusan_id'] ? 'selected' : '') . ">$j[jurusan]</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-2">
                <input type="hidden" name="nis" value="<?= $r['nis']; ?>">
                <input type="reset" class="btn btn-danger">
                <input type="submit" class="btn btn-primary" name="simpan" value="Simpan">
        </form>
    </div>