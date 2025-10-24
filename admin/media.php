<?php
session_start();
error_reporting(0);
include "timeout.php";
include "config/koneksi.php";

if($_SESSION[login]==1){
	if(!cek_login()){
		$_SESSION[login] = 0;
	}
}
if($_SESSION[login]==0){
  header('location:/logout.php');
}

?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Selamat Datang Di Aplikasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="rocklinux" >
		<script src="js/jquery.js"></script>
    <script src="js/bootstrap-transition.js"></script>
    <script src="js/bootstrap-alert.js"></script>
    <script src="js/bootstrap-modal.js"></script>
    <script src="js/bootstrap-dropdown.js"></script>
    <script src="js/bootstrap-scrollspy.js"></script>
    <script src="js/bootstrap-tab.js"></script>
    <script src="js/bootstrap-tooltip.js"></script>
    <script src="js/bootstrap-popover.js"></script>
    <script src="js/bootstrap-button.js"></script>
    <script src="js/bootstrap-collapse.js"></script>
    <script src="js/bootstrap-carousel.js"></script>
    <script src="js/bootstrap-typeahead.js"></script>
    <script src="js/bootstrap-affix.js"></script>

    <script src="js/holder/holder.js"></script>
    <script src="js/google-code-prettify/prettify.js"></script>

    <!-- Le styles -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/template.css" rel="stylesheet">
    <link href="js/google-code-prettify/prettify.css" rel="stylesheet">
    <style type="text/css">
      body {
        padding-top: 60px;
        padding-bottom: 40px;
      }
      .sidebar-nav {
        padding: 9px 0;
      }

      @media (max-width: 980px) {
        /* Enable use of floated navbar text */
        .navbar-text.pull-right {
          float: none;
          padding-left: 5px;
          padding-right: 5px;
        }
      }
    </style>
</head>

<body>
<!-- WRAPPER START -->
    <div class="navbar navbar-inverse navbar-fixed-top">
      <div class="navbar-inner">
        <div class="container-fluid">
          <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="brand" href="#">Administrator Gejala Penyakit</a>
          <div class="nav-collapse collapse">
            <p class="navbar-text pull-right">
              Selamat Datang <a href="#" class="navbar-link"> <?php echo $_SESSION['user'];?> |  <a href="logout.php" class="btn-small btn-danger">Logout</a></a>
            </p>
            <ul class="nav">
              <li class="active"><a href="media.php?mod=home">Beranda</a></li>
              <li><a href="mod.php?mod=pasien" >Gejala</a></li>
              
            </ul>
          </div><!--/.nav-collapse -->
        </div>
      </div>
    </div>
	<div class="bungkusisi">
	<div class="headjudul">
			<h2>Sistem Pakar Mendiagnosa Penyakit Alergi Anak</h2>
		<p>jl.Letjend Jamin Ginting No.111 Rambung Dalam - Binjai Kota Binjai</p>
	
	</div>
	<div class="kiriisi">
	 <h5><img src="images/icons/user.gif" width="18" height="18" alt="Latest Registered Users" /> Pasien Recent</h5>
		<form name="FLaporan" method="post" action="delete-banyak.php" onSubmit="return confirm('Hapus data terpilih?')">
			<table width="100%" align="center" cellpadding="3" cellspacing="0" class="table table-striped">
  			<tr>
  			<thead>
    		
    <td>ID Gejala</td>
    <td >Nama Gejala</td>

  
    </thead>
  </tr>
<?php
	include "config/koneksi.php";
	$myquery=("select * from tbl_gejala ");
	$psn=mysql_query($myquery) or die (mysql_error());
	while($dataku=mysql_fetch_object($psn))
	{
	
?>
  <tr>

  
    <td><?php echo  $dataku->id_gejala?></td>
    <td><?php echo  $dataku->nm_gejala?></td>
    
    <td align="center"><?php echo  $dataku->cf_susu?></td>
    <td align="center"><?php echo  $dataku->cf_obat?></td>
    <td align="center"><?php echo  $dataku->cf_cuaca?></td>
 
  </tr>
<?php
	}
?>
</table>
  </p>
</form>			

	</div>
	<div class="kananisi">
		<h5 style="margin-left:10px;">Statistik</h5>
					<?php include"statistik.php";?>  	
	
	
	
	</div>



</div>

<footer class="footer">
      <div class="container">
        <p>© 2017 Diagnosa Alergi Anak . Copyright by Fitri Ramadhani. All rights reserved.</a>.</p>
     
      </div>
    </footer>
</body>
</html>
