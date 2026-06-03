<?php 
include("../config.php");
if(!isset($_GET['id_siswa'])){
    header("Location: list_siswa.php");
    exit;
}
$id_siswa = $_GET['id_siswa'];
$sql = "SELECT * FROM data_siswa WHERE id_siswa='$id_siswa'";
$query = mysqli_query($db,$sql);
$siswa = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query)<1){
    die('Gagal menemukan data...');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT SISWA - SDN 3 MARGOYOSO</title>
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
                    <a href="list_siswa.php" class="btn-back">
                        <i class="ri-arrow-left-line"></i> Kembali ke Daftar Murid
                    </a>
                </div>
            </div>

            <div class="section-title">
                <h2>Edit Data Siswa</h2>
                <p>Perbarui data akademik dan biodata murid di bawah ini</p>
            </div>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'duplicate'): ?>
                <div class="alert alert-error">
                    <i class="ri-error-warning-line"></i> Gagal menyimpan: ID Siswa <strong><?php echo htmlspecialchars($_GET['id']); ?></strong> sudah digunakan oleh siswa lain!
                </div>
            <?php endif; ?>

            <form action="proses_edit_siswa.php" method="POST">
                <fieldset>
                    <input type="hidden" name="id_tujuan" value="<?php echo htmlspecialchars($siswa["id_siswa"]); ?>">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="id_siswa">ID SISWA (4 DIGIT) :</label>
                            <input type="text" name="id_siswa" id="id_siswa" value="<?php echo htmlspecialchars($siswa['id_siswa'])?>" maxlength="4" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_guru">GURU PENGAMPU / WALI KELAS :</label>
                            <select name="id_guru" id="id_guru" required>
                                <?php
                                $sql_id_guru = "SELECT * FROM data_guru";
                                $query_id_guru = mysqli_query($db,$sql_id_guru);
                                while($guru = mysqli_fetch_array($query_id_guru)){
                                    echo "<option value='".htmlspecialchars($guru['id_guru'])."'";
                                    echo ($guru['id_guru']==$siswa['id_guru']) ? "selected" : "";
                                    echo ">";
                                    echo htmlspecialchars($guru['id_guru']) . " - " . htmlspecialchars($guru['nama']);
                                    echo "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama">NAMA LENGKAP :</label>
                        <input type="text" name="nama" id="nama" placeholder="nama lengkap" value="<?php echo htmlspecialchars($siswa["nama"])?>" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">ALAMAT TINGGAL :</label>
                        <textarea name="alamat" id="alamat" required><?php echo htmlspecialchars($siswa["alamat"])?></textarea>
                    </div>

                    <div class="form-group">
                        <label>JENIS KELAMIN :</label>
                        <?php $jenis_kelamin = trim($siswa["jenis_kelamin"]); ?>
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

                    <div class="form-actions">
                        <a href="list_siswa.php" class="btn btn-secondary">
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