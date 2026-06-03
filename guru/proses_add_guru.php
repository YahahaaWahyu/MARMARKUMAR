<?php
include("../config.php");
if(isset($_POST['tambahkan'])){
    $id_guru = $_POST['id_guru'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $jabatan = $_POST['jabatan'];

    // 1. Cek duplikasi ID Guru (Primary Key)
    $cek_id = mysqli_query($db, "SELECT id_guru FROM data_guru WHERE id_guru = '$id_guru'");
    if ($cek_id && mysqli_num_rows($cek_id) > 0) {
        header("Location: add_guru.php?status=duplicate&id=" . urlencode($id_guru));
        exit;
    }

    // 2. Cek duplikasi Kepala Sekolah / Wakil Kepala Sekolah di server-side
    if ($jabatan == 'Kepala Sekolah') {
        $cek_kepsek = mysqli_query($db, "SELECT id_guru FROM data_guru WHERE jabatan = 'Kepala Sekolah'");
        if ($cek_kepsek && mysqli_num_rows($cek_kepsek) > 0) {
            header("Location: add_guru.php?status=duplicate_role&role=Kepala Sekolah");
            exit;
        }
    }elseif ($jabatan == 'Wakil Kepala Sekolah') {
        $cek_wakil = mysqli_query($db, "SELECT id_guru FROM data_guru WHERE jabatan = 'Wakil Kepala Sekolah'");
        if ($cek_wakil && mysqli_num_rows($cek_wakil) > 0) {
            header("Location: add_guru.php?status=duplicate_role&role=Wakil Kepala Sekolah");
            exit;
        }
    }

    $sql = "INSERT INTO data_guru (id_guru,nama,alamat,jenis_kelamin,jabatan) VALUE ('$id_guru','$nama','$alamat','$jenis_kelamin','$jabatan')";
    $query = mysqli_query($db,$sql);

    if($query){
        header('Location: list_guru.php?status=sukses');
    }else{
        header('Location: list_guru.php?status=gagal');
    }
}else{
    die("akses dilarang...");
}
?>