 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
	$id = $_GET['srt_keluar'];
    $hasil = $srt_keluar -> srt_keluar_edit($id);
    
?>
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
				  	<div>
						<!-- Trigger the modal with a button -->
						<a href="index.php?page=srt_keluar"><button class="btn btn-primary btn-md pull-right"><i class="fa fa-angle-left"> </i> Kembali</button></a>
						<!-- <div class="clearfix"></div> -->
						<h3>Detail Surat Keluar</h3>
						<hr>
					</div>
					  	
						<?php if(isset($_GET['success'])){?>
						<div class="alert alert-success">
							<p>Tambah Data Berhasil !</p>
						</div>
						<?php }?>
						<?php if(isset($_GET['remove'])){?>
						<div class="alert alert-danger">
							<p>Hapus Data Berhasil !</p>
						</div>
						<?php }?>
						<table class="table table-striped">
								<tr>
									<td>Nomor Surat Keluar</td>
									<td><?php echo $hasil['no_surat'];?></td>
								</tr>
								
								<tr>
									<td>Identitas Orang Terlatar</td>
									<td><?php echo $hasil['id_ot'];?></td>
								</tr>
								<tr>
									<td>Tanggal Surat</td>
									<td><?php echo $hasil['tgl_surat'];?></td>
								</tr>
								<tr>
									<td>Tujuan Surat</td>
									<td><?php echo $hasil['tujuan'];?></td>
								</tr>
								<tr>
									<td>Keterangan</td>
									<td><?php echo $hasil['ket'];?></td>
								</tr>
								<tr>
									<td>Scan / Foto Surat</td>
									<td> <img class="surat" src="assets/img/srt_keluar/<?php echo $hasil['foto'];?>" alt=""> </td>
								</tr>
								
						</table>
						<!-- <div class="clearfix" style="padding-top:16%;"></div> -->
				  </div>
              </div>
          </section>
      </section>
	
