<?php
include("../config.php");
if(isset($_POST['simpan'])){
    $id_tujuan = $_POST['id_tujuan'];
    $id_siswa = $_POST['id_siswa'];
    $id_guru = $_POST['id_guru'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    // Cek duplikasi ID Siswa jika ID diubah
    if ($id_siswa !== $id_tujuan) {
        $cek_id = mysqli_query($db, "SELECT id_siswa FROM data_siswa WHERE id_siswa = '$id_siswa'");
        if ($cek_id && mysqli_num_rows($cek_id) > 0) {
            header("Location: edit_siswa.php?id_siswa=" . urlencode($id_tujuan) . "&status=duplicate&id=" . urlencode($id_siswa));
            exit;
        }
    }

    mysqli_query($db,"SET FOREIGN_KEY_CHECKS=0");

    $sql = "UPDATE data_siswa SET id_siswa='$id_siswa',id_guru='$id_guru',nama='$nama',alamat='$alamat',jenis_kelamin='$jenis_kelamin' WHERE id_siswa='$id_tujuan'";
    $query = mysqli_query($db,$sql);

    mysqli_query($db,"SET FOREIGN_KEY_CHECKS=1");

    if($query){
        header('Location: list_siswa.php?status=sukses');
    }else{
        header('Location: list_siswa.php?status=gagal');
    }
}else{
    die("akses dilarang...");
}
?>