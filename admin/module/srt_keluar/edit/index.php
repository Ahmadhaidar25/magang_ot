 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
	$id = $_GET['srt_keluar'];
	$hasil = $srt_keluar -> srt_keluar_edit($id);
	
	// var_dump($hasil); die;
	$id_ot	= $ot-> ot_id();
?>
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
				  	<div>
						<!-- Trigger the modal with a button -->
						<a href="index.php?page=srt_keluar"><button class="btn btn-primary btn-md pull-right"><i class="fa fa-angle-left"> </i> Kembali</button></a>
						<!-- <div class="clearfix"></div> -->
						<h3>Data Surat Keluar</h3>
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
							<form action="fungsi/edit/edit.php?srt_keluar=edit" method="POST" enctype="multipart/form-data">
                                <tr>
									<td>Nomor Surat Keluar</td>
									<td><input type="text" readonly class="form-control" value="<?php echo $hasil['no_surat'];?>" name="no_surat"></td>
                                </tr>
                                <tr>
									<td>Identitas Orang Terlantar</td>
									<td>
										<select name="id_ot" class="form-control" required id="id_ot">
											<!-- <option value="#">Nomor Surat</option> -->
											<?php foreach($id_ot as $row) : ?>
											<option <?= ($row['id_ot']==$hasil['id_ot']) ? "selected" : NULL ?> value="<?= $row['id_ot'] ?>">
											<?= $row['id_ot'] ?>
											</option>
											<?php endforeach; ?>
										</select>
									</td>
                                </tr>
                                <tr>
									<td>Tanggal Surat</td>
									<td><input type="date" class="form-control" value="<?php echo $hasil['tgl_surat'];?>" name="tgl_surat"></td>
                                </tr>
								<tr>
									<td>Surat ditujukan ke</td>
									<td><input type="text" class="form-control" value="<?php echo $hasil['tujuan'];?>" name="tujuan"></td>
                                </tr>
                                <tr>
									<td>Keterangan</td>
									<td><input type="text" class="form-control" value="<?php echo $hasil['ket'];?>" name="ket"></td>
                                </tr>
                                <tr>
									<td>Scan / Foto Surat</td>
                                    <td>
                                        <img class="surat" src="assets/img/srt_keluar/<?php echo $hasil['foto'];?>" alt="">
                                        <input type="file" class="form-control" name="foto">
                                    </td>
                                    
								</tr>
								<tr>
									<td></td>
									<td><button class="btn btn-primary"><i class="fa fa-edit"></i> Perbaharui</button></td>
								</tr>
							</form>
						</table>
						<!-- <div class="clearfix" style="padding-top:16%;"></div> -->
				  </div>
              </div>
          </section>
      </section>
