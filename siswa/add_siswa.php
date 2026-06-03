<?php 
include("../config.php");
$sql = "SELECT * FROM data_guru";
$query = mysqli_query($db,$sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAMBAH SISWA - SDN 3 MARGOYOSO</title>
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
                <h2>Tambah Murid Baru</h2>
                <p>Lengkapi formulir di bawah ini untuk menambahkan data murid baru</p>
            </div>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'duplicate'): ?>
                <div class="alert alert-error">
                    <i class="ri-error-warning-line"></i> Gagal menambahkan: ID Siswa <strong><?php echo htmlspecialchars($_GET['id']); ?></strong> sudah digunakan!
                </div>
            <?php endif; ?>

            <form action="proses_add_siswa.php" method="POST">
                <fieldset>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="id_siswa">ID SISWA (4 DIGIT) :</label>
                            <input type="text" name="id_siswa" id="id_siswa" value="S" placeholder="Contoh: S001" maxlength="4" required >
                        </div>
                        
                        <div class="form-group">
                            <label for="id_guru">GURU PENGAMPU / WALI KELAS :</label>
                            <select name="id_guru" id="id_guru" required>
                                <option value="" disabled selected>Pilih Guru Pengampu...</option>
                                <?php
                                while($guru = mysqli_fetch_array($query)){
                                    echo "<option value='".htmlspecialchars($guru["id_guru"])."'>";
                                    echo htmlspecialchars($guru['id_guru']) . " - " . htmlspecialchars($guru['nama']);
                                    echo "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama">NAMA LENGKAP :</label>
                        <input type="text" name="nama" id="nama" placeholder="Nama lengkap murid" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">ALAMAT TINGGAL :</label>
                        <textarea name="alamat" id="alamat" placeholder="Alamat lengkap tempat tinggal siswa" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>JENIS KELAMIN :</label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="jenis_kelamin" value="Laki-Laki" checked>
                                Laki-Laki
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="jenis_kelamin" value="Perempuan">
                                Perempuan
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="list_siswa.php" class="btn btn-secondary">
                            <i class="ri-close-line"></i> Batal
                        </a>
                        <button type="submit" name="tambahkan" class="btn btn-primary">
                            <i class="ri-save-line"></i> Tambahkan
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