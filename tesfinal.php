<?php
// Create database connection using config file
include_once("koneksi.php");
 
// Fetch all users data from database
$result = mysql_query("SELECT * FROM tbl_diagnosa ");
?>
 
<html>
<head>    
    <title>Homepage</title>
</head>
 
<body>

 
    <table width='50%' border=0>
 
    <tr >
    
        <th >Kode</th>    <th >Nama Koperasi</th> <th>Nilai</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
		echo "<td align=center>".$user_data['kode_id']."</td>";
        echo "<td align=center>".$user_data['nama_koperasi']."</td>";
        echo "<td align=center>".$user_data['nilai']."</td>";    



		// echo "<td align=center><a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
       // echo "<td align=center><a href='edit.php?id=$user_data[no_id]'>Edit</a> | <a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
</body>
</html>