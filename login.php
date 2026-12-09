<?php
	@ob_start();
	session_start();
	if(isset($_POST['login'])){
		require 'config.php';
			
		$user = strip_tags($_POST['nip']);
		$pass = strip_tags($_POST['pass']);
       
		$sql = 'select pegawai.*, user.nip, user.pass, user.level
				from pegawai join user on pegawai.nip = user.nip
                where user.nip =? and user.pass = md5(?)';
        // banding parameter user
        $row = $config->prepare($sql);
       
        // banding query dengan inutan
        $row -> execute(array($user,$pass));
        
        $jum = $row -> rowCount();
		if($jum > 0){
            $hasil = $row -> fetch();
           
            if($hasil['level']=="ADM"){
                $_SESSION['level']="ADM";  

           }else{
               $_SESSION['level']="OP";
           }
           
        //    membuat session data data pegawai
            $_SESSION['data'] = $hasil;			
            // var_dump($_SESSION['data']['nip']);die;
			echo '<script>alert("Login Sukses");window.location="index.php"</script>';
		}else{
			echo '<script>alert("Login Gagal");history.go(-1);</script>';
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DINAS SOSIAL KAB.KARAWANG</title>
	<link rel="stylesheet" type="text/css" href="assets/sweetalert-master/dist/sweetalert.css">
	<script type="text/javascript" src="assets/sweetalert-master/dist/sweetalert.min.js"></script>

<style>
body{
    margin: 0;
    padding: 0;
    background: url(assets/img/ot_3.jpg);
    background-size: cover;
    font-family: sans-serif;
}

.loginBox{
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    width: 350px;
    height: 420px;
    padding: 50px;
    border-radius: 10px;
    box-sizing: border-box;
    background: rgba(0,0,0,.5);
}

.user{
    width: 100px;
    height: 100px;
    /* border-radius: 90%; */
    overflow: hidden;
    position: absolute;
    top: calc(-100px/2);
    left: calc(50% - 50px);
}

h2{
    margin: 0;
    padding: 10px 0 20px;
    color: #efed40;
    text-align: center;
}

.loginBox p{
    margin: 0;
    padding: 0;
    font-weight: bold;
    color: #fff;
}

.loginBox input{
    width: 100%;
    margin-bottom: 20px;
}

.loginBox input[type="text"],
.loginBox input[type="password"]{
    border: none;
    border-bottom: 1px solid #fff;
    background: transparent;
    outline: none;
    height: 40px;
    color: #fff;
    font-size: 16px;
}

::placeholder{
    color: rgba(255,255,255,.5);
}

.loginBox input[type="submit"]{
    border: none;
    outline: none;
    height: 40px;
    color: #fff;
    font-size: 16px;
    background: #16a085;
    cursor: pointer;
    border-radius: 20px;
}

.loginBox input[type="submit"]:hover{
    background: #2ecc71;
    color: #262626;
}

.loginBox a{
    color: #fff;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
}
</style>
</head>
<body>
	<div class="loginBox">
        <img src="assets/img/krw.png" class="user">
        <h2>DINAS SOSIAL Kabupaten Karawang</h2>
		<br>
		      <form method="POST" action="">
			  	<p>NIP Pegawai</p>
			  		<input type="text" name="nip" placeholder="User ID" autofocus>
				<p>Password</p>
					<input type="password" name="pass" placeholder="******">
				<input type="submit" name="login" value="LOGIN">
		      </form>	  	
	</div>
</body>
