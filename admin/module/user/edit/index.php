 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
		//   $id = $_SESSION['data']['nip'];
		  $id = $_GET['user'];
          $hasil = $user -> user($id);
        //   var_dump($hasil); die;
      ?>
      <section id="main-content">
          <section class="wrapper">
              <div class="row">
                  <div class="col-lg-12 main-chart">
				  <a href="index.php?page=user"><button class="btn btn-primary"><i class="fa fa-angle-left"></i> Balik </button></a>
						<br>
						<br>
						<?php if(isset($_GET['success'])){?>
						<div class="alert alert-success">
							<p>Edit Data Berhasil !</p>
						</div>
						<?php }?>
						<?php if(isset($_GET['remove'])){?>
						<div class="alert alert-danger">
							<p>Hapus Data Berhasil !</p>
						</div>
						<?php 
						}
							$jk = "";
							if($hasil['jk']=="L"){
								$jk = "Laki - Laki";
							}else{
								$jk = "Perempuan";
							}
						?>

							<div class="col-sm-3">
								<div class="panel panel-primary">
									<div class="panel-heading">
									<h4><i class="fa fa-camera"></i> Foto Pengguna </h4>
									</div>
									<div class="panel-body">
										<center><img src="assets/img/pegawai/<?php echo $hasil['foto'];?>"  alt="#" style="width:200px;border:4px solid #ddd;"/></center>			
									</div>
									<div class="panel-footer">
										<form method="POST" action="fungsi/edit/edit.php?foto=user" enctype="multipart/form-data">
											<td>
												<img class="surat" src="assets/img/ot/<?php echo $hasil['foto'];?>" alt="">
											</td>
										</form>
										<br/>
										<br/>
									</div>
								</div>
							</div>
							<div class="col-sm-5">
								<div class="panel panel-primary">
									<div class="panel-heading">
										<center>
										<h4><i class="fa fa-user"></i>  Identitas Pengguna </h4>
										</center>
									</div>
									<div class="panel-body">
										<div class="box-content">
											<form class="form-horizontal" method="POST" action="fungsi/edit/edit.php?level=edit" enctype="multipart/form-data">
												<fieldset>
													<div class="control-group">
														<label class="control-label" for="typeahead">Nama Lengkap</label>
														<div class="input-group">
														  <div class="input-group-addon">
															<i class="fa fa-user"></i>
														  </div>
															<input type="text" readonly class="form-control" style="border-radius:0px;" name="nama" data-items="4" value="<?php echo $hasil['nm_pegawai']; ?>" required="required"/>
														</div>
													</div>
													<div class="control-group">
														<label class="control-label" for="typeahead">Jenis Kelamin </label>
														<div class="input-group">
														  <div class="input-group-addon">
															<i class="fa fa-heart"></i>
														  </div>
															<input type="jk" readonly class="form-control" style="border-radius:0px;" name="jk" value="<?php echo $jk; ?>"/>
														</div>
													</div>
													<div class="control-group">
														<label class="control-label" for="typeahead">Jabatan </label>
														<div class="input-group">
														  <div class="input-group-addon">
															<i class="fa fa-home"></i>
														  </div>
															<input type="text" readonly class="form-control" style="border-radius:0px;" name="tlp" value="<?php echo $hasil['jabatan']; ?>" />
														</div>
													</div>
													<div class="control-group">
														<label class="control-label" for="typeahead">Level Pengguna </label>
														<div class="input-group">
														  <div class="input-group-addon">
															<i class="fa fa-check-square"></i>
														  </div>
														  <select name="level" class="form-control" required>
															<option value="#">Level Pengguna</option>
															<option <?= ($hasil['level'] == "ADM"  ? 'selected' : '') ?> value="ADM">Admin</option>
															<option <?= ($hasil['level'] == "OP"  ? 'selected' : '') ?> value="OP">Operator</option>
														  </select>
														</div>
													</div>
													<br>
													<div class="pull-right">														
														<input type="hidden" class="form-control" style="border-radius:0px;" name="nip" value="<?php echo $hasil['nip'];?>" required="required"/>
														<button type="submit" class="btn btn-primary" value="Tambah" style="border-radius:0px;" name="proses"><i class="fa fa-pencil"></i> Ubah Level</button>
													</div>
												</fieldset>
											</form>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="panel panel-primary">
									<div class="panel-heading">
										<center>
										<h4><i class="fa fa-lock"></i> Akun Pengguna</h4>
										</center>
									</div>
									<div class="panel-body">
										<div class="box-content">
											 <form class="form-horizontal" method="POST" action="fungsi/edit/edit.php?pass=edit">
												
												<fieldset>
													<div class="control-group">
														<label class="control-label" for="typeahead">Nomor Identitas Pengguna </label>
														<div class="input-group">
														  <div class="input-group-addon">
															<i class="fa fa-user"></i>
														  </div>
															<input type="text" readonly class="form-control" style="border-radius:0px;" name="nip" data-items="4" value="<?php echo $hasil['nip'];?>"/>
														</div>
													</div>
													<div class="control-group">
														<label class="control-label" for="typeahead"> Kata Sandi Baru</label>
														<div class="input-group">
														  <div class="input-group-addon">
															<i class="fa fa-lock"></i>
														  </div>
															<input type="password" class="form-control" placeholder="Masukan Kata Sandi Baru" style="border-radius:0px;" id="pass" name="pass" data-items="4" value="" required="required"/>
														</div>
													</div>
													<br>
													<div class="pull-right">
														<button type="submit" class="btn btn-primary" value="Tambah" style="border-radius:0px;" name="proses"> Perbaharui</button>
													</div>
												</fieldset>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="clearfix" style="padding-top:5%;"></div>
				  </div>
              </div>
          </section>
      </section>
	
