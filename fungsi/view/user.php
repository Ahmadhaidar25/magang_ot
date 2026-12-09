<?php
	/*
	 * PROSES TAMPIL  
	 */ 
	 class user {
		protected $db;
		function __construct($db){
			$this->db = $db;
		}
			// User
			function user_id(){
				$sql = "select user.*, pegawai.*
						from user join pegawai on user.nip = pegawai.nip";
				$row = $this-> db -> prepare($sql);
				$row -> execute();
				$hasil = $row -> fetchAll();
				return $hasil;
			}
			function user($id){
				$sql = "select pegawai.*, user.*
						from pegawai inner join user on pegawai.nip = user.nip
						where pegawai.nip= ?";
				$row = $this-> db -> prepare($sql);
				$row -> execute(array($id));
				$hasil = $row -> fetch();
				return $hasil;
			}

	 }
