<?php

	?>
<!DOCTYPE HTML>
<!-- Website Template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Paint Republic Website Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
	 <style>
		img.slide { 
			position: absolute; 
			display:none;
		} 
		</style>
		
	<script src="http://code.jquery.com/jquery-2.1.1.js"></script>
		<script>
		$(document).ready(function() {
			$(".slide:first").show();
			setInterval(function(){ Next($('.slide:visible'))}, 2400);

		});
		function Next(slide) {
			slide.fadeOut();
			if(typeof slide.next().attr('src') !== 'undefined') {
				slide.next().fadeIn();
			} else {
				$('.slide:first').fadeIn();
			}
		}
		</script>
</head>
<body>
	<div id="header">
		<div>
			<a href="home.php" class="logo"><img src="images/logo.png" alt=""></a>
			<ul>
				<li class="selected">
					<a href="index.php">home</a>
				</li>
				<li>
					<a href="login">Kalkulasi</a>
				</li>
				<li>
				
					<a href="about.php">about us</a>
				</li>
				<li>
					<a href="contact.php">contact us</a>
				</li>
             
			</ul>
		</div>
	</div>
	<div id="body">
		<marquee direction="left">Pahlawan yang setia itu berkorban, bukan buat dikenal namanya, tetapi semata-mata membela cita-cita.</marquee>

		<div class="body">
			<div>
			<img class="slide" src="gambar/beach1.jpg"/>
			<img class="slide" src="gambar/2.jpg"/>
			<img class="slide" src="gambar/3.jpg"/>
			<img class="slide" src="gambar/4.jpg"/>
</div>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
		<br></br>
	

			<h1>Koperasi</h1>
			<p>
			Koperasi adalah usaha bersama untuk memperbaiki nasib penghidupan ekonomi berdasarkan tolong menolong. Semangat tolong menolong tersebut didorong oleh keinginan memberi jasa kepada kawan berdasarkan ‘seorang buat semua dan semua buat seorang. Tujuan dari koperasi adalah memajukan kesejahteraan anggota pada
khususnya dan masyarakat pada umumnya, serta inkut membangun tatanan perekonomian nasional, dalam rangka mewujudkan masyarakat yang maju, adil, dan makmur berlandaskan Pancasila dan Undang-Undang Dasar 1945. Fungsi Koperasi untuk Indonesia tertuang dalam pasal 4 UU. No. 25 tahun 1992 tentang perkoperasian 

			</p>
		</div>

	</div>
    <?php 
	include "footer.php";
	?>