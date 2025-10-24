<html>
<head>
	<title>Tambah</title>
</head>
 
<body>
	<br/><br/>
 
	<form action="add.php" method="post" name="form1">
		<table width="50%" border="0">
			<tr> 
				<td>Nama Koperasi</td>
				<td><input type="text" name="nama"></td>
			</tr>
		
			<tr> 
				<td>Jumlah Anggota</td>
				<td><select name="k1">  
			 <option value="10">< 25</option>  
 			 <option value="20">25-49</option>  
			 <option value="30">50-74</option>  
			 <option value="40">75-99</option>  
			 <option value="50">100-124</option>  
			 <option value="60">125-149</option>  
			 <option value="70">150-174</option>  
			 <option value="80">175-199</option>  
			</select></td>
			</tr>
				<tr> 
				<td>Jumlah Karyawan</td>
			 <td><select name="k2">  
			 <option value="10">10</option>  
 			 <option value="20">20</option>  
			 <option value="30">30</option>  
			 <option value="40">40</option>  
			 <option value="50">50</option>  
			 <option value="60">60</option>  
			 <option value="70">70</option>  
			 <option value="80">80</option>  
			 <option value="90">90</option>  
			 <option value="100">100</option>  

			</select></td>			
			</tr>
				<tr> 
				<td>Total Modal</td>
			 <td><select name="k3">  
			 <option value="10">< 10 jt</option>  
 			 <option value="20">50 - 100 jt</option>  
			 <option value="30">100 - 200 jt</option>  
			 <option value="40">200 - 300 jt</option>  
			 <option value="50">300 - 400 jt</option>  
			 <option value="60">400 - 500 jt</option>  
			 <option value="70">500 - 600 jt</option>  
			 <option value="80">700 - 800 jt</option>  
			 <option value="90">800 - 900 jt</option>  
			 <option value="100">> 900 jt</option>  

			</select></td>		
			</tr>
				<tr> 
				<td>Volume Usaha</td>
			<td><select name="k4">  
			 <option value="10">< 10 jt</option>  
 			 <option value="20">50 - 100 jt</option>  
			 <option value="30">100 - 200 jt</option>  
			 <option value="40">200 - 300 jt</option>  
			 <option value="50">300 - 400 jt</option>  
			 <option value="60">400 - 500 jt</option>  
			 <option value="70">500 - 600 jt</option>  
			 <option value="80">700 - 800 jt</option>  
			 <option value="90">800 - 900 jt</option>  
			 <option value="100">> 900 jt</option>  

			</select></td>				</tr>
				<tr> 
				<td>Asset</td>
			<td><select name="k5">  
			 <option value="10">< 10 jt</option>  
 			 <option value="20">50 - 100 jt</option>  
			 <option value="30">100 - 200 jt</option>  
			 <option value="40">200 - 300 jt</option>  
			 <option value="50">300 - 400 jt</option>  
			 <option value="60">400 - 500 jt</option>  
			 <option value="70">500 - 600 jt</option>  
			 <option value="80">700 - 800 jt</option>  
			 <option value="90">800 - 900 jt</option>  
			 <option value="100">> 900 jt</option>  

			</select></td>				</tr>
			<tr> 
				<td>Alamat</td>
				<td><input type="text" name="k6"></td>
			</tr>
			<tr> 
				<td></td>
				<td><input type="submit" name="Submit" value="Add"></td>
			</tr>
		</table>
	</form>
	
	<?php
 
	// Check If form submitted, insert form data into users table.
	if(isset($_POST['Submit'])) {
		$nama = $_POST['nama'];
		$k1 = $_POST['k1'];
		$k2 = $_POST['k2'];
		$k3 = $_POST['k3'];
		$k4 = $_POST['k4'];
		$k5 = $_POST['k5'];
		$k6 = $_POST['k6'];


		

	

		
		
	include "koneksi.php";
				
	$tampil=mysql_query("SELECT * FROM tbl_alternatif");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris +1;
		$autoid = $kodeid;
	}else{
		$autoid="1";
	}
	mysql_query("INSERT INTO tbl_alternatif VALUES('$autoid','$nama','$k1','$k2','$k3','$k4','$k5','$k6')");
	
		include "koneksi.php";
		// Insert user data into table
	//	mysql_query("INSERT INTO tbl_lokasi VALUES('$autoid','$nama_lokasi','$jarak_lokasi','$jumlah_spot','$transportasi','$waktu','$biaya_lokasi','$tema')");
		
		// Show message when user added
		header("Location:library.php");
		//echo "User added successfully. <a href='library.php'>View Menu</a>";
	}
	?>
</body>
</html>