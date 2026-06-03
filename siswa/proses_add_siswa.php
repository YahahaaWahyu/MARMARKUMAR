<?php
include("../config.php");
if(isset($_POST['tambahkan'])){
    $id_siswa = $_POST['id_siswa'];
    $id_guru = $_POST['id_guru'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    // Cek duplikasi ID Siswa (Primary Key)
    $cek_id = mysqli_query($db, "SELECT id_siswa FROM data_siswa WHERE id_siswa = '$id_siswa'");
    if ($cek_id && mysqli_num_rows($cek_id) > 0) {
        header("Location: add_siswa.php?status=duplicate&id=" . urlencode($id_siswa));
        exit;
    }

    $sql = "INSERT INTO data_siswa (id_siswa,id_guru,nama,alamat,jenis_kelamin) VALUE ('$id_siswa','$id_guru','$nama','$alamat','$jenis_kelamin')";
    $query = mysqli_query($db,$sql);

    if($query){
        header('Location: list_siswa.php?status=sukses');
    }else{
        header('Location: list_siswa.php?status=gagal');
    }
}else{
    die("akses dilarang...");
}
?>