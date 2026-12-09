<?php 
session_start();

if(!empty($_SESSION['level'])){
	
	require '../../config.php';
	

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
		$no_surat = $_POST['no_surat'];	
		$id_ot = $_POST['id_ot'];
		$tgl_surat = $_POST['tgl_surat'];
		$tujuan = $_POST['tujuan'];
		$ket = $_POST['ket'];
		$foto = $_FILES['foto']['name'];
		
	if($foto == null){
		$data[] = $no_surat;
		$data[] = $id_ot;
		$data[] = $tgl_surat;
		$data[] = $tujuan;
		$data[] = $ket;
		$data[] = $no_surat;
		
		$sql = 'UPDATE srt_keluar SET no_surat=?, id_ot=?, tgl_surat=?, tujuan=?  ,ket=? WHERE no_surat =?';
		$row = $config -> prepare($sql);
	}else{
		$data[] = $no_surat;
		$data[] = $no_surat_masuk;
		$data[] = $id_ot;
		$data[] = $tgl_surat;
		$data[] = $tujuan;
		$data[] = $ket;
		$data[] = $foto;
		$data[] = $no_surat;
		
		$sql = 'UPDATE srt_keluar SET no_surat=?, no_surat_masuk=?, id_ot=?, tgl_surat=?, tujuan=?, ket=?, foto=? WHERE no_surat =?';
		$row = $config -> prepare($sql);
	}
		$row -> execute($data);

		echo '<script>window.location="../../index.php?page=srt_keluar&edit=edit-data"</script>';
	}

	// Orang Terlantar
	if(!empty($_GET['ot'])){
		set_time_limit(0);
		$allowedImageType = array("image/gif",   "image/JPG",   "image/jpeg",   "image/pjpeg",   "image/png",   "image/x-png"  );
		
		if ($_FILES['foto']["error"] > 0) {
			$output['error']= "Error in File";
		} elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
			echo "You can only upload JPG, PNG and GIF file";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}else{
			$target_path = '../../assets/img/ot/';
			$target_path = $target_path . basename( $_FILES['foto']['name']); 
			if (file_exists("$target_path")){ 
				echo "<font face='Verdana' size='2' >Ini Terjadi Karena Telah Masuk Nama File Yang Sama,
				<br> Silahkan Rename File terlebih dahulu<br>";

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
		$foto = $_FILES['foto']['name'];
		$id_ot_lama 	= $_POST['id_ot_lama'];
		
	if($foto == null){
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
		$data[] = $kode;
		$data[] = $id_ot_lama;
		
		$sql = 'UPDATE ot SET id_ot=?, no_surat =?, nama=?, jk_ot=?, tmpt_lahir=? ,tgl_lahir=? ,agama=? ,sts_nikah=? ,pekerjaan=? ,alamat=? ,kode=? WHERE id_ot =?';
		$row = $config -> prepare($sql);
	}else{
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
		$data[] = $id_ot_lama;
		
		$sql = 'UPDATE ot SET id_ot=?, no_surat =?, nama=?, jk_ot=?, tmpt_lahir=? ,tgl_lahir=? ,agama=? ,sts_nikah=? ,pekerjaan=? ,alamat=? ,foto=? ,kode=? WHERE id_ot =?';
		$row = $config -> prepare($sql);
	}
		$row -> execute($data);

		echo '<script>window.location="../../index.php?page=ot&edit=edit-data"</script>';
	}

	// Pegawai
	if(!empty($_GET['pegawai'])){
		set_time_limit(0);
		$allowedImageType = array("image/gif",   "image/JPG",   "image/jpeg",   "image/pjpeg",   "image/png",   "image/x-png"  );
		
		if ($_FILES['foto']["error"] > 0) {
			$output['error']= "Error in File";
		} elseif (!in_array($_FILES['foto']["type"], $allowedImageType)) {
			echo "You can only upload JPG, PNG and GIF file";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			echo "WARNING !!! Besar Gambar Tidak Boleh Lebih Dari 4 MB";
			echo "<font face='Verdana' size='2' ><BR><BR><BR>
					<a href='../../index.php?page=user'>Back to upform</a><BR>";

		}else{
			$target_path = '../../assets/img/pegawai/';
			$target_path = $target_path . basename( $_FILES['foto']['name']); 
			if (file_exists("$target_path")){ 
				echo "<font face='Verdana' size='2' >Ini Terjadi Karena Telah Masuk Nama File Yang Sama,
				<br> Silahkan Rename File terlebih dahulu<br>";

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
		$alamat		= $_POST['alamat'];
		$kode 		= $_POST['kode'];
		$foto = $_FILES['foto']['name'];
		$nip_lama 	= $_POST['nip_lama'];
		
	if($foto == null){
		$data[] = $nip;
		$data[] = $nm_pegawai;
		$data[] = $jk;
		$data[] = $tmpt_lahir;
		$data[] = $tgl_lahir;
		$data[] = $jabatan;
		$data[] = $alamat;
		$data[] = $kode;
		$data[] = $nip_lama;
		
		$sql = 'UPDATE pegawai SET nip=?,  nm_pegawai=?, jk=?, tmpt_lahir=? ,tgl_lahir=? ,jabatan=?, alamat=? ,kode=? WHERE nip =?';
		$row = $config -> prepare($sql);
	}else{
		$data[] = $nip;
		$data[] = $nm_pegawai;
		$data[] = $jk;
		$data[] = $tmpt_lahir;
		$data[] = $tgl_lahir;
		$data[] = $jabatan;
		$data[] = $alamat;
		$data[] = $foto;
		$data[] = $kode;
		$data[] = $nip_lama;
		
		$sql = 'UPDATE pegawai SET nip=?, nm_pegawai=?, jk=?, tmpt_lahir=? ,tgl_lahir=? ,jabatan=? ,alamat=? ,foto=? ,kode=? WHERE nip =?';
		$row = $config -> prepare($sql);
	}
		$row -> execute($data);

		echo '<script>window.location="../../index.php?page=pegawai&edit=edit-data"</script>';
	}

	// Ganti Password
	if(!empty($_GET['pass'])){
		$pass = md5($_POST['pass']);
		$nip  = $_POST['nip'];
		// var_dump($nip);die;

		$data[]= $pass;
		$data[]= $nip;

		$sql = "UPDATE user SET pass=? WHERE nip=?";
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=user&edit=edit-data"</script>';
	}

	// Ganti Level
	if(!empty($_GET['level'])){
		$level = $_POST['level'];
		$nip  = $_POST['nip'];
		// var_dump($level);die;

		$data[]= $level;
		$data[]= $nip;

		$sql = "UPDATE user SET `level`=? WHERE nip=?";
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=user&edit=edit-data"</script>';
	}


	
		}
