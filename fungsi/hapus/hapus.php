<?php 
session_start();
if(!empty($_SESSION['level'])){
	require '../../config.php';

	if(!empty($_GET['srt_keluar'])){
		$id= $_GET['id_ot'];
		$data[] = $id;
		$sql = 'DELETE FROM srt_keluar WHERE id_ot=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=srt_keluar&&remove=hapus-data"</script>';

	}

	if(!empty($_GET['ot'])){
		$id= $_GET['id_ot'];
		$data[] = $id;
		$sql = 'DELETE FROM ot WHERE id_ot=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=ot&&remove=hapus-data"</script>';

	}

	if(!empty($_GET['pegawai'])){
		$id= $_GET['nip'];
		$data[] = $id;
		$sql = 'DELETE FROM pegawai WHERE nip=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=pegawai&&remove=hapus-data"</script>';

	}

	if(!empty($_GET['user'])){
		$id= $_GET['nip'];
		$data[] = $id;
		$sql = 'DELETE FROM user WHERE nip=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=user&&remove=hapus-data"</script>';
	}

}

