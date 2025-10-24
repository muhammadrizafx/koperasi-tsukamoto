
<?php
include "koneksi.php"
?>


 
<?php
session_start();
if(!isset($_SESSION['username'])){
	
	echo "<script>alert('Silahkan Login Terlebih Dahulu')</script>";
	echo "<center><a href='login/'>Login</a></center>";
die("<center>Silahkan Login kembali</center>");

}


if($_SESSION['kategori']!="user"){

	die("anda bukan user");
	
	}
	/*
  session_start();
  if(empty($_SESSION['username'])) {
	  header ("location: form_login.php");
  }
  */
  ?>
<!DOCTYPE HTML>
<!-- Website Template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Color Library - Paint Republic Website Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
    	<link rel="stylesheet" type="text/css" href="/easyui/themes/default/easyui.css">
	<link rel="stylesheet" type="text/css" href="http://www.jeasyui.com/easyui/themes/icon.css">
	<link rel="stylesheet" type="text/css" href="/easyui/themes/color.css">
	<link rel="stylesheet" type="text/css" href="/easyui/demo/demo.css">
	<script type="text/javascript" src="/easyui/jquery.min.js"></script>
	<script type="text/javascript" src="/easyui/jquery.easyui.min.js"></script>
</head>
<body>
<div id="header">
		<div>
			<a href="home.php" class="logo"><img src="images/logo.png" alt=""></a>
			<ul>
				<li >
					<a href="index.php">home</a>
				</li >
				<li class="selected">
					<a href="library.php">Kalkulasi</a>
				</li>
				<li>
				
					<a href="about.php">about us</a>
				</li>
				<li>
					<a href="contact.php">contact us</a>
				</li>
                <li>
              			<a href="logout.php">Logout</a>
                </li>
			</ul>
		</div>
	</div>

	<marquee direction="left">Pahlawan yang setia itu berkorban, bukan buat dikenal namanya, tetapi semata-mata membela cita-cita.</marquee>
	<br></br>
	<br></br><br></br>
	<center>
	 <?php 
		 include "tes.php";
		 ?>
		 <input type='button' value='Perhitungan' onClick='top.location="perhitungan.php"'>

		 </center>
	<?php
	include "footer.php"
	?>