<?php 
include("../config.php"); 
if(!isset($_GET['id_siswa'])){
    header("Location: ../siswa/list_siswa.php");
    exit;
}
$id_siswa = $_GET['id_siswa'];
$sql_siswa = "SELECT * FROM data_siswa WHERE id_siswa = '$id_siswa'";
$query_siswa = mysqli_query($db, $sql_siswa);
$siswa = mysqli_fetch_assoc($query_siswa);
if(!$siswa){
    die("Data siswa tidak ditemukan...");
}

// Fetch all grades for this student
$sql_nilai = "SELECT * FROM statistik_siswa WHERE id_siswa = '$id_siswa'";
$query_nilai = mysqli_query($db, $sql_nilai);
$daftar_nilai = [];
while($row = mysqli_fetch_assoc($query_nilai)) {
    $daftar_nilai[] = $row;
}
$total_laporan = count($daftar_nilai);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>STATISTIK SISWA - SDN 3 MARGOYOSO</title>
        <link rel="stylesheet" href="../style.css?v=1.3">
        <!-- Remix Icon CDN -->
        <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        <a href="../siswa/list_siswa.php" class="btn-back">
                            <i class="ri-arrow-left-line"></i> Kembali ke Daftar Murid
                        </a>
                    </div>
                    <a href="add_nilai.php?id_siswa=<?php echo urlencode($id_siswa); ?>" class="btn btn-primary" style="width:auto;">
                        <i class="ri-add-line"></i> Tambahkan Nilai Siswa
                    </a>
                </div>

                <div class="section-title">
                    <h2>Statistik &amp; Transkrip Nilai</h2>
                    <p>Murid: <strong><?php echo htmlspecialchars($siswa['nama']); ?></strong> &mdash; ID: <code class="id-tag"><?php echo htmlspecialchars($siswa['id_siswa']); ?></code></p>
                </div>

                <?php if($total_laporan > 0): ?>
                <!-- Visualisasi Diagram Batang -->
                <div class="chart-dashboard">
                    <div class="chart-main-card">
                        <h3 style="font-size: 1.1rem; color: var(--primary); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; font-weight: 700;">
                            <i class="ri-bar-chart-2-fill" style="color: var(--primary-light);"></i> Diagram Batang Perbandingan Nilai Mata Pelajaran
                        </h3>
                        <div style="position: relative; height: 320px; width: 100%;">
                            <canvas id="chartNilai"></canvas>
                        </div>
                    </div>
                    
                    <div class="chart-sidebar">
                        <?php
                        foreach($daftar_nilai as $nilai) {
                            $total = $nilai['PAI'] + $nilai['PKN'] + $nilai['bahasa_indonesia'] + $nilai['IPAS'] + $nilai['matematika'] + $nilai['bahasa_jawa'] + $nilai['bahasa_inggris'] + $nilai['SBK'] + $nilai['PJOK'];
                            $average = round($total / 9, 1);
                            $scores = [$nilai['PAI'], $nilai['PKN'], $nilai['bahasa_indonesia'], $nilai['IPAS'], $nilai['matematika'], $nilai['bahasa_jawa'], $nilai['bahasa_inggris'], $nilai['SBK'], $nilai['PJOK']];
                            $highest = max($scores);
                            $lowest = min($scores);
                            $accentColor = $nilai['semester'] == 'Ganjil' ? 'var(--primary-light)' : 'var(--accent)';
                            $badgeClass = $nilai['semester'] == 'Ganjil' ? 'badge-laki' : 'badge-perempuan';
                            ?>
                            <div class="chart-info-card" style="border-left: 4px solid <?php echo $accentColor; ?>;">
                                <h4 style="font-size: 0.95rem; color: var(--text-primary); margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-weight: 700;">
                                    <span>Semester <?php echo htmlspecialchars($nilai['semester']); ?></span>
                                    <span class="badge <?php echo $badgeClass; ?>" style="font-size: 0.7rem;">
                                        Rata-rata: <?php echo $average; ?>
                                    </span>
                                </h4>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; font-size: 0.8rem; color: var(--text-secondary);">
                                    <div style="background: #f8fafc; padding: 0.5rem; border-radius: var(--radius-xs); text-align: center; border: 1px solid #f1f5f9;">
                                        <span style="display: block; font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 0.15rem;">Tertinggi</span>
                                        <strong style="font-size: 1.15rem; color: #16a34a; font-weight: 800;"><?php echo $highest; ?></strong>
                                    </div>
                                    <div style="background: #f8fafc; padding: 0.5rem; border-radius: var(--radius-xs); text-align: center; border: 1px solid #f1f5f9;">
                                        <span style="display: block; font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 0.15rem;">Terendah</span>
                                        <strong style="font-size: 1.15rem; color: #ef4444; font-weight: 800;"><?php echo $lowest; ?></strong>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                <?php else: ?>
                <!-- Tampilan jika belum ada nilai -->
                <div style="background: #fff; border: 1px dashed var(--border-strong); border-radius: var(--radius-lg); padding: 3rem 2rem; text-align: center; margin-bottom: 2rem;">
                    <i class="ri-bar-chart-box-line" style="font-size: 3.5rem; color: var(--text-muted); display: block; margin-bottom: 1rem; opacity: 0.7;"></i>
                    <h3 style="font-size: 1.25rem; color: var(--text-primary); margin-bottom: 0.5rem; font-weight: 700;">Visualisasi Nilai Belum Tersedia</h3>
                    <p style="color: var(--text-secondary); max-width: 420px; margin: 0 auto 1.5rem; font-size: 0.95rem;">Silakan tambahkan data nilai akademik terlebih dahulu untuk menampilkan grafik diagram batang perbandingan nilai.</p>
                    <a href="add_nilai.php?id_siswa=<?php echo urlencode($id_siswa); ?>" class="btn btn-primary" style="width: auto; display: inline-flex;">
                        <i class="ri-add-line"></i> Input Nilai Sekarang
                    </a>
                </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Nilai</th>
                                <th>ID Siswa</th>
                                <th>Semester</th>
                                <th>PAI</th>
                                <th>PKN</th>
                                <th>B. Indo</th>
                                <th>IPAS</th>
                                <th>Mtk</th>
                                <th>B. Jawa</th>
                                <th>B. Ing</th>
                                <th>SBK</th>
                                <th>PJOK</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if($total_laporan > 0) {
                                foreach($daftar_nilai as $nilai) {
                                    echo "<tr>";
                                    echo "<td><code class='id-tag'>" . htmlspecialchars($nilai['id_nilai']) . "</code></td>";
                                    echo "<td><span class='badge badge-neutral'>" . htmlspecialchars($nilai['id_siswa']) . "</span></td>";
                                    echo "<td><span class='badge badge-neutral'>" . htmlspecialchars($nilai['semester']) . "</span></td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['PAI']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['PKN']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['bahasa_indonesia']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['IPAS']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['matematika']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['bahasa_jawa']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['bahasa_inggris']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['SBK']) . "</td>";
                                    echo "<td style='font-weight: 600;'>" . htmlspecialchars($nilai['PJOK']) . "</td>";
                                    echo "<td style='text-align: center;'>
                                        <div style='display: inline-flex; gap: 0.4rem;'>
                                            <a href='edit_nilai.php?id_nilai=" . urlencode($nilai['id_nilai']) . "&id_siswa=" . urlencode($id_siswa) . "' class='btn-action btn-action-edit' title='Edit Nilai'><i class='ri-edit-line'></i> Edit</a>
                                            <a href='hapus_nilai.php?id_nilai=" . urlencode($nilai['id_nilai']) . "&id_siswa=" . urlencode($id_siswa) . "' class='btn-action btn-action-delete' title='Hapus Nilai' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data nilai ini?\")'><i class='ri-delete-bin-line'></i> Hapus</a>
                                        </div>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='13' style='text-align: center; color: var(--text-muted); padding: 2rem;'>Belum ada data nilai. Silakan klik tombol 'Tambahkan Nilai Siswa' untuk memulai.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-summary">
                    <span>Total Laporan Nilai Semester: <strong><?php echo $total_laporan; ?></strong> laporan</span>
                </div>
            </main>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span>SDN 3 Margoyoso Kalinyamatan Jepara</span>. Hak Cipta Dilindungi.</p>
        </footer>

        <?php if($total_laporan > 0): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const gradesData = <?php echo json_encode($daftar_nilai); ?>;
                const ctx = document.getElementById('chartNilai').getContext('2d');
                
                const labels = ['PAI', 'PPKN', 'B. Indonesia', 'IPAS', 'Matematika', 'B. Jawa', 'B. Inggris', 'SBK', 'PJOK'];
                const dbFields = ['PAI', 'PKN', 'bahasa_indonesia', 'IPAS', 'matematika', 'bahasa_jawa', 'bahasa_inggris', 'SBK', 'PJOK'];
                
                const datasets = gradesData.map((semesterData) => {
                    const data = dbFields.map(field => Number(semesterData[field]));
                    const isGanjil = semesterData.semester.toLowerCase() === 'ganjil';
                    
                    // Curated colors that look extremely premium
                    const color = isGanjil ? '#16a34a' : '#f59e0b';
                    const hoverColor = isGanjil ? '#15803d' : '#d97706';
                    
                    return {
                        label: `Semester ${semesterData.semester}`,
                        data: data,
                        backgroundColor: color,
                        borderColor: color,
                        borderWidth: 1,
                        borderRadius: 6,
                        hoverBackgroundColor: hoverColor,
                        maxBarThickness: 32
                    };
                });
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: "'Plus Jakarta Sans', sans-serif",
                                        weight: 600,
                                        size: 12
                                    },
                                    color: '#475569'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleFont: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    weight: 700,
                                    size: 13
                                },
                                bodyFont: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 12
                                },
                                padding: 12,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                grid: {
                                    color: '#f1f5f9'
                                },
                                ticks: {
                                    font: {
                                        family: "'Plus Jakarta Sans', sans-serif",
                                        weight: 500
                                    },
                                    color: '#94a3b8'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: "'Plus Jakarta Sans', sans-serif",
                                        weight: 600
                                    },
                                    color: '#475569'
                                }
                            }
                        }
                    }
                });
            });
        </script>
        <?php endif; ?>
    </body>
</html>