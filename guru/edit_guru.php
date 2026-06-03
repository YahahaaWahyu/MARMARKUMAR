<?php
include("../config.php");
if(!isset($_GET['id_guru'])){
    header("Location: list_guru.php");
    exit;
}
$id_guru = $_GET['id_guru'];
$sql = "SELECT * FROM data_guru WHERE id_guru='$id_guru'";
$query = mysqli_query($db,$sql);
$guru = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query)<1){
    die('Gagal menemukan data...');
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EDIT GURU - SDN 3 MARGOYOSO</title>
        <link rel="stylesheet" href="../style.css">
        <!-- Remix Icon CDN -->
        <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    </head>
    <body>
        <div class="container">
            <header>
                <div class="school-logo">
                    <i class="ri-government-line"></i>
                </div>
                <h1>SDN 3 MARGOYOSO</h1>
                <p>Sistem Informasi Manajemen Data Guru & Murid • Kalinyamatan, Jepara</p>
            </header>

            <main class="card-box">
                <div class="action-bar">
                    <div class="action-left">
                        <a href="list_guru.php" class="btn-back">
                            <i class="ri-arrow-left-line"></i> Kembali ke Daftar Guru
                        </a>
                    </div>
                </div>

                <div class="section-title">
                    <h2>Edit Data Guru</h2>
                    <p>Perbarui data lengkap guru atau staf sekolah di bawah ini</p>
                </div>

                <?php if(isset($_GET['status'])): ?>
                    <?php if($_GET['status'] == 'duplicate'): ?>
                        <div class="alert alert-error">
                            <i class="ri-error-warning-line"></i> Gagal menyimpan: ID Guru <strong><?php echo htmlspecialchars($_GET['id']); ?></strong> sudah digunakan oleh guru lain!
                        </div>
                    <?php elseif($_GET['status'] == 'duplicate_role'): ?>
                        <div class="alert alert-error">
                            <i class="ri-error-warning-line"></i> Gagal menyimpan: Jabatan <strong><?php echo htmlspecialchars($_GET['role']); ?></strong> sudah terisi oleh guru lain!
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <form action="proses_edit_guru.php" method="POST">
                    <fieldset>
                        <input type="hidden" name="id_tujuan" value="<?php echo htmlspecialchars($guru["id_guru"]); ?>">
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="id_guru">GANTI ID GURU (4 DIGIT) :</label>
                                <input type="text" name="id_guru" id="id_guru" value="<?php echo htmlspecialchars($guru["id_guru"]); ?>" maxlength="4" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="nama">NAMA LENGKAP :</label>
                                <input type="text" name="nama" id="nama" placeholder="nama lengkap" value="<?php echo htmlspecialchars($guru["nama"])?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat">ALAMAT TINGGAL :</label>
                            <textarea name="alamat" id="alamat" required><?php echo htmlspecialchars($guru["alamat"])?></textarea>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>JENIS KELAMIN :</label>
                                <?php $jenis_kelamin = trim($guru["jenis_kelamin"]); ?>
                                <div class="radio-group">
                                    <label class="radio-label">
                                        <input type="radio" name="jenis_kelamin" value="Laki-Laki" <?php echo ($jenis_kelamin == "Laki-Laki" || $jenis_kelamin == "Laki Laki") ? "checked" : ""?>>
                                        Laki-Laki
                                    </label>
                                    <label class="radio-label">
                                        <input type="radio" name="jenis_kelamin" value="Perempuan" <?php echo ($jenis_kelamin == "Perempuan") ? "checked" : ""?>>
                                        Perempuan
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="jabatan">JABATAN :</label>
                                <?php $jabatan = $guru["jabatan"]; ?>
                                <select name="jabatan" id="jabatan" required>
                                    <optgroup label="PIMPINAN">
                                        <option <?php echo ($jabatan == "Kepala Sekolah") ? "selected" : "";?>>Kepala Sekolah</option>
                                        <option <?php echo ($jabatan == "Wakil Kepala Sekolah") ? "selected" : "";?>>Wakil Kepala Sekolah</option>
                                    </optgroup>
                                    <optgroup label="GURU">
                                        <option <?php echo ($jabatan == "Guru Kelas 1") ? "selected" : "";?>>Guru Kelas 1</option>
                                        <option <?php echo ($jabatan == "Guru Kelas 2") ? "selected" : "";?>>Guru Kelas 2</option>
                                        <option <?php echo ($jabatan == "Guru Kelas 3") ? "selected" : "";?>>Guru Kelas 3</option>
                                        <option <?php echo ($jabatan == "Guru Kelas 4") ? "selected" : "";?>>Guru Kelas 4</option>
                                        <option <?php echo ($jabatan == "Guru Kelas 5") ? "selected" : "";?>>Guru Kelas 5</option>
                                        <option <?php echo ($jabatan == "Guru Kelas 6") ? "selected" : "";?>>Guru Kelas 6</option>
                                        <option <?php echo ($jabatan == "Guru Olahraga") ? "selected" : "";?>>Guru Olahraga</option>
                                        <option <?php echo ($jabatan == "Guru Agama") ? "selected" : "";?>>Guru Agama</option>
                                    </optgroup>
                                    <optgroup label="STAFF">
                                        <option <?php echo ($jabatan == "Staf Administrasi") ? "selected" : "";?>>Staf Administrasi</option>
                                        <option <?php echo ($jabatan == "Penjaga Sekolah") ? "selected" : "";?>>Penjaga Sekolah</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="list_guru.php" class="btn btn-secondary">
                                <i class="ri-close-line"></i> Batal
                            </a>
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="ri-save-line"></i> Simpan Perubahan
                            </button>
                        </div>
                    </fieldset>
                </form>
            </main>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span>SDN 3 Margoyoso Kalinyamatan Jepara</span>. Hak Cipta Dilindungi.</p>
        </footer>
    </body>
</html>