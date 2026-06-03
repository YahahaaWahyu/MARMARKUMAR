<?php 
include("../config.php"); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAMBAH GURU - SDN 3 MARGOYOSO</title>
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
                <h2>Tambah Guru Baru</h2>
                <p>Lengkapi formulir di bawah ini untuk menambahkan tenaga pendidik baru</p>
            </div>

            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'duplicate'): ?>
                    <div class="alert alert-error">
                        <i class="ri-error-warning-line"></i> Gagal menambahkan: ID Guru <strong><?php echo htmlspecialchars($_GET['id']); ?></strong> sudah digunakan!
                    </div>
                <?php elseif($_GET['status'] == 'duplicate_role'): ?>
                    <div class="alert alert-error">
                        <i class="ri-error-warning-line"></i> Gagal menambahkan: Jabatan <strong><?php echo htmlspecialchars($_GET['role']); ?></strong> sudah terisi oleh guru lain!
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <form action="proses_add_guru.php" method="POST">
                <fieldset>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="id_guru">ID GURU (4 DIGIT) :</label>
                            <input type="text" name="id_guru" id="id_guru" value="G" placeholder="Contoh: G001" maxlength="4" required >
                        </div>
                        
                        <div class="form-group">
                            <label for="nama">NAMA LENGKAP :</label>
                            <input type="text" name="nama" id="nama" placeholder="Nama lengkap beserta gelar" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">ALAMAT TINGGAL :</label>
                        <textarea name="alamat" id="alamat" placeholder="Alamat lengkap tempat tinggal saat ini" required></textarea>
                    </div>

                    <div class="form-grid">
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

                        <div class="form-group">
                            <label for="jabatan">JABATAN :</label>
                            <select name="jabatan" id="jabatan" required>
                                <option value="" disabled selected>Pilih Jabatan...</option>
                                <optgroup label="PIMPINAN">
                                    <option>Kepala Sekolah</option>
                                    <option>Wakil Kepala Sekolah</option>
                                </optgroup>
                                <optgroup label="GURU">
                                    <option>Guru Kelas 1</option>
                                    <option>Guru Kelas 2</option>
                                    <option>Guru Kelas 3</option>
                                    <option>Guru Kelas 4</option>
                                    <option>Guru Kelas 5</option>
                                    <option>Guru Kelas 6</option>
                                    <option>Guru Olahraga</option>
                                    <option>Guru Agama</option>
                                </optgroup>
                                <optgroup label="STAFF">
                                    <option>Staf Administrasi</option>
                                    <option>Penjaga Sekolah</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="list_guru.php" class="btn btn-secondary">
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