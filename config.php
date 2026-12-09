<?php
date_default_timezone_set("Asia/Jakarta");
// error_reporting(0);

	// sesuaikan dengan server anda
	$host 	= 'localhost'; // host server
	$user 	= 'root';  // username server
	$pass 	= ''; // password server, kalau pakai xampp kosongin saja
	$dbname = 'magang'; // nama database anda
	
	try{
		$config = new PDO("mysql:host=$host;dbname=$dbname;", $user,$pass);
		//echo 'sukses';
	}catch(PDOException $e){
		echo 'KONEKSI GAGAL' .$e -> getMessage();
	}
	
	$srt_masuk	= 'fungsi/view/srt_masuk.php'; // direktori fungsi select data
	$srt_keluar = 'fungsi/view/srt_keluar.php'; // direktori fungsi select data
	$user 		= 'fungsi/view/user.php'; // direktori fungsi select data
	$pegawai 	= 'fungsi/view/pegawai.php'; // direktori fungsi select data
	$ot 		= 'fungsi/view/ot.php'; // direktori fungsi select data
?>

