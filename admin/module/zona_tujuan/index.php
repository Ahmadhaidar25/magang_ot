 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
						<h3>Data Orang Terlantar</h3>
                        <hr>
						<br/>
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
						<br/>
						<table class="table table-striped">
							<form action="" method="POST" name="submit" id="cari">
                                <tr>
									<td>Zona Tujuan Orang Terlantar</td>
									<td>
                                        <select name="tujuan" class="form-control" required id="tujuan">
											<option value="#">Daerah ujuan</option>
							    			<option value="1">Dalam Provinsi</option>
											<option value="2">Luar Provinsi</option>
						    			</select>
                                    </td>

                                    <td>
                                    <button type="submit" class="btn btn-primary" name="cari"><i class="fa fa-search"></i> Cari Data</button>
                                    </td>
                                </tr>
							</form>
						</table>
						<!-- <div class="clearfix" style="padding-top:16%;"></div> --> 
					</div>
              	</div>

                <!-- FILTER DATA OT -->
                <div class="modal-view" id="isi">
                </div>


          	</section>
      	</section>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
		<script>
		$(document).ready(function(){
			// alert('a');
			// ambil data ketika filter
			$("#cari").on("submit", function(e){
                e.preventDefault();
                var zona_tujuan = $('#tujuan').val();
				var data = "tujuan="+zona_tujuan;
				$.ajax({
					type: 'POST',
					url: "fungsi/get_filter.php",
					data: data,
					success: function(hasil) {
						$("#isi").html(hasil);
						
					}
				});
			});
        });
        </script>
