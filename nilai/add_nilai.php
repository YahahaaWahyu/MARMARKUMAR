<?php 
include("../config.php");
$id_terpilih = $_GET['id_siswa'];
$sql_siswa = "SELECT * FROM data_siswa WHERE id_siswa = '$id_terpilih'";
$query_siswa = mysqli_query($db, $sql_siswa);
$siswa = mysqli_fetch_assoc($query_siswa);
if(!$siswa) {
    die("Siswa tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAMBAH NILAI - SDN 3 MARGOYOSO</title>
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
                    <a href="list_nilai.php?id_siswa=<?php echo urlencode($id_terpilih); ?>" class="btn-back">
                        <i class="ri-arrow-left-line"></i> Kembali ke Nilai Siswa
                    </a>
                </div>
            </div>

            <div class="section-title">
                <h2>Input Nilai Akademik</h2>
                <p>Murid: <strong><?php echo htmlspecialchars($siswa['nama']); ?></strong> &mdash; ID: <code class="id-tag"><?php echo htmlspecialchars($id_terpilih); ?></code></p>
            </div>

            <form action="proses_add_nilai.php" method="POST">
                <fieldset>
                    <div class="form-grid" style="margin-bottom: 1.5rem;">
                        <div class="form-group">
                            <label for="id_siswa">ID SISWA :</label>
                            <input type="text" name="id_siswa" id="id_siswa" value="<?php echo htmlspecialchars($id_terpilih); ?>" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label>SEMESTER :</label>
                            <div class="radio-group" style="padding: 0.75rem 0;">
                                <label class="radio-label">
                                    <input type="radio" name="semester" value="Ganjil" checked>
                                    Ganjil
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="semester" value="Genap">
                                    Genap
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-section-divider">
                        <i class="ri-book-open-line"></i> Nilai Mata Pelajaran
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="PAI">PAI (Agama) :</label>
                            <input type="number" name="PAI" id="PAI" placeholder="0-100" min="0" max="100" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="PKN">PPKN :</label>
                            <input type="number" name="PKN" id="PKN" placeholder="0-100" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label for="bahasa_indonesia">Bahasa Indonesia :</label>
                            <input type="number" name="bahasa_indonesia" id="bahasa_indonesia" placeholder="0-100" min="0" max="100" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="IPAS">IPAS :</label>
                            <input type="number" name="IPAS" id="IPAS" placeholder="0-100" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label for="matematika">Matematika :</label>
                            <input type="number" name="matematika" id="matematika" placeholder="0-100" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label for="bahasa_jawa">Bahasa Jawa :</label>
                            <input type="number" name="bahasa_jawa" id="bahasa_jawa" placeholder="0-100" min="0" max="100" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="bahasa_inggris">Bahasa Inggris :</label>
                            <input type="number" name="bahasa_inggris" id="bahasa_inggris" placeholder="0-100" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label for="SBK">SBK (Seni) :</label>
                            <input type="number" name="SBK" id="SBK" placeholder="0-100" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label for="PJOK">PJOK (Olahraga) :</label>
                            <input type="number" name="PJOK" id="PJOK" placeholder="0-100" min="0" max="100" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="list_nilai.php?id_siswa=<?php echo urlencode($id_terpilih); ?>" class="btn btn-secondary">
                            <i class="ri-close-line"></i> Batal
                        </a>
                        <button type="submit" name="tambahkan" class="btn btn-primary">
                            <i class="ri-save-line"></i> Simpan Nilai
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