<?php 
include '../config.php';
$db = $config;

if(isset($_POST['no_surat'])){
    $no_surat = $_POST['no_surat'];
    $sql = "SELECT no_surat_masuk FROM srt_keluar WHERE no_surat_masuk = '$no_surat'";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasil = $row -> fetch();
    $r = 0;
    if($hasil){
        $r = 1;
    }else{
        $r = 0;
    }
    echo $r;

} elseif(isset($_POST['id_ot'])){
    $id_ot = $_POST['id_ot'];
    $sql = "SELECT id_ot FROM srt_keluar WHERE id_ot = '$id_ot'";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasil = $row -> fetch();
    $r = 0;
    $res = [];
    if($hasil){
        $res['r'] = 1;
    }else{
        $res['r'] = 0;
        $sql2 = "SELECT * FROM ot";
        $row2 = $db -> prepare($sql2);
        $row2 -> execute();
        $hasil = $row2 -> fetch();
        $res['nama'] = $hasil['nama'];
    }
    echo json_encode($res);

} else{
    $nip = $_POST['nip'];
    $sql = "SELECT nip FROM user WHERE nip = '$nip'";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasil = $row -> fetch();
    $r = 0;
    if($hasil){
        $r = 1;
    }else{
        $r = 0;
    }
    echo $r;
}


?>