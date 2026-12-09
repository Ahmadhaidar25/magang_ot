<?php 
error_reporting(0);
session_start();
if(!empty($_SESSION['data'])){
	require '../../config.php';

	// Surat Masuk
	if(!empty($_GET['srt_masuk'])){
		set_time_limit(0);
		$allowedImageType = array("image/gif",   "image/JPG",   "image/jpeg",   "image/pjpeg",   "image/png",   "image/x-png"  );
		
		if ($_FILES['foto']["error"] > 0) {
			$output['error']= "Error in File";
		} elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
			// echo "You can only upload JPG, PNG and GIF file";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			// echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}else{
			$target_path = '../../assets/img/srt_masuk/';
			$target_path = $target_path . basename( $_FILES['foto']['name']); 
			if (file_exists("$target_path")){ 
				// echo "<font face='Verdana' size='2' >Ini Terjadi Karena Telah Masuk Nama File Yang Sama,
				// <br> Silahkan Rename File terlebih dahulu<br>";

			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

				}elseif(move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)){
					//post foto lama
				$foto2 = $_POST['foto2'];
				//remove foto di direktori
				unlink('../../assets/img/srt_masuk/'.$foto2.'');
			}
		}
		$no_surat = $_POST['no_surat'];
		$tgl_surat = $_POST['tgl_surat'];
		$tgl_terima = $_POST['tgl_terima'];
		$kantor_pol = $_POST['kantor_pol'];
		$keterangan = $_POST['keterangan'];
		$foto = $_FILES['foto']['name'];
		

		$data[] = $no_surat;
		$data[] = $kantor_pol;
		$data[] = $tgl_surat;
		$data[] = $tgl_terima;
		$data[] = $keterangan;
		$data[] = $foto;
		$sql = 'INSERT INTO srt_masuk (no_surat,kantor_pol,tgl_surat,tgl_terima,keterangan,foto) 
			    VALUES (?,?,?,?,?,?) ';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=srt_masuk&success=tambah-data"</script>';
	}


	// Surat Keluar
	if(!empty($_GET['srt_keluar'])){
		set_time_limit(0);
		$allowedImageType = array("image/gif",   "image/JPG",   "image/jpeg",   "image/pjpeg",   "image/png",   "image/x-png"  );
		
		if ($_FILES['foto']["error"] > 0) {
			$output['error']= "Error in File";
		} elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
			// echo "You can only upload JPG, PNG and GIF file";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			// echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}else{
			$target_path = '../../assets/img/srt_keluar/';
			$target_path = $target_path . basename( $_FILES['foto']['name']); 
			if (file_exists("$target_path")){ 
				// echo "<font face='Verdana' size='2' >Ini Terjadi Karena Telah Masuk Nama File Yang Sama,
				// <br> Silahkan Rename File terlebih dahulu<br>";

			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

				}elseif(move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)){
					//post foto lama
				$foto2 = $_POST['foto2'];
				//remove foto di direktori
				unlink('../../assets/img/srt_keluar/'.$foto2.'');
			}
		}
		// $no_surat = $_POST['no_surat'];
		$id_ot = $_POST['id_ot'];
		$tgl_surat = $_POST['tgl_surat'];
		$tujuan = $_POST['tujuan'];
		$ket = $_POST['ket'];
		$foto = $_FILES['foto']['name'];
		$created 		= $_SESSION['data']['nip'];
		
		$no_surat_terakhir = "";
		$get_no = "SELECT MAX(no_surat) no_surat FROM srt_keluar";
		$row = $config -> prepare($get_no);
		$row -> execute();
		$hasils = $row -> fetch();
		if($hasils['no_surat']){
			$nilai_kode = substr($hasils['no_surat'], 6, 4);
			$no_surat = (int) $nilai_kode;
			$no_surat += 1;
			$no_surat_otomatis = "462.1/" . str_pad($no_surat, 4, "0", STR_PAD_LEFT) ."/Dinsos/". date('Y');
		}else{
			$no_surat_otomatis = "462.1/0001/Dinsos/" . date('Y');
		}
		$data[] = $no_surat_otomatis;
		$data[] = $id_ot;
		$data[] = $tgl_surat;
		$data[] = $tujuan;
		$data[] = $ket;
		$data[] = $foto;
		$data[] = $created;
		$sql = 'INSERT INTO srt_keluar (no_surat, id_ot, tgl_surat, tujuan, ket, foto, created) 
			    VALUES (?,?,?,?,?,?,?) ';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=srt_keluar&success=tambah-data"</script>';
	}



	// Orang Terlantar
	if(!empty($_GET['ot'])){
		set_time_limit(0);
		// var_dump($_FILES['foto']);die;
		$allowedImageType = array("image/gif",   "image/JPG",   "image/jpeg",   "image/pjpeg",   "image/png",   "image/x-png"  );
		
		if ($_FILES['foto']["error"] > 0) {
			$output['error']= "Error in File";
		} elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
			// echo "You can only upload JPG, PNG and GIF file";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			// echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}else{
			$target_path = '../../assets/img/ot/';
			$target_path = $target_path . basename( $_FILES['foto']['name']); 
			if (file_exists("$target_path")){ 
				// echo "<font face='Verdana' size='2' >Ini Terjadi Karena Telah Masuk Nama File Yang Sama,
				// <br> Silahkan Rename File terlebih dahulu<br>";

			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

				}elseif(move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)){
					//post foto lama
				$foto2 = $_POST['foto2'];
				//remove foto di direktori
				unlink('../../assets/img/ot/'.$foto2.'');
			}
		}
		
		$no_surat = $_POST['no_surat'];
		$id_ot 	= $_POST['id_ot'];
		$nama 	= $_POST['nama'];
		$jk_ot 	= $_POST['jk_ot'];
		$tmp_lahir = $_POST['tmp_lahir'];
		$tgl_lahir = $_POST['tgl_lahir'];
		$agama 	= $_POST['agama'];
		$sts_nikah = $_POST['sts_nikah'];
		$pekerjaan = $_POST['pekerjaan'];
		$alamat		= $_POST['alamat'];
		$kode 		= $_POST['kode'];
		$created 		= $_SESSION['data']['nip'];
		$sts_wilayah = 0;
		if(substr($kode, 0, 2) == '32'){
			$sts_wilayah = 1;
		} else {
			$sts_wilayah = 2;
		}
		$foto = $_FILES['foto']['name'];
		
		$data[] = $id_ot;
		$data[] = $no_surat;
		$data[] = $nama;
		$data[] = $jk_ot;
		$data[] = $tmp_lahir;
		$data[] = $tgl_lahir;
		$data[] = $agama;
		$data[] = $sts_nikah;
		$data[] = $pekerjaan;
		$data[] = $alamat;
		$data[] = $foto;
		$data[] = $kode;
		$data[] = $sts_wilayah;
		$data[] = $created;

		// Validasi ID OT dan NO Surat
		$query_cek = "SELECT * FROM ot where id_ot='$id_ot' OR no_surat='$no_surat'";
		$val = $config -> prepare($query_cek);
		$val -> execute();
		$hasil = $val -> fetch();
		
		if($hasil){
			echo '<script>window.location="../../index.php?page=ot&warning=tambah-data"</script>';
		}else{

		// tambah
		$sql = 'INSERT INTO `ot` (`id_ot`, `no_surat`, `nama`, `jk_ot`, `tmpt_lahir`, `tgl_lahir`, `agama`, `sts_nikah`, `pekerjaan`, `alamat`, `foto`, `kode` , `sts_wilayah`, `created`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
		$row = $config -> prepare($sql);
		$cek = $row -> execute($data);
		echo '<script>window.location="../../index.php?page=ot&success=tambah-data"</script>';
	}
	}
		
	// Pegawai
	if(!empty($_GET['pegawai'])){
		set_time_limit(0);
		// var_dump($_FILES['foto']);die;
		$allowedImageType = array("image/gif",   "image/JPG",   "image/jpeg",   "image/pjpeg",   "image/png",   "image/x-png"  );
		
		if ($_FILES['foto']["error"] > 0) {
			$output['error']= "Error in File";
		} elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
			// echo "You can only upload JPG, PNG and GIF file";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			// echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}else{
			$target_path = '../../assets/img/pegawai/';
			$target_path = $target_path . basename( $_FILES['foto']['name']); 
			if (file_exists("$target_path")){ 
				// echo "<font face='Verdana' size='2' >Ini Terjadi Karena Telah Masuk Nama File Yang Sama,
				// <br> Silahkan Rename File terlebih dahulu<br>";

			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

				}elseif(move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)){
					//post foto lama
				$foto2 = $_POST['foto2'];
				//remove foto di direktori
				unlink('../../assets/img/pegawai/'.$foto2.'');
			}
		}
		
		$nip = $_POST['nip'];
		$nm_pegawai 	= $_POST['nm_pegawai'];
		$jk 	= $_POST['jk'];
		$tmpt_lahir = $_POST['tmpt_lahir'];
		$tgl_lahir = $_POST['tgl_lahir'];
		$jabatan 	= $_POST['jabatan'];
		$alamat = $_POST['alamat'];
		$kode 		= $_POST['kode'];
		$foto = $_FILES['foto']['name'];

		
		$data[] = $nip;
		$data[] = $nm_pegawai;
		$data[] = $jk;
		$data[] = $tgl_lahir;
		$data[] = $tmpt_lahir;
		$data[] = $jabatan;
		$data[] = $alamat;
		$data[] = $foto;
		$data[] = $kode;
		$sql = 'INSERT INTO `pegawai` (`nip`, `nm_pegawai`, `jk`, `tgl_lahir` , `tmpt_lahir`, `jabatan`, `alamat`, `foto`, `kode`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
		$row = $config -> prepare($sql);
		$cek = $row -> execute($data);
		echo '<script>window.location="../../index.php?page=pegawai&success=tambah-data"</script>';
	}


	// User
	if(!empty($_GET['user'])){
		$nip = $_POST['nip'];
		$level = $_POST['level'];
		$pass = md5($_POST['pass']);

		$data[] = $nip;
		$data[] = $pass;
		$data[] = $level;

		$sql = 'INSERT INTO `user` (`nip`, `pass`, `level`) VALUES (?, ?, ?)';
		$row = $config -> prepare($sql);
		$cek = $row -> execute($data);
		echo '<script>window.location="../../index.php?page=user&success=tambah-data"</script>';
	}
	
}