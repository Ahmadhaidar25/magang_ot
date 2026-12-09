<?php
	/*
	 * PROSES TAMPIL  
	 */ 
	 class pegawai {
		protected $db;
		function __construct($db){
			$this->db = $db;
		}
		
		// Pegawai
		function pegawai(){
			$sql = "SELECT * FROM Pegawai";
			$row = $this-> db -> prepare($sql);
			$row -> execute();
			$hasil = $row -> fetchAll();
			return $hasil;
		}

		function pegawai_edit($id){
			$sql = "select * from pegawai where nip =?";
			$row = $this-> db -> prepare($sql);
			$row -> execute(array($id));
			$hasil = $row -> fetch();
			return $hasil;
		}
	 }
