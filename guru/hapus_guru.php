<?php
include("../config.php");
if(isset($_GET['id_guru'])){
    $id_guru = $_GET['id_guru'];
    
    #cek apakah ada siswa yang diajar guru ini,jika ada maka tidak bisa menghapus guru
    $cek_siswa = mysqli_query($db, "SELECT id_siswa FROM data_siswa WHERE id_guru = '$id_guru'");
    if (mysqli_num_rows($cek_siswa) > 0) {
        die("Gagal menghapus: Guru ini masih mengampu siswa. Hapus data siswa terlebih dahulu sebelum menghapus guru.");
    }
    
    $sql = "DELETE FROM data_guru WHERE id_guru='$id_guru'";
    $query = mysqli_query($db,$sql);

    if($query){
        header('Location: list_guru.php');
    }else{
        die('gagal menghapus...');
    }
}else{
    die("akses dilarang...");
}
?>