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
      					<h3>Data Pengguna</h3>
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

      				<?php if(isset($_GET['remove'])){?>
      					<div class="alert alert-danger">
      						<p>Hapus Data Berhasil !</p>
      					</div>
      				<?php }?>
      				
      				<!-- view barang -->	
      				<div class="modal-view">
      					<table class="table table-bordered table-striped" id="example1">
      						<thead style="text-align : center">
      							<tr style="background:#DFF0D8;color:#333;">
      								<th>No.</th>
      								<th>ID Pengguna</th>
      								<th>Nama Pengguna</th>
      								<th>Level</th>
      								<th>Aksi</th>
      							</tr>
      						</thead>
      						<tbody>

      							<?php 
      							$hasil = $user -> user_id();
									// var_dump($hasil);die;
      							$no=1;
      							foreach($hasil as $isi) {
      								$level = "";
      								if($isi['level']=="OP"){
      									$level = "Operator";
      								}else{
      									$level = "Admin";
      								}
      								?>
      								<tr>
      									<td><?php echo $no;?></td>
      									<td><?php echo $isi['nip'];?></td>
      									<td><?php echo $isi['nm_pegawai'];?></td>
      									<td><?php echo $level;?></td>
      									<td style="text-align : center">
      										<a href="index.php?page=user/edit&user=<?php echo $isi['nip'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
      										<a href="fungsi/hapus/hapus.php?user=hapus&nip=<?php echo $isi['nip'];?>" onclick="javascript:return confirm('Hapus Data Pengguna ?');"><button class="btn btn-danger btn-xs">Hapus</button></a>
      										
      									</td>
      								</tr>
      							</div>
      							<?php 
      							$no++; 
      							
      							
      						}
      						?>
      					</tbody>
      					
      				</table>
      			</div>
      			<!-- <div class="clearfix" style="margin-top:7pc;"></div> -->
      			<!-- end view barang -->
      			<!-- tambah barang MODALS-->
      			
      			<!-- Modal Tambah -->
      			<div id="myModal" class="modal fade" role="dialog">
      				<div class="modal-dialog">
      					<!-- Modal content-->
      					<div class="modal-content" style=" border-radius:0px;">
      						<div class="modal-header" style="background:#285c64;color:#fff;">
      							<button type="button" class="close" data-dismiss="modal">&times;</button>
      							<h4 class="modal-title"><i class="fa fa-user"></i> Tambah Pengguna</h4>
      						</div>										
      						<form enctype="multipart/form-data" action="fungsi/tambah/tambah.php?user=tambah" method="POST">
      							<div class="modal-body">
      								
      								<table class="table table-striped bordered">
      									<?php
      									$format = $user ->user_id();
      									$nip = $pegawai ->pegawai();
      									?>
      									<tr>
      										<td>Nomor Identitas Pegawai</td>
      										<td>
      											<select name="nip" class="form-control" required id="nip">
      												<option value="#">Nomor Identitas Pegawai</option>
      												<?php foreach($nip as $row) : ?>
      													<option value="<?= $row['nip'] ?>">
      														<?= $row['nip'] ?>
      													</option>
      												<?php endforeach; ?>
      											</select>
      										</td>
      									</tr>
											<!-- <tr>
												<td>Nama Lengkap</td>
												<td><input type="text" readonly  class="form-control" name="nm_pegawai"></td>
											</tr> -->
											<tr>
												<td>Level Pengguna</td>
												<td>
													<select name="level" class="form-control" required>
														<option value="#">Level Pengguna</option>
														<option value="ADM">Admin</option>
														<option value="OP">Operator</option>
													</select>
												</td>
											</tr>
											<tr>
												<td>Kata Sandi</td>
												<td><input type="password" placeholder="Masukan Kata Sandi" required class="form-control"  name="pass"></td>
											</tr>
											
										</table>
									</div>
									<div class="modal-footer">
										<button type="submit" class="btn btn-success"> Simpan</button>
										<button type="button" class="btn btn-default" data-dismiss="modal"> Batal</button>
									</div>
								</form>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
</section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
<script>
	$(document).ready(function(){
		$("#nip").on("change", function(){
			var id = $('#nip').val();
			var data = "nip="+id;
			$.ajax({
				type: 'POST',
				url: "fungsi/val_srt_keluar.php",
				data: data,
				success: function(hasil) {
					console.log(hasil);
					if(hasil == 1){
						alert('NIP sudah digunakan.');
						return false;
					}
					
				}
			});
		});

	});
</script>

