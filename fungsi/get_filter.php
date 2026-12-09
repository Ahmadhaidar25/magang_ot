<?php 
include '../config.php';
$db = $config;

// $tanggal = new DateTime($isi['tgl_lahir']);
// $hari_ini = new DateTime('today');
// $y = $hari_ini->diff($tanggal)->y;
?>
<?php 
if(isset($_POST['tujuan'])){
    $tujuan = $_POST['tujuan'];
    $sql = "SELECT * FROM ot WHERE sts_wilayah='$tujuan'";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasils = $row -> fetchAll();

    ?>
    <table class="table table-bordered table-striped" id="example1">
        <thead>
            <tr style="background:#DFF0D8;color:#333;">
                <th>No.</th>
                <th>Nomor Identitas</th>
                <th>No Surat Kepolisian</th>
                <th>Nama Orang Terlantar</th>
                <th>Usia</th>
                <th>Alamat</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <tr>
        <?php
        $no=1;
        foreach($hasils as $isi) {
            $tanggal = new DateTime($isi['tgl_lahir']);
            $hari_ini = new DateTime('today');
            $y = $hari_ini->diff($tanggal)->y;
    ?>
        <tr>
            <td><?php echo $no;?></td>
            <td><?php echo $isi['id_ot'];?></td>
            <td><?php echo $isi['no_surat'];?></td>
            <td><?php echo $isi['nama'];?></td>
            <td><?php echo $y."  Tahun";?></td>
            <td><?php echo $isi['alamat'];?></td>
            <td><img class="ot_foto" src="./assets/img/ot/<?php echo $isi['foto'];?>" alt=""></td>
            <td>
                <a href="index.php?page=zona_tujuan/details&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
                <!-- <a href="index.php?page=ot/edit&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
                <a href="fungsi/hapus/hapus.php?ot=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Orang Terlantar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a> -->
        
            </td>
        </tr>
    <?php 
            $no++; 
            
        }
    ?>
        </tr>
        </tbody>
        </table>

    <?php


} else{
    $usia = $_POST['usia'];
    $jk = $_POST['jk'];
    $where = '';

if($usia == "OT_1"){
    // usia 10 sampai 25
    $where = "((YEAR(NOW()) - YEAR(tgl_lahir)) >= 10 AND (YEAR(NOW()) - YEAR(tgl_lahir)) <= 25) AND jk_ot = '$jk'";
    $sql = "SELECT * FROM ot WHERE $where";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasils = $row -> fetchAll();
    
	?>
    <table class="table table-bordered table-striped" id="example1">
        <thead>
            <tr style="background:#DFF0D8;color:#333;">
                <th>No.</th>
                <th>Nomor Identitas</th>
                <th>No Surat Kepolisian</th>
                <th>Nama Orang Terlantar</th>
                <th>Usia</th>
                <th>Alamat</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <tr>
        <?php
        $no=1;
        foreach($hasils as $isi) {
            $tanggal = new DateTime($isi['tgl_lahir']);
            $hari_ini = new DateTime('today');
            $y = $hari_ini->diff($tanggal)->y;
    ?>
        <tr>
            <td><?php echo $no;?></td>
            <td><?php echo $isi['id_ot'];?></td>
            <td><?php echo $isi['no_surat'];?></td>
            <td><?php echo $isi['nama'];?></td>
            <td><?php echo $y."  Tahun";?></td>
            <td><?php echo $isi['alamat'];?></td>
            <td><img class="ot_foto" src="./assets/img/ot/<?php echo $isi['foto'];?>" alt=""></td>
            <td>
                <a href="index.php?page=umur_jk/details&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
                <!-- <a href="index.php?page=ot/edit&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
                <a href="fungsi/hapus/hapus.php?ot=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Orang Terlantar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a> -->
        
            </td>
        </tr>
    <?php 
            $no++; 
            
        }
    ?>
        </tr>
        </tbody>
        </table>

    <?php 
    
    }elseif($usia == "OT_2"){
        // usia 26 sampai 35
        $where = "((YEAR(NOW()) - YEAR(tgl_lahir)) >= 26 AND (YEAR(NOW()) - YEAR(tgl_lahir)) <= 35) AND jk_ot = '$jk'";
        $sql = "SELECT * FROM ot WHERE $where";
        $row = $db -> prepare($sql);
        $row -> execute();
        $hasils = $row -> fetchAll();
        
        ?>
        <table class="table table-bordered table-striped" id="example1">
            <thead>
                <tr style="background:#DFF0D8;color:#333;">
                    <th>No.</th>
                    <th>Nomor Identitas</th>
                    <th>No Surat Kepolisian</th>
                    <th>Nama Orang Terlantar</th>
                    <th>Usia</th>
                    <th>Alamat</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <tr>
            <?php
            $no=1;
            foreach($hasils as $isi) {
                $tanggal = new DateTime($isi['tgl_lahir']);
                $hari_ini = new DateTime('today');
                $y = $hari_ini->diff($tanggal)->y;
        ?>
            <tr>
                <td><?php echo $no;?></td>
                <td><?php echo $isi['id_ot'];?></td>
                <td><?php echo $isi['no_surat'];?></td>
                <td><?php echo $isi['nama'];?></td>
                <td><?php echo $y;?></td>
                <td><?php echo $isi['alamat'];?></td>
                <td><img class="ot_foto" src="./assets/img/ot/<?php echo $isi['foto'];?>" alt=""></td>
                <td>
                    <a href="index.php?page=umur_jk/details&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
                    <!-- <a href="index.php?page=ot/edit&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
                    <a href="fungsi/hapus/hapus.php?ot=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Orang Terlantar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a>
             -->
                </td>
            </tr>
        <?php 
                $no++; 
                
            }
        ?>
            </tr>
            </tbody>
            </table>
    
        <?php 
    }
elseif($usia == "OT_3"){
    // usia 36 sampai 45
    $where = "((YEAR(NOW()) - YEAR(tgl_lahir)) >= 36 AND (YEAR(NOW()) - YEAR(tgl_lahir)) <= 45) AND jk_ot = '$jk'";
    $sql = "SELECT * FROM ot WHERE $where";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasils = $row -> fetchAll();
    
    ?>
    <table class="table table-bordered table-striped" id="example1">
        <thead>
            <tr style="background:#DFF0D8;color:#333;">
                <th>No.</th>
                <th>Nomor Identitas</th>
                <th>No Surat Kepolisian</th>
                <th>Nama Orang Terlantar</th>
                <th>Usia</th>
                <th>Alamat</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <tr>
        <?php
        $no=1;
        foreach($hasils as $isi) {
            $tanggal = new DateTime($isi['tgl_lahir']);
            $hari_ini = new DateTime('today');
            $y = $hari_ini->diff($tanggal)->y;
    ?>
        <tr>
            <td><?php echo $no;?></td>
            <td><?php echo $isi['id_ot'];?></td>
            <td><?php echo $isi['no_surat'];?></td>
            <td><?php echo $isi['nama'];?></td>
            <td><?php echo $y;?></td>
            <td><?php echo $isi['alamat'];?></td>
            <td><img class="ot_foto" src="./assets/img/ot/<?php echo $isi['foto'];?>" alt=""></td>
            <td>
                <a href="index.php?page=umur_jk/details&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
                <!-- <a href="index.php?page=ot/edit&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
                <a href="fungsi/hapus/hapus.php?ot=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Orang Terlantar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a> -->
        
            </td>
        </tr>
    <?php 
            $no++; 
            
        }
    ?>
        </tr>
        </tbody>
        </table>

    <?php 
}
elseif($usia == "OT_4"){
    // usia 46 sampai 70`
    $where = "((YEAR(NOW()) - YEAR(tgl_lahir)) >= 46 AND (YEAR(NOW()) - YEAR(tgl_lahir)) <= 70) AND jk_ot = '$jk'";
    $sql = "SELECT * FROM ot WHERE $where";
    $row = $db -> prepare($sql);
    $row -> execute();
    $hasils = $row -> fetchAll();
    
    ?>
    <table class="table table-bordered table-striped" id="example1">
        <thead>
            <tr style="background:#DFF0D8;color:#333;">
                <th>No.</th>
                <th>Nomor Identitas</th>
                <th>No Surat Kepolisian</th>
                <th>Nama Orang Terlantar</th>
                <th>Usia</th>
                <th>Alamat</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <tr>
        <?php
        $no=1;
        foreach($hasils as $isi) {
            $tanggal = new DateTime($isi['tgl_lahir']);
            $hari_ini = new DateTime('today');
            $y = $hari_ini->diff($tanggal)->y;
    ?>
        <tr>
            <td><?php echo $no;?></td>
            <td><?php echo $isi['id_ot'];?></td>
            <td><?php echo $isi['no_surat'];?></td>
            <td><?php echo $isi['nama'];?></td>
            <td><?php echo $y;?></td>
            <td><?php echo $isi['alamat'];?></td>
            <td><img class="ot_foto" src="./assets/img/ot/<?php echo $isi['foto'];?>" alt=""></td>
            <td>
                <a href="index.php?page=umur_jk/details&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-primary btn-xs">Details</button></a>
                <!-- <a href="index.php?page=ot/edit&ot=<?php echo $isi['id_ot'];?>"><button class="btn btn-warning btn-xs">Edit</button></a>
                <a href="fungsi/hapus/hapus.php?ot=hapus&id_ot=<?php echo $isi['id_ot'];?>" onclick="javascript:return confirm('Hapus Data Orang Terlantar ?');"><button class="btn btn-danger btn-xs">Hapus</button></a>
         -->
            </td>
        </tr>
    <?php 
            $no++; 
            
        }
    ?>
        </tr>
        </tbody>
        </table>

    <?php 
}
}
?>