<?php
session_start();

$act=$_GET['act'];
include "../../koneksi.php";


$tampil=mysql_query("SELECT * FROM tbl_gejala");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris;
		$autoid = "GA0".$kodeid;
		$kodeya = "GA0".($baris-1);
		$kodeid = "GA0".($baris+1);
	}else{
		$autoid="GA001";
	}
	echo "$baris";
	
$id_gejala=mysql_real_escape_string ($_POST['id_gejala']);
$nm_gejala=mysql_real_escape_string($_POST['nm_gejala']);
$cf_susu=mysql_real_escape_string($_POST['cf_susu']);
$cf_obat=mysql_real_escape_string($_POST['cf_obat']);
$cf_cuaca=mysql_real_escape_string($_POST['cf_cuaca']);
$ya=mysql_real_escape_string($_POST['ya']);
$kodehapus = $_GET['id_gejala'];


if($_POST['simpan']){
	mysql_query("insert into tbl_gejala values('$id_gejala','$nm_gejala','$cf_susu','$cf_obat','$cf_cuaca','$ya')") or die (mysql_error());	
	$q="UPDATE tbl_gejala set ya = '$kodeid' WHERE id_gejala = '$autoid'";
	mysql_query($q)or die(mysql_error());
	
//	$z="UPDATE tbl_gejala set ya = '$kodeid' WHERE id_gejala = '$autoid'";
//	mysql_query($z)or die(mysql_error());

	}elseif($_POST['ubah']) {
	$q="update tbl_gejala set  nm_gejala='$nm_gejala', cf_susu='$cf_susu', cf_obat='$cf_obat', cf_cuaca='$cf_cuaca' where id_gejala	='$id_gejala'";
	mysql_query($q)or die(mysql_error());
	}elseif($act=='hapus'){
	$z="UPDATE tbl_gejala set ya = 'FA001' WHERE id_gejala = '$kodeya'";
	mysql_query($z)or die(mysql_error());	
	
	$w="delete from tbl_gejala WHERE id_gejala = '$kodehapus'";
	mysql_query($w)or die(mysql_error());	
	}

header("location:../../mod.php?mod=pasien");

?>
