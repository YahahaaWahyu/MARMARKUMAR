<?php
include("../config.php");
if(isset($_GET['id_nilai'])){
    $id_nilai = $_GET['id_nilai'];
    $sql = "DELETE FROM statistik_siswa WHERE id_nilai='$id_nilai'";
    $query = mysqli_query($db,$sql);
    $id_siswa = $_GET['id_siswa'];

    if($query){
        header('Location: list_nilai.php?id_siswa=' .$id_siswa);
    }else{
        die('gagal menghapus...');
    }
}else{
    die("akses dilarang...");
}
?>