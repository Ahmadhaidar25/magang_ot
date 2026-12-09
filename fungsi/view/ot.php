<?php
	/*
	 * PROSES TAMPIL  
	 */ 
	 class ot {
		protected $db;
		function __construct($db){
			$this->db = $db;
		}
		function tgl_indo($tanggal){
			$bulan = array (
				1 =>   'Januari',
				'Februari',
				'Maret',
				'April',
				'Mei',
				'Juni',
				'Juli',
				'Agustus',
				'September',
				'Oktober',
				'November',
				'Desember'
			);
			$pecahkan = explode('-', $tanggal);
			
			// variabel pecahkan 0 = tanggal
			// variabel pecahkan 1 = bulan
			// variabel pecahkan 2 = tahun
		 
			return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
		}
		function get_wilayah($kode)
		{
			$kd_prov = substr($kode, 0, 2);
			$kd_kab = substr($kode, 0, 5);
			$kd_kec = substr($kode, 0, 8);
			$kd_des = substr($kode, 0, 13);
			// get nama provinsi
			$s_prov = "select nama from master_wilayah where kode='$kd_prov'";
			$row = $this-> db -> prepare($s_prov);
			$row -> execute();
			$nm_prov = $row -> fetch();
			// get nama get_kab
			$s_kab = "select nama from master_wilayah where kode='$kd_kab'";
			$row = $this-> db -> prepare($s_kab);
			$row -> execute();
			$nm_kab = $row -> fetch();
			// get nama get_kec
			$s_kec = "select nama from master_wilayah where kode='$kd_kec'";
			$row = $this-> db -> prepare($s_kec);
			$row -> execute();
			$nm_kec = $row -> fetch();
			// get nama get_kec
			$s_des = "select nama from master_wilayah where kode='$kd_des'";
			$row = $this-> db -> prepare($s_des);
			$row -> execute();
			$nm_des = $row -> fetch();
			return 'Desa' .' '. $nm_des[0] . ','.' '. 'Kecamatan' .' ' .$nm_kec[0] . ','. ' ' .$nm_kab[0]. ' '. ',' .'Provinsi' . ' ' .$nm_prov[0] ; 
			// return $kd_des;
        }
        		
		
		function get_provinsi(){
			$sql = "SELECT kode,nama FROM master_wilayah WHERE CHAR_LENGTH(kode)=2 ORDER BY nama";
			$row = $this-> db -> prepare($sql);
			$row -> execute();
			$hasil = $row -> fetchAll();
			return $hasil;
		}
		function get_kab($n, $id, $m){
			$sql = "SELECT kode,nama FROM master_wilayah WHERE LEFT(kode,'$n')='$id' AND CHAR_LENGTH(kode)=$m ORDER BY nama";
			$row = $this-> db -> prepare($sql);
			$row -> execute();
			$hasil = $row -> fetchAll();
			return $hasil;
		}
		function get_kec($n, $id, $m){
			$sql = "SELECT kode,nama FROM master_wilayah WHERE LEFT(kode,'$n')='$id' AND CHAR_LENGTH(kode)=$m ORDER BY nama";
			$row = $this-> db -> prepare($sql);
			$row -> execute();
			$hasil = $row -> fetchAll();
			return $hasil;
		}

	// Orang Terlantar
	function ot_id(){
		$sql = 'SELECT * FROM ot';
		$row = $this-> db -> prepare($sql);
		$row -> execute();
		$hasil = $row -> fetchAll();
		return $hasil;
	}

	function ot_edit($id){
		$sql = "select * from ot where id_ot =?";
		$row = $this-> db -> prepare($sql);
		$row -> execute(array($id));
		$hasil = $row -> fetch();
		return $hasil;
	}

	function get_ot(){
		$sql = "select srt_keluar.*, ot.*
				from srt_keluar join ot on srt_keluar.id_ot = ot.id_ot";
		$row = $this-> db -> prepare($sql);
		$row -> execute();
		$hasil = $row -> fetchAll();
		return $hasil;
	}
}