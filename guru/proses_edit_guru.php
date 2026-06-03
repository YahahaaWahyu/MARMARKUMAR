<?php
include("../config.php");
if(isset($_POST['simpan'])){
    $id_tujuan = $_POST['id_tujuan'];
    $id_guru = $_POST['id_guru'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $jabatan = $_POST['jabatan'];

    // 1. Cek duplikasi ID Guru jika ID diubah
    if ($id_guru !== $id_tujuan) {
        $cek_id = mysqli_query($db, "SELECT id_guru FROM data_guru WHERE id_guru = '$id_guru'");
        if ($cek_id && mysqli_num_rows($cek_id) > 0) {
            header("Location: edit_guru.php?id_guru=" . urlencode($id_tujuan) . "&status=duplicate&id=" . urlencode($id_guru));
            exit;
        }
    }

    // 2. Cek duplikasi jabatan Kepala Sekolah / Wakil Kepala Sekolah jika diubah
    if ($jabatan == 'Kepala Sekolah') {
        $cek_kepsek = mysqli_query($db, "SELECT id_guru FROM data_guru WHERE jabatan = 'Kepala Sekolah' AND id_guru != '$id_tujuan'");
        if ($cek_kepsek && mysqli_num_rows($cek_kepsek) > 0) {
            header("Location: edit_guru.php?id_guru=" . urlencode($id_tujuan) . "&status=duplicate_role&role=Kepala Sekolah");
            exit;
        }
    }elseif ($jabatan == 'Wakil Kepala Sekolah') {
        $cek_wakil = mysqli_query($db, "SELECT id_guru FROM data_guru WHERE jabatan = 'Wakil Kepala Sekolah' AND id_guru != '$id_tujuan'");
        if ($cek_wakil && mysqli_num_rows($cek_wakil) > 0) {
            header("Location: edit_guru.php?id_guru=" . urlencode($id_tujuan) . "&status=duplicate_role&role=Wakil Kepala Sekolah");
            exit;
        }
    }

    // Matikan pemeriksaan foreign key sementara untuk mengizinkan update Primary Key
    mysqli_query($db, "SET FOREIGN_KEY_CHECKS=0");

    // 1. Update id_guru di tabel data_siswa (child table) agar tetap sinkron
    $sql_siswa = "UPDATE data_siswa SET id_guru='$id_guru' WHERE id_guru='$id_tujuan'";
    mysqli_query($db, $sql_siswa);

    // 2. Update data di tabel data_guru (parent/utama)
    $sql = "UPDATE data_guru SET id_guru='$id_guru', nama='$nama', alamat='$alamat', jenis_kelamin='$jenis_kelamin', jabatan='$jabatan' WHERE id_guru='$id_tujuan'";
    $query = mysqli_query($db, $sql);

    // Aktifkan kembali pemeriksaan foreign key
    mysqli_query($db, "SET FOREIGN_KEY_CHECKS=1");

    if($query){
        header('Location: list_guru.php');
    }else{
        die('gagal menyimpan perubahan: ' . mysqli_error($db));
    }
}else{
    die("akses dilarang...");
}
?>