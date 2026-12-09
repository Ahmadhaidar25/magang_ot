 <!--sidebar end-->
 
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <section id="main-content">
      	<section class="wrapper">

      		<div class="row">
      			<div class="col-lg-12 main-chart">
      				<h3>Data Orang Terlantar Di Kab.Karawang</h3>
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
      				<table class="table table-striped" id="example1">
      					<form action="" method="POST" name="submit" id="cari">
      						<tr>
      							<td>Jangkauan Usia</td>
      							<td>
      								<select name="usia" class="form-control" required id="usia">
      									<option value="#">Usia Antara</option>
      									<option value="OT_1">10 Tahun - 25 Tahun</option>
      									<option value="OT_2">26 Tahun - 35 Tahun</option>
      									<option value="OT_3">36 Tahun - 45 Tahun</option>
      									<option value="OT_4">46 Tahun - 70 Tahun</option>
      								</select>
      							</td>
      							
      							<td>Jenis Kelamin</td>
      							<td>
      								<select name="jk" class="form-control" required id="jk">
      									<option value="#">Jenis Kelamin</option>
      									<option value="L">Laki - laki</option>
      									<option value="P">Perempuan</option>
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
      			var usia = $('#usia').val();
      			var jk = $('#jk').val();
      			var data = "usia="+usia+"&jk="+jk;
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
