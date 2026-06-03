<?php
include("../config.php");
if(isset($_GET['id_siswa'])){
    $id_siswa = $_GET['id_siswa'];
    
    # Cek dependencies in statistik_siswa (grades) first to prevent constraint errors
    mysqli_query($db, "DELETE FROM statistik_siswa WHERE id_siswa='$id_siswa'");

    $sql = "DELETE FROM data_siswa WHERE id_siswa='$id_siswa'";
    $query = mysqli_query($db,$sql);

    if($query){
        $redirectTo = (isset($_GET['from']) && !empty($_GET['from'])) ? $_GET['from'] . '.php' : 'list_siswa.php';
        header('Location: ' . $redirectTo);
    }else{
        die('gagal menghapus...');
    }
}else{
    die("akses dilarang...");
}
?>