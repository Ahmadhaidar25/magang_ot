 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
	$id = $_GET['ot'];
    $hasil = $ot -> ot_edit($id);
    $tgl_lahir = $ot -> tgl_indo($hasil['tgl_lahir']);
    $alamat = $ot -> get_wilayah($hasil['kode']);
    
?>
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
					<div>
						<!-- Trigger the modal with a button -->
						<a href="index.php?page=umur_jk"><button class="btn btn-primary btn-md pull-right"><i class="fa fa-angle-left"> </i> Kembali</button></a>
						<!-- <div class="clearfix"></div> -->
						<h3>Data Orang Terlantar</h3>
						<hr>
					</div>
					  	
						<?php if(isset($_GET['success-stok'])){?>
						<div class="alert alert-success">
							<p>Tambah Stok Berhasil !</p>
						</div>
						<?php }?>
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
                            $jk_ot = "";
                            if($hasil['jk_ot']=="L"){
                                $jk_ot = "Laki - Laki";
                            }else{
                                $jk_ot = "Perempuan";
                            }?>
						<table class="table table-striped">
								<tr>
									<td>Nomor Identitas Orang Terlantar</td>
									<td><?php echo $hasil['id_ot'];?></td>
								</tr>
								<tr>
									<td>Nomor Surat</td>
									<td><?php echo $hasil['no_surat'];?></td>
								</tr>
								<tr>
									<td>Nama Lengkap</td>
									<td><?php echo $hasil['nama'];?></td>
								</tr>
								<tr>
									<td>Jenis Kelamin</td>
									<td><?php echo $jk_ot;?></td>
                                </tr>
                                <tr>
									<td>Tempat. Tanggal Lahir</td>
									<td><?php echo $hasil['tmpt_lahir']." ".$tgl_lahir;?></td>
                                </tr>
                                <tr>
									<td>Agama</td>
									<td><?php echo $hasil['agama'];?></td>
                                </tr>
                                <tr>
									<td>Status Pernikahan</td>
									<td><?php echo $hasil['sts_nikah'];?></td>
                                </tr>
                                <tr>
									<td>Pekerjaan</td>
									<td><?php echo $hasil['pekerjaan'];?></td>
                                </tr>
                                <tr>
									<td>Alamat Lengkap</td>
                                    <td><?php echo $hasil['alamat'];?>
                                        <br>
                                        <?php echo $alamat; ?></td>
								</tr>
								<tr>
									<td>Scan / Foto Surat</td>
									<td> <img class="surat" src="assets/img/ot/<?php echo $hasil['foto'];?>" alt=""> </td>
								</tr>
								
						</table>
						<!-- <div class="clearfix" style="padding-top:16%;"></div> -->
				  </div>
              </div>
          </section>
      </section>
	
