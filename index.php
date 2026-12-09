<?php 
	@ob_start();
	session_start();

		 if(!empty($_SESSION['data'])){
			require 'config.php';
			include $srt_keluar;
			include $pegawai;
			include $user;
			include $ot;

			$srt_keluar = new srt_keluar($config);
			$pegawai	= new pegawai($config);
			$user		= new user($config);
			$ot			= new ot($config);

			$home = $ot -> ot_id();
			//  admin
				include 'admin/template/header.php';
				include 'admin/template/sidebar.php';
					if(!empty($_GET['page'])){
						include 'admin/module/'.$_GET['page'].'/index.php';
					}else{
						include 'admin/template/home.php';
					}
				include 'admin/template/footer.php';
			// end admin
		}else{
			echo '<script>window.location="login.php";</script>';
		}
?>

