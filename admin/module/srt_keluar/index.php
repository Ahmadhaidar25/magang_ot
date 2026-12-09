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
      					<h3>Data Surat Keluar</h3>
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
      								<th>Tanggal</th>
      								<th>No Surat Keluar</th>
      								<th>Nomor ID Orang Terlantar</th>
      								<th>Nama Orang Terlantar</th>
      								<th>Ditujukan kepada</th>
      								<th>keterangan</th>
      								<th>Aksi</th>
      							</tr>
      						</thead>
      						<tbody>

      							<?php 

      							$dt_ot    = $ot -> get_ot();

      							$no=1;
									// var_dump($hasil);die;
      							foreach($dt_ot as $isi) {
      								?>
      								<tr>
      									<td><?php echo $no;?></td>
      									<td><?php echo $isi['tgl_surat'];?></td>
      									<td><?php echo $isi['no_surat'];?></td>
      									<td><?php echo $isi['id_ot'];?></td>
      									<td><?php echo $isi['nama'];?></td>
      									<td><?php echo $isi['tujuan'];?></td>
      									<td><?php echo $isi['ket'];?></td>
      									<td style="text-align : center">
      										<div class="btn-group" role="group" aria-label="Basic example">
      										<a href="index.php?page=srt_keluar/details&srt_keluar=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
      										<a href="index.php?page=srt_keluar/edit&srt_keluar=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
      										<a href="fungsi/hapus/hapus.php?srt_keluar=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Surat Keluar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a>
      									</div>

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
      							<h4 class="modal-title"><i class="fa fa-envelope"></i> Data Surat Keluar</h4>
      						</div>										
      						<form enctype="multipart/form-data" action="fungsi/tambah/tambah.php?srt_keluar=tambah" method="POST">
      							<div class="modal-body">

      								<table class="table table-striped bordered">

      									<?php
      									$format = $ot -> ot_id();
      									?>

      									<tr>
      										<td>Identitas Orang Terlantar</td>
      										<td>
      											<select name="id_ot" class="form-control" required id="id_ot">
      												<option value="#">Identitas Orang Terlantar</option>
      												<?php foreach($format as $row) : ?>
      													<option value="<?= $row['id_ot'] ?>">
      														<?= $row['id_ot'] ?>
      													</option>
      												<?php endforeach; ?>
      											</select>
      										</td>
      									</tr>
      									<tr>
      										<td>Nama Orang Terlantar</td>
      										<td><input id="nama" type="text" placeholder="" readonly class="form-control" name="nama"></td>
      									</tr>
      									<tr>
      										<td>Tujuan Surat</td>
      										<td><input type="text" placeholder="Surat ditujukan untuk" required class="form-control" name="tujuan"></td>
      									</tr>
      									<tr>
      										<td>Tanggal Surat</td>
      										<td><input type="date" placeholder="Tanggal Surat Keluar" required class="form-control"  name="tgl_surat"></td>
      									</tr>
      									<tr>
      										<td>Keterangan</td>
      										<td><input type="text" placeholder="" required class="form-control"  name="ket"></td>
      									</tr>
      									<tr>
      										<td>Scan / Foto surat</td>
      										<td><input type="file" required class="form-control" name="foto"></td>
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

      			</div>
      		</section>
      	</section>
      	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
      	<script>
      		$(document).ready(function(){


			// Identitas Orang Terlantar
      			$("#id_ot").on("change", function(){
      				var id = $('#id_ot').val();
      				var data = "id_ot="+id;
      				$.ajax({
      					type: 'POST',
      					dataType: "json",
      					url: "fungsi/val_srt_keluar.php",
      					data: data,
      					success: function(hasil) {
      						console.log(hasil);
      						if(hasil.r == 1){
      							alert('Identitas OT sudah digunakan.');
      							$("#nama").val("");
      							return false;
      						}else{
      							$("#nama").val(hasil.nama)
      						}

      					}
      				});
      			});
      		});
      	</script>


