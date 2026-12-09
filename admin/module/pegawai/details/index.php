 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
	$id = $_GET['pegawai'];
    $hasil = $pegawai -> pegawai_edit($id);
    $tgl_lahir = $ot -> tgl_indo($hasil['tgl_lahir']);
	$alamat = $ot -> get_wilayah($hasil['kode']);
	?>
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
						<div>
							<!-- Trigger the modal with a button -->
							<a href="index.php?page=pegawai"><button class="btn btn-primary btn-md pull-right"><i class="fa fa-angle-left"> </i> Kembali</button></a>
							<!-- <div class="clearfix"></div> -->
							<h3>Data Pegawai</h3>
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
                        <?php
                        }
                            $jk = "";
                            if($hasil['jk']=="L"){
                                $jk = "Laki - Laki";
                            }else{
                                $jk = "Perempuan";
                            }?>
						<table class="table table-striped">
								<tr>
									<td>Nomor Identitas Pegawai</td>
									<td><?php echo $hasil['nip'];?></td>
								</tr>
								<tr>
									<td>Nama Lengkap</td>
									<td><?php echo $hasil['nm_pegawai'];?></td>
								</tr>
								<tr>
									<td>Jenis Kelamin</td>
									<td><?php echo $jk;?></td>
                                </tr>
                                <tr>
									<td>Tempat. Tanggal Lahir</td>
									<td><?php echo $hasil['tmpt_lahir']." ".$tgl_lahir;?></td>
                                </tr>
                                <tr>
									<td>Jabatan</td>
									<td><?php echo $hasil['jabatan'];?></td>
                                </tr>
                                <tr>
									<td>Alamat Lengkap</td>
                                    <td><?php echo $hasil['alamat'];?>
                                        <br>
                                        <?php echo $alamat; ?></td>
								</tr>
								<tr>
									<td>Foto</td>
									<td> <img class="surat" src="assets/img/pegawai/<?php echo $hasil['foto'];?>" alt=""> </td>
								</tr>
								
						</table>
						<!-- <div class="clearfix" style="padding-top:16%;"></div> -->
				  </div>
              </div>
          </section>
      </section>
	
