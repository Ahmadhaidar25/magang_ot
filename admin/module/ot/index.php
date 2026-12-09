 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->

	  
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
 						<div>
							<!-- Trigger the modal with a button -->
							<button type="button" class="btn btn-success btn-md pull-right" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Tambah</button>
							<!-- <div class="clearfix"></div> -->
							<h3>Data Orang Terlantar</h3>
							<hr>
						</div>
                        
						<?php if(isset($_GET['success'])){?>
						<div class="alert alert-success">
							<p>Tambah Data Berhasil !</p>
						</div>
						<?php }?>

						<?php if(isset($_GET['edit'])){?>
						<div class="alert alert-success">
							<p>Edit Data Berhasil !</p>
						</div>
						<?php }?>

						<?php if(isset($_GET['warning'])){?>
						<div class="alert alert-warning">
							<p>Identitas Orang terlantar Sudah ada !</p>
						</div>
						<?php }?>

						<?php if(isset($_GET['remove'])){?>
						<div class="alert alert-danger">
							<p>Hapus Data Berhasil !</p>
						</div>
						<?php }?>
						
						<!-- view barang -->	
						<div class="modal-view">
							<table class="table table-bordered table-striped" id="example1">
								<thead>
									<tr style="background:#DFF0D8;color:#333;">
										<th>No.</th>
										<th>Nomor Identitas</th>
										<th>No Surat Kepolisian</th>
										<th>Nama Orang Terlantar</th>
										<th>Usia</th>
										<th>Alamat</th>
										<th>Foto</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>

								<?php 
									$hasil = $ot -> ot_id();
									$m_prov = $ot -> get_provinsi();
									// var_dump($no_surat);die;
									$no=1;
									
									foreach($hasil as $isi) {
										$tanggal = new DateTime($isi['tgl_lahir']);
										$hari_ini = new DateTime('today');
										$y = $hari_ini->diff($tanggal)->y;
								?>
									<tr>
										<td><?php echo $no;?></td>
										<td><?php echo $isi['id_ot'];?></td>
										<td><?php echo $isi['no_surat'];?></td>
										<td><?php echo $isi['nama'];?></td>
										<td><?php echo $y."  Tahun";?></td>
										<td><?php echo $isi['alamat'];?></td>
										<td>
											<center>
											<img class="ot_foto" src="./assets/img/ot/<?php echo $isi['foto'];?>" alt="">
											</center>
										</td>
										<td>
											<center>
											<a href="index.php?page=ot/details&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
											<a href="index.php?page=ot/edit&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
											<a href="fungsi/hapus/hapus.php?ot=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Orang Terlantar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a>
											</center>
										</td>
									</tr>
								<?php 
										$no++; 
										
									}
								?>
								</tbody>
								<!-- <tfoot>
								</tfoot> -->
							</table>
						</div>
						<div class="clearfix" style="margin-top:7pc;"></div>
					<!-- end view barang -->
					<!-- tambah barang MODALS-->
						<!-- Modal -->
						<div id="myModal" class="modal fade" role="dialog">
							<div class="modal-dialog">
								<!-- Modal content-->
								<div class="modal-content" style=" border-radius:0px;">
								<div class="modal-header" style="background:#285c64;color:#fff;">
									<button type="button" class="close" data-dismiss="modal">&times;</button>
									<h4 class="modal-title"><i class="fa fa-user"></i> Data Orang Terlantar</h4>
								</div>										
								<form action="fungsi/tambah/tambah.php?ot=tambah" method="POST" enctype="multipart/form-data">
									<div class="modal-body">
								
										<table class="table table-striped bordered" id="example">
											
											<?php
												$format = $ot -> ot_id();
											?>
											<tr>
												<td>Nomor Surat</td>
												<td><input type="text" required value="" class="form-control"  name="no_surat" placeholder="Nomor KTP / SIM"></td>
												
											</tr>
											<tr>
												<td>Nomor Identitas</td>
												<td><input type="text" required value="" class="form-control"  name="id_ot" placeholder="Nomor KTP / SIM"></td>
											</tr>
											<tr>
												<td>Nama Lengkap</td>
												<td><input type="text" required value="" class="form-control"  name="nama" placeholder="Nama Lengkap"></td>
												</td>
											</tr>
											<tr>
												<td>Jenis Kelamin</td>
												<td>
												<select name="jk_ot" class="form-control" required>
														<option value="#">Jenis Kelamin</option>
														<option value="L">Laki-Laki</option>
														<option value="P">Perempuan</option>
												</select>
												</td>
											</tr>
											<tr>
												<td>Tempat Lahir</td>
												<td><input type="text" placeholder="Tempat Lahir" required class="form-control"  name="tmp_lahir"></td>
											</tr>
											<tr>
												<td>Tanggal Lahir</td>
												<td><input type="date" required class="form-control" name="tgl_lahir"></td>
											</tr>
											<tr>
												<td>Agama</td>
												<td>
													<select name="agama" class="form-control" required>
														<option value="#">Agama</option>
														<option value="Islam">Islam</option>
														<option value="Kristen">Kristen</option>
														<option value="Hindu">Hindu</option>
														<option value="Budha">Budha</option>
														<option value="Katholik">Katholik</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Status Nikah</td>
												<td>
													<select name="sts_nikah" class="form-control" required>
														<option value="#">Status Pernikahan</option>
														<option value="Belum Nikah">Belum Nikah</option>
														<option value="Menikah">Menikah</option>
														<option value="Cerai">Cerai</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Pekerjaan</td>
												<td>
												<select name="pekerjaan" class="form-control" required>
														<option value="#">Status Pekerjaan</option>
														<option value="Pelajar">Pelajar / Mahasiswa</option>
														<option value="Pegawai Negeri Sipil">Pegawai Negeri Sipil</option>
														<option value="Pegawai Swasta">Pegawai Swasta</option>
														<option value="Petani">Petani</option>
														<option value="Buruh">Buruh</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Alamat</td>
												<td><input type="text" required placeholder="Alamat Lengkap" class="form-control"  name="alamat">
												<br><select name="" id="provinsi" class="form-control">
															<option value="">Pilih Provinsi</option>
															<?php foreach($m_prov as $prov) : ?>
																<option value="<?= $prov['kode'] ?>">
																<?= $prov['nama'] ?>
																</option>
															<?php endforeach; ?>
													</select>
													<br><select name="" id="form_kab" class="form-control">
															
													</select>
													<br><select name="" id="form_kec" class="form-control">
															
													</select>
													<br><select name="kode" id="form_des" class="form-control">
															
													</select>

												</td>
											</tr>
											<tr>
												<td>Foto</td>
												<td><input type="file" required class="form-control" name="foto"></td>
											</tr>
										</table>
									</div>
									<div class="modal-footer">
										<button id="simpan" type="submit" class="btn btn-success">Simpan</button>
										<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
									</div>
								</form>
							</div>
						</div>
					</div>
              	</div>
          	</section>
      	</section>
		
	    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		

		<script>
		$(document).ready(function(){
			
			// sembunyikan form kabupaten, kecamatan dan desa
			$("#form_kab").hide();
			$("#form_kec").hide();
			$("#form_des").hide();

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
