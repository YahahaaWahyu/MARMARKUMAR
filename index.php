<?php include("config.php");

// Query total guru
$sql_guru = "SELECT id_guru FROM data_guru";
$query_guru = mysqli_query($db, $sql_guru);
$total_guru = $query_guru ? mysqli_num_rows($query_guru) : 0;

// Query total murid
$sql_siswa = "SELECT id_siswa FROM data_siswa";
$query_siswa = mysqli_query($db, $sql_siswa);
$total_siswa = $query_siswa ? mysqli_num_rows($query_siswa) : 0;
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SDN 3 MARGOYOSO KALINYAMATAN JEPARA</title>
        <link rel="stylesheet" href="style.css?v=1.3">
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

            <main>
                <!-- Stats Grid -->
                <section class="stats-grid">
                    <div class="stat-card guru">
                        <div class="stat-icon">
                            <i class="ri-presentation-line"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $total_guru; ?></h3>
                            <p>Guru Aktif</p>
                        </div>
                    </div>

                    <div class="stat-card siswa">
                        <div class="stat-icon">
                            <i class="ri-user-5-line"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $total_siswa; ?></h3>
                            <p>Siswa Terdaftar</p>
                        </div>
                    </div>
                </section>

                <!-- Navigation Cards Grid -->
                <section class="menu-grid">
                    <!-- Guru Card -->
                    <div class="menu-card guru">
                        <div class="card-top">
                            <div class="card-icon">
                                <i class="ri-contacts-book-2-line"></i>
                            </div>
                            <h2>Data Guru</h2>
                            <p>Kelola data pendidik, biodata lengkap, jabatan, serta daftar siswa yang diampu.</p>
                        </div>
                        <div class="card-actions">
                            <a href="guru/list_guru.php" class="btn btn-primary">
                                <i class="ri-list-check"></i> Lihat Daftar Guru
                            </a>
                            <a href="guru/add_guru.php" class="btn btn-secondary">
                                <i class="ri-user-add-line"></i> Tambah Guru Baru
                            </a>
                        </div>
                    </div>

                    <!-- Siswa Card -->
                    <div class="menu-card siswa">
                        <div class="card-top">
                            <div class="card-icon">
                                <i class="ri-graduation-cap-line"></i>
                            </div>
                            <h2>Data Murid</h2>
                            <p>Kelola data lengkap murid, alamat, data akademik, serta detail nilai mata pelajaran.</p>
                        </div>
                        <div class="card-actions">
                            <a href="siswa/list_siswa.php" class="btn btn-primary">
                                <i class="ri-list-check"></i> Lihat Daftar Murid
                            </a>
                            <a href="siswa/add_siswa.php" class="btn btn-secondary">
                                <i class="ri-user-add-line"></i> Tambah Murid Baru
                            </a>
                        </div>
                    </div>
                </section>
            </main>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span>SDN 3 Margoyoso Kalinyamatan Jepara</span>. Hak Cipta Dilindungi.</p>
        </footer>
    </body>
</html>
