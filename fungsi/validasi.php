<?php 
include '../config.php';
$db = $config;
$no_surat = $_POST['no_surat'];

$sql = "SELECT no_surat FROM ot WHERE no_surat = '$no_surat'";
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
?>