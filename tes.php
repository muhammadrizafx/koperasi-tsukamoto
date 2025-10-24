<?php
// Create database connection using config file
include_once("koneksi.php");
 
// Fetch all users data from database
$result = mysql_query("SELECT * FROM tbl_alternatif");
?>
 
<html>
<head>    
    <title>Homepage</title>
</head>
 
<body>


 
    <table width='80%' border=0>
 
    <tr >
        <th >Nama</th><th>Jumlah Anggota</th><th>Jumlah Karyawan</th><th>Total Modal</th><th>Volume Usaha</th><th>Asset</th><th>Alamat</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
   
        echo "<td align=center>".$user_data['nama_koperasi']."</td>";
        echo "<td align=center>".$user_data['k1']."</td>"; 
        echo "<td align=center>".$user_data['k2']."</td>"; 
	echo "<td align=center>".$user_data['k3']."</td>"; 
	echo "<td align=center>".$user_data['k4']."</td>"; 
	echo "<td align=center>".$user_data['k5']."</td>"; 
	echo "<td align=center>".$user_data['k6']."</td>"; 


		 echo "<td align=center><a href='delete.php?id=$user_data[kode_id]'>Delete</a></td></tr>";        
       // echo "<td align=center><a href='edit.php?id=$user_data[no_id]'>Edit</a> | <a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
	<br></br>


<input type='button' value='Tambah' onClick='top.location="library2.php"'>
<br></br>
</body>
</html>