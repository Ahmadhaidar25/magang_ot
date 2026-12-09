<?php 
include '../config.php';
$db = $config;
$data = $_POST['data'];
$id = $_POST['id'];

$n=strlen($id);
$m=($n == 2 ? 5 : ($n == 5 ? 8 : 13));
// $wil=($n==2?'Kota/Kab':($n==5?'Kecamatan':'Desa/Kelurahan'));
?>
<?php 
if($data == "kabupaten"){
	?>
	Kabupaten/Kota
	<select id="form_skab">
		<option value="">Pilih Kabupaten/Kota</option>
        <?php 
            $sql = "SELECT kode,nama FROM master_wilayah WHERE LEFT(kode,'$n')='$id' AND CHAR_LENGTH(kode)=$m ORDER BY nama";
            $row = $db -> prepare($sql);
            $row -> execute();
            $hasils = $row -> fetchAll();
            // var_dump($hasil);die;

		foreach($hasils as $hasil){
			?>
			<option value="<?php echo $hasil['kode']; ?>"><?php echo $hasil['nama']; ?></option>
		<?php 
		}
		?>
	</select>

	<?php 
}else if($data == "kecamatan"){ 
	?>
	<select id="form_kec">
		<option value="">Pilih Kecamatan</option>
		<?php 
            $sql = "SELECT kode,nama FROM master_wilayah WHERE LEFT(kode,'$n')='$id' AND CHAR_LENGTH(kode)=$m ORDER BY nama";
            $row = $db -> prepare($sql);
            $row -> execute();
            $hasils = $row -> fetchAll();
            // var_dump($hasil);die;

		foreach($hasils as $hasil){
			?>
			<option value="<?php echo $hasil['kode']; ?>"><?php echo $hasil['nama']; ?></option>
		<?php 
		}
		?>
	</select>

	<?php 
}else if($data == "desa"){ 
	?>

	<select id="form_des">
		<option value="">Pilih Desa</option>
		<?php 
            $sql = "SELECT kode,nama FROM master_wilayah WHERE LEFT(kode,'$n')='$id' AND CHAR_LENGTH(kode)=$m ORDER BY nama";
            $row = $db -> prepare($sql);
            $row -> execute();
            $hasils = $row -> fetchAll();
            // var_dump($hasil);die;

		foreach($hasils as $hasil){
			?>
			<option value="<?php echo $hasil['kode']; ?>"><?php echo $hasil['nama']; ?></option>
		<?php 
		}
		?>
	</select>

	<?php 

}
?>