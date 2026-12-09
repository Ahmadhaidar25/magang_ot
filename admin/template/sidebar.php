   
      <!-- **********************************************************************************************************************************************************
      MAIN SIDEBAR MENU
      *********************************************************************************************************************************************************** -->
      <!--sidebar start-->
<?php 
  $id = $_SESSION['data']['nip'];
  $hasil_profil = $user -> user($id);
?>
      <aside>
          <div id="sidebar"  class="nav-collapse ">
              <!-- sidebar menu start-->
              <ul class="sidebar-menu" id="nav-accordion">
              
              	  <p class="centered"><a><img src="assets/img/pegawai/<?php echo $hasil_profil['foto'];?>" class="img-circle" width="100" height="110"></a></p>
              	  <h5 class="centered"><?php echo $hasil_profil['nm_pegawai'];?></h5>
              	  <h5 class="centered">( <?php echo $hasil_profil['nip'];?> )</h5>
              	  	
                  <li class="mt">
                      <a href="index.php">
                          <i class="fa fa-home"></i>
                          <span>PROFIL DINAS</span>
                      </a>
                  </li>

                  <li class="sub-menu">
                      <a href="index.php?page=ot">
                          <i class="fa fa-table fa-fw "></i>
                          <span>DATA ORANG TERLANTAR</span>
                      </a>
                  </li>

                  <li class="sub-menu">
                      <!-- <a href="javascript:;" > -->
                        <a  href="index.php?page=srt_keluar">
                          <i class="fa fa-envelope fa-fw"></i>
                          <span> SURAT KELUAR<span style="padding-left:2px;"></span></span>
                      </a>
                      <!-- <ul class="sub">
                          <li><a  href="index.php?page=srt_masuk"> Surat Masuk</a></li>
                          <li><a  href="index.php?page=srt_keluar"> Surat Keluar</a></li>
                      </ul> -->
                  </li>

                  <li class="sub-menu">
                      <a href="javascript:;" >
                          <i class="fa fa-desktop fa-fw"></i>
                          <span>LAPORAN <span style="padding-left:2px;"> <i class="fa fa-angle-down"></i></span></span>
                      </a>
                      <ul class="sub">
                        <!-- <li><a  href="index.php?page=ot">Data Orang Terlantar</a></li> -->
                        <li><a  href="index.php?page=umur_jk">Umur dan Jenis kelamin</a></li>
                        <li><a  href="index.php?page=zona_tujuan">Zona Tujuan</a></li>
                      </ul>
                  </li>

                    <?php 
                        if($_SESSION['level']=="ADM"){

                        
                    ?>
                  <li class="sub-menu">
                      <a href="javascript:;" >
                          <i class="fa fa-cog"></i>
                          <span>Pengaturan <span style="padding-left:2px;"> <i class="fa fa-angle-down"></i></span></span>
                      </a>
                      <ul class="sub">
                      <!-- <i class="fa fa-user "></i>  -->
                          <li><a  href="index.php?page=user">Pengguna</a></li>
                          <li><a href="index.php?page=pegawai">Pegawai</a></li>
                      </ul>
                  </li>
                <!-- end if -->
                <?php
                } 
                ?>
              </ul>
              <!-- sidebar menu end-->
          </div>
      </aside>
      <!--sidebar end-->
      
