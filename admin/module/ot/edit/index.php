 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
	$id = $_GET['ot'];
	$hasil = $ot -> ot_edit($id);
	$m_prov = $ot -> get_provinsi();
	$n_kab = $ot -> get_kab(2, substr($hasil['kode'],0,2), 5);
	$n_kec = $ot -> get_kab(5, substr($hasil['kode'],0,5), 8);
	$n_des = $ot -> get_kab(8, substr($hasil['kode'],0,8), 13);
	// var_dump($n_kab);
	// die;	
?>
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
						<div>
							<!-- Trigger the modal with a button -->
							<a href="index.php?page=ot"><button class="btn btn-primary btn-md pull-right"><i class="fa fa-angle-left"> </i> Kembali</button></a>
							<!-- <div class="clearfix"></div> -->
							<h3>Edit Data Orang Terlantar</h3>
							<hr>
						</div>

						<?php if(isset($_GET['success'])){?>
						<div class="alert alert-success">
							<p>Edit Data Berhasil !</p>
						</div>
						<?php }?>
						<?php if(isset($_GET['remove'])){?>
						<div class="alert alert-danger">
							<p>Hapus Data Berhasil !</p>
						</div>
						<?php }?>
						<table class="table table-striped">
							<form action="fungsi/edit/edit.php?ot=edit" method="POST" enctype="multipart/form-data">
								<tr>
									<td>Nomor Identitas Orang Terlantar</td>
									<td><input type="text" class="form-control" value="<?php echo $hasil['id_ot'];?>" name="id_ot">
									<input type="hidden" value="<?php echo $hasil['id_ot'];?>" name="id_ot_lama"></td>
								</tr>
								<tr>
									<td>Nomor Surat</td>
									<td><input type="text" readonly class="form-control" value="<?php echo $hasil['no_surat'];?>" name="no_surat"></td>
								</tr>
								<tr>
									<td>Nama Lengkap</td>
									<td><input type="text" class="form-control" value="<?php echo $hasil['nama'];?>" name="nama"></td>
								</tr>

                                <tr>
                                    <td>Jenis Kelamin</td>
                                    <td>
                                    <select name="jk_ot" class="form-control" required>
                                            <option value="#">Jenis Kelamin</option>
                                            <option <?= ($hasil['jk_ot'] == "L"  ? 'selected' : '') ?> value="L">Laki-Laki</option>
                                            <option <?= ($hasil['jk_ot'] == "P"  ? 'selected' : '') ?> value="P">Perempuan</option>
                                    </select>
                                    </td>
                                </tr>
											<tr>
												<td>Tempat Lahir</td>
												<td><input type="text" class="form-control" value="<?php echo $hasil['tmpt_lahir'];?>" name="tmp_lahir" ></td>
											</tr>
											<tr>
												<td>Tanggal Lahir</td>
												<td><input type="date" required class="form-control" value="<?php echo $hasil['tgl_lahir'];?>" name="tgl_lahir"></td>
											</tr>
											<tr>
												<td>Agama</td>
												<td>
													<select name="agama" class="form-control" required>
														<option value="#">Agama</option>
														<option <?= ($hasil['agama'] == "Islam"  ? 'selected' : '') ?> value="Islam">Islam</option>
														<option <?= ($hasil['agama'] == "Kristen"  ? 'selected' : '') ?> value="Kristen">Kristen</option>
														<option <?= ($hasil['agama'] == "Hindu"  ? 'selected' : '') ?> value="Hindu">Hindu</option>
														<option <?= ($hasil['agama'] == "Budha"  ? 'selected' : '') ?> value="Budha">Budha</option>
														<option <?= ($hasil['agama'] == "Katholik"  ? 'selected' : '') ?> value="Katholik">Katholik</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Status Nikah</td>
												<td>
													<select name="sts_nikah" class="form-control" required>
														<option value="#">Status Pernikahan</option>
														<option <?= ($hasil['sts_nikah'] == "Belum Nikah"  ? 'selected' : '') ?> value="Belum Nikah">Belum Nikah</option>
														<option <?= ($hasil['sts_nikah'] == "Menikah"  ? 'selected' : '') ?> value="Menikah">Menikah</option>
														<option <?= ($hasil['sts_nikah'] == "Cerai"  ? 'selected' : '') ?> value="Cerai">Cerai</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Pekerjaan</td>
												<td>
												<select name="pekerjaan" class="form-control" required>
														<option value="#">Status Pekerjaan</option>
														<option <?= ($hasil['pekerjaan'] == "Pelajar"  ? 'selected' : '') ?> value="Pelajar">Pelajar / Mahasiswa</option>
														<option <?= ($hasil['pekerjaan'] == "Pegawai Negeri Sipil"  ? 'selected' : '') ?> value="Pegawai Negeri Sipil">Pegawai Negeri Sipil</option>
														<option <?= ($hasil['pekerjaan'] == "Pegawai Swasta"  ? 'selected' : '') ?> value="Pegawai Swasta">Pegawai Swasta</option>
														<option <?= ($hasil['pekerjaan'] == "Petani"  ? 'selected' : '') ?> value="Petani">Petani</option>
														<option <?= ($hasil['pekerjaan'] == "Buruh"  ? 'selected' : '') ?> value="Buruh">Buruh</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Alamat</td>
												<td><input type="text" value="<?php echo $hasil['alamat'];?>" required placeholder="Alamat Lengkap" class="form-control"  name="alamat">
												<br><select name="" id="provinsi" class="form-control">
															<option value="">Pilih Provinsi</option>
															<?php foreach($m_prov as $prov) : ?>
																<option <?= (substr($hasil['kode'],0,3) == $prov['kode']  ? 'selected' : '') ?> value="<?= $prov['kode'] ?>">
																<?= $prov['nama'] ?>
																</option>
															<?php endforeach; ?>
													</select>
													<br><select name="" id="form_kab" class="form-control">
													<?php foreach($n_kab as $kabupaten) : ?>
														<option <?= ($kabupaten['kode'] == substr($hasil['kode'],0,5) ? 'selected' : '') ?> value="<?= $kabupaten['kode'] ?>"><?= $kabupaten['nama']?></option>
													<?php endforeach; ?>
													</select>
													<br><select name="" id="form_kec" class="form-control">
													<?php foreach($n_kec as $kecamatan) : ?>
														<option <?= ($kecamatan['kode'] == substr($hasil['kode'],0,8) ? 'selected' : '') ?> value="<?= $kecamatan['kode'] ?>"><?= $kecamatan['nama']?></option>
													<?php endforeach; ?>
													</select>
													<br><select name="kode" id="form_des" class="form-control">
													<?php foreach($n_des as $kecamatan) : ?>
														<option <?= ($kecamatan['kode'] == substr($hasil['kode'],0,13) ? 'selected' : '') ?> value="<?= $kecamatan['kode'] ?>"><?= $kecamatan['nama']?></option>
													<?php endforeach; ?>
													</select>

												</td>
											</tr>
											<tr>
												<td>Foto</td>
												<td>
												<img class="surat" src="assets/img/ot/<?php echo $hasil['foto'];?>" alt="">
                                       			<input type="file" class="form-control" name="foto">
											</tr>
											<tr>
												<td></td>
												<td><button class="btn btn-primary"><i class="fa fa-edit"></i> Perbaharui</button></td>
											</tr>
											<input type="hidden" value="<?php echo $hasil['id_ot'];?>" name="id_ot_lama"></td>
							</form>
						</table>
						<!-- <div class="clearfix" style="padding-top:16%;"></div> -->
				  </div>
              </div>
          </section>
      </section>
	  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
		<script>
		$(document).ready(function(){
			
			// sembunyikan form kabupaten, kecamatan dan desa
			// $("#form_kab").hide();
			// $("#form_kec").hide();
			// $("#form_des").hide();

			// ambil data kabupaten ketika data memilih provinsi
			$("#provinsi").on("change", function(){
				var id = $(this).val();
				var data = "id="+id+"&data=kabupaten";
				$.ajax({
					type: 'POST',
					url: "fungsi/get_daerah.php",
					data: data,
					success: function(hasil) {
						$("#form_kab").html(hasil);
						$("#form_kab").show();
						$("#form_kec").hide();
						$("#form_des").hide();
					}
				});
			});

			// ambil data kecamatan/kota ketika data memilih kabupaten
			$("#form_kab").on("change", function(){
				var id = $(this).val();
				var data = "id="+id+"&data=kecamatan";
				$.ajax({
					type: 'POST',
					url: "fungsi/get_daerah.php",
					data: data,
					success: function(hasil) {
						$("#form_kec").html(hasil);
						$("#form_kec").show();
						$("#form_des").hide();
					}
				});
			});

			// ambil data desa ketika data memilih kecamatan/kota
			$("#form_kec").on("change", function(){
				var id = $(this).val();
				var data = "id="+id+"&data=desa";
				$.ajax({
					type: 'POST',
					url: "fungsi/get_daerah.php",
					data: data,
					success: function(hasil) {
						$("#form_des").html(hasil);
						$("#form_des").show();
					}
				});
			});


		});
	</script>

