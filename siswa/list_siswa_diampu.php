<?php
include("../config.php");

if (!isset($_GET['id_guru'])) {
    header("Location: ../guru/list_guru.php");
    exit;
}

$id_guru = $_GET['id_guru'];

// Ambil informasi guru
$sql_guru = "SELECT * FROM data_guru WHERE id_guru = '$id_guru'";
$query_guru = mysqli_query($db, $sql_guru);
$guru = mysqli_fetch_assoc($query_guru);

if (!$guru) {
    die("Guru tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Siswa Diampu - SDN 3 Margoyoso</title>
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
                        <a href="../guru/list_guru.php" class="btn-back">
                            <i class="ri-arrow-left-line"></i> Kembali ke Daftar Guru
                        </a>
                    </div>
                    <a href="../siswa/add_siswa.php" class="btn btn-primary">
                        <i class="ri-user-add-line"></i> Tambah Murid Baru
                    </a>
                </div>

                <div class="section-title">
                    <h2>Daftar Siswa Diampu</h2>
                    <p>Wali Kelas / Guru Pengampu: <strong><?php echo htmlspecialchars($guru['nama']); ?></strong> (<?php echo htmlspecialchars($guru['jabatan']); ?>)</p>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Siswa</th>
                                <th>ID Guru Pengampu</th>
                                <th>Nama Lengkap</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Statistik Nilai</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query siswa yang diampu oleh guru ini
                            $sql = "SELECT * FROM data_siswa WHERE id_guru = '$id_guru'";
                            $query = mysqli_query($db, $sql);
                            
                            while($siswa = mysqli_fetch_array($query)){
                                $genderBadge = (trim($siswa['jenis_kelamin']) == 'Laki-Laki' || trim($siswa['jenis_kelamin']) == 'Laki Laki' || trim($siswa['jenis_kelamin']) == 'Laki-laki') ? 'badge-laki' : 'badge-perempuan';
                                
                                echo "<tr>";
                                echo "<td><code class='id-tag'>" . htmlspecialchars($siswa['id_siswa']) . "</code></td>";
                                echo "<td><span class='badge badge-neutral'>" . htmlspecialchars($siswa['id_guru']) . "</span></td>";
                                echo "<td style='font-weight: 600; color: var(--text-primary);'>" . htmlspecialchars($siswa['nama']) . "</td>";
                                echo "<td>" . htmlspecialchars($siswa['alamat']) . "</td>";
                                echo "<td><span class='badge " . $genderBadge . "'>" . htmlspecialchars($siswa['jenis_kelamin']) . "</span></td>";
                                echo "<td><a href='../nilai/list_nilai.php?id_siswa=" . urlencode($siswa['id_siswa']) . "' class='badge badge-info'><i class='ri-bar-chart-line'></i> Statistik Nilai</a></td>";
                                echo "<td style='text-align: center;'>
                                    <div style='display: inline-flex; gap: 0.5rem;'>
                                        <a href='edit_siswa.php?id_siswa=" . urlencode($siswa['id_siswa']) . "' class='btn-action btn-action-edit' title='Edit Data'><i class='ri-edit-line'></i> Edit</a>
                                        <a href='hapus_siswa.php?id_siswa=" . urlencode($siswa['id_siswa']) . "' class='btn-action btn-action-delete' title='Hapus Data' onclick='return confirm(\"Apakah Anda yakin ingin menghapus siswa ini?\")'><i class='ri-delete-bin-line'></i> Hapus</a>
                                    </div>
                                </td>";
                                echo "</tr>";
                            }    
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-summary">
                    <span>Total Siswa Diampu: <strong><?php echo mysqli_num_rows($query); ?></strong> murid</span>
                </div>
            </main>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span>SDN 3 Margoyoso Kalinyamatan Jepara</span>. Hak Cipta Dilindungi.</p>
        </footer>
    </body>
</html>