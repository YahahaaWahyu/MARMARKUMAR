<?php 
include("../config.php"); 
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DATA GURU SDN 3 MARGOYOSO</title>
        <link rel="stylesheet" href="../style.css?v=1.3">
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
                        <a href="../index.php" class="btn-back">
                            <i class="ri-arrow-left-line"></i> Kembali ke Menu Utama
                        </a>
                    </div>
                    <a href="add_guru.php" class="btn btn-primary">
                        <i class="ri-user-add-line"></i> Tambah Guru Baru
                    </a>
                </div>

                <div class="section-title">
                    <h2>Biodata Guru</h2>
                    <p>Kelola seluruh data pendidik dan staf administrasi sekolah</p>
                </div>

                <?php if(isset($_GET['status'])): ?>
                <div class="alert <?php echo $_GET['status']=='sukses' ? 'alert-success' : 'alert-error'; ?>">
                    <i class="<?php echo $_GET['status']=='sukses' ? 'ri-checkbox-circle-line' : 'ri-error-warning-line'; ?>"></i>
                    <?php echo $_GET['status']=='sukses' ? 'Proses berhasil diselesaikan.' : 'Terjadi kesalahan dalam memproses data.'; ?>
                </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Guru</th>
                                <th>Nama Lengkap</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Jabatan</th>
                                <th>Siswa Diampu</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM data_guru";
                            $query = mysqli_query($db, $sql);
                            
                            while($guru = mysqli_fetch_array($query)){
                                $genderBadge = (trim($guru['jenis_kelamin']) == 'Laki-Laki' || trim($guru['jenis_kelamin']) == 'Laki Laki' || trim($guru['jenis_kelamin']) == 'Laki-laki') ? 'badge-laki' : 'badge-perempuan';
                                
                                echo "<tr>";
                                echo "<td><code class='id-tag'>" . htmlspecialchars($guru['id_guru']) . "</code></td>";
                                echo "<td style='font-weight: 600; color: var(--text-primary);'>" . htmlspecialchars($guru['nama']) . "</td>";
                                echo "<td>" . htmlspecialchars($guru['alamat']) . "</td>";
                                echo "<td><span class='badge " . $genderBadge . "'>" . htmlspecialchars($guru['jenis_kelamin']) . "</span></td>";
                                echo "<td><span class='badge badge-neutral'>" . htmlspecialchars($guru['jabatan']) . "</span></td>";
                                echo "<td><a href='../siswa/list_siswa_diampu.php?id_guru=" . urlencode($guru['id_guru']) . "' class='badge badge-info'><i class='ri-team-line'></i> Lihat Siswa</a></td>";
                                echo "<td style='text-align: center;'>
                                    <div style='display: inline-flex; gap: 0.5rem;'>
                                        <a href='edit_guru.php?id_guru=" . urlencode($guru['id_guru']) . "' class='btn-action btn-action-edit' title='Edit Data'><i class='ri-edit-line'></i> Edit</a>
                                        <a href='hapus_guru.php?id_guru=" . urlencode($guru['id_guru']) . "' class='btn-action btn-action-delete' title='Hapus Data' onclick='return confirm(\"Apakah Anda yakin ingin menghapus guru ini?\")'><i class='ri-delete-bin-line'></i> Hapus</a>
                                    </div>
                                </td>";
                                echo "</tr>";
                            }    
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-summary">
                    <span>Total Tenaga Pendidik: <strong><?php echo mysqli_num_rows($query); ?></strong> orang</span>
                </div>
            </main>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span>SDN 3 Margoyoso Kalinyamatan Jepara</span>. Hak Cipta Dilindungi.</p>
        </footer>
    </body>
</html>