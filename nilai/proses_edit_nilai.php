<?php
include("../config.php");
if(isset($_POST['simpan'])){
    $id_tujuan = $_POST['id_tujuan'];
    $id_siswa = $_POST['id_siswa'];
    $semester = $_POST['semester'];
    $PAI = $_POST['PAI'];
    $PKN = $_POST['PKN'];
    $bahasa_indonesia = $_POST['bahasa_indonesia'];
    $IPAS = $_POST['IPAS'];
    $matematika = $_POST['matematika'];
    $bahasa_jawa = $_POST['bahasa_jawa'];
    $bahasa_inggris = $_POST['bahasa_inggris'];
    $SBK = $_POST['SBK'];
    $PJOK = $_POST['PJOK'];

    $sql = "UPDATE statistik_siswa SET id_siswa='$id_siswa',semester='$semester',PAI='$PAI',PKN='$PKN',bahasa_indonesia='$bahasa_indonesia',IPAS='$IPAS',matematika='$matematika',bahasa_jawa='$bahasa_jawa',bahasa_inggris='$bahasa_inggris',SBK='$SBK',PJOK='$PJOK' WHERE id_nilai='$id_tujuan'";
    $query = mysqli_query($db,$sql);

    if($query){
        header('Location: list_nilai.php?id_siswa='.$id_siswa.'&status=sukses');
    }else{
        header('Location: list_nilai.php?id_siswa='.$id_siswa.'&status=gagal');
    }
}else{
    die("akses dilarang...");
}
?>