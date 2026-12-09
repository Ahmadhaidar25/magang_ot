<?php
	/*
	 * PROSES TAMPIL  
	 */ 
	 class srt_keluar {
		protected $db;
		function __construct($db){
			$this->db = $db;
		}
			// SURAT Keluar
			function srt_keluar(){
				$sql = "select * from srt_keluar order by tgl_surat desc";
				$row = $this-> db -> prepare($sql);
				$row -> execute();
				$hasil = $row -> fetchAll();
				return $hasil;
			}

			function srt_keluar_edit($id){
				$sql = "select * from srt_keluar where id_ot =?";
				$row = $this-> db -> prepare($sql);
				$row -> execute(array($id));
				$hasil = $row -> fetch();
				return $hasil;
			}

			function srt_keluar_id(){
				$sql = 'SELECT * FROM srt_keluar';
				$row = $this-> db -> prepare($sql);
				$row -> execute();
				$hasil = $row -> fetch();
			}
			
			function get_srt_keluar(){
				$sql = "select no_surat from srt_keluar";
				$row = $this-> db -> prepare($sql);
				$row -> execute();
				$hasil = $row -> fetchAll();
				return $hasil;
			}

			
	 }
