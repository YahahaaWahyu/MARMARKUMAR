<?php
include("../config.php");
if(isset($_POST['tambahkan'])){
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

    $sql = "INSERT INTO statistik_siswa (id_siswa,semester,PAI,PKN,bahasa_indonesia,IPAS,matematika,bahasa_jawa,bahasa_inggris,SBK,PJOK) VALUE ('$id_siswa','$semester','$PAI','$PKN','$bahasa_indonesia','$IPAS','$matematika','$bahasa_jawa','$bahasa_inggris','$SBK','$PJOK')";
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