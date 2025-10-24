<?php

include "koneksi.php";
	mysql_query("delete from tbl_diagnosa");	

$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($user_data = mysql_fetch_array($result)) {         
       	$nama=$user_data['nama_koperasi'];
        $k1=$user_data['k1'];
        $k2=$user_data['k2'];    
		$k3=$user_data['k3'];
		$k4=$user_data['k4'];
        $k5=$user_data['k5'];
	
		if ($k1>=75){
		$lulus_k1=1;
	}elseif(25<$k1 and $k1<=75){
		$lulus_k1=($k1-25)/(75-25);
	}elseif($k1<=25){
		$lulus_k1=0;
	}	
	
		if ($k2>=75){
		$lulus_k2=1;
	}elseif(25<$k2 and $k2<=75){
		$lulus_k2=($k2-25)/(75-25);
	}elseif($k2<=25){
		$lulus_k2=0;
	}
		if ($k3>=75){
		$lulus_k3=1;
	}elseif(25<$k3 and $k3<=75){
		$lulus_k3=($k3-25)/(75-25);
	}elseif($k3<=25){
		$lulus_k3=0;
	}
	
	
	if ($k4>=75){
		$lulus_k4=1;
	}elseif(25<$k4 and $k4<=75){
		$lulus_k4=($k4-25)/(75-25);
	}elseif($k4<=25){
		$lulus_k4=0;
	}
	
	if ($k5>=75){
		$lulus_k5=1;
	}elseif(25<$k5 and $k5<=75){
		$lulus_k5=($k5-25)/(75-25);
	}elseif($k5<=25){
		$lulus_k5=0;
	}

	
	if ($k1<=25){
		$rendahk1=1;
	}elseif(25<$k1 and $k1<=75){
		$rendahk1=(75-$k1)/(75-25);
	}elseif($k1>=75){
		$rendahk1=0;
	}
	
	if ($k2<=25){
		$rendahk2=1;
	}elseif(25<$k2 and $k2<=75){
		$rendahk2=(75-$k2)/(75-25);
	}elseif($k2>=75){
		$rendahk2=0;
	}		

	if ($k3<=25){
		$rendahk3=1;
	}elseif(25<$k3 and $k3<=75){
		$rendahk3=(75-$k3)/(75-25);
	}elseif($k3>=75){
		$rendahk3=0;
	}
	
	
	if ($k4<=25){
		$rendahk4=1;
	}elseif(25<$k4 and $k4<=75){
		$rendahk4=(75-$k4)/(75-25);
	}elseif($k1>=75){
		$rendahk4=0;
	}
	
	if ($k5<=25){
		$rendahk5=1;
	}elseif(25<$k5 and $k5<=75){
		$rendahk5=(75-$k5)/(75-25);
	}elseif($k1>=75){
		$rendahk5=0;
	}
	
	


$s1=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s2=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s3=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$lulus_k4,$rendahk5),2);
$s4=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$rendahk4,$lulus_k5),2);
$s5=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$lulus_k4,$lulus_k5),2);
$s6=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s7=number_format(min($rendahk1,$rendahk2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s8=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$lulus_k4,$rendahk5),2);
$s9=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$rendahk4,$lulus_k5),2);
$s10=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$lulus_k4,$lulus_k5),2);
$s11=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s12=number_format(min($rendahk1,$lulus_k2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s13=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$lulus_k4,$rendahk5),2);
$s14=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$lulus_k4,$rendahk5),2);
$s15=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$lulus_k4,$rendahk5),2);
$s16=number_format(min($rendahk1,$rendahk2,$lulus_k3,$lulus_k4,$rendahk5),2);
$s17=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$rendahk4,$lulus_k5),2);
$s18=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$rendahk4,$lulus_k5),2);
$s19=number_format(min($rendahk1,$lulus_k2,$lulus_k3,$rendahk4,$lulus_k5),2);
$s20=number_format(min($lulus_k1,$rendahk2,$rendahk3,$lulus_k4,$lulus_k5),2);
$s21=number_format(min($rendahk1,$rendahk2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s22=number_format(min($rendahk1,$rendahk2,$lulus_k3,$lulus_k4,$lulus_k5),2);
$s23=number_format(min($lulus_k1,$lulus_k2,$lulus_k3,$rendahk4,$rendahk5),2);
$s24=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$lulus_k4,$rendahk5),2);
$s25=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$lulus_k4,$rendahk5),2);
$s26=number_format(min($rendahk1,$lulus_k2,$lulus_k3,$lulus_k4,$rendahk5),2);
$s27=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$rendahk4,$lulus_k5),2);
$s28=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$rendahk4,$lulus_k5),2);
$s29=number_format(min($rendahk1,$lulus_k2,$lulus_k3,$rendahk4,$lulus_k5),2);
$s30=number_format(min($lulus_k1,$rendahk2,$rendahk3,$lulus_k4,$lulus_k5),2);
$s31=number_format(min($rendahk1,$lulus_k2,$rendahk3,$lulus_k4,$lulus_k5),2);
$s32=number_format(min($rendahk1,$rendahk2,$rendahk3,$lulus_k4,$lulus_k5),2);
$s33=number_format(min($lulus_k1,$lulus_k2,$rendahk3,$rendahk4,$rendahk5),2);
$s34=number_format(min($lulus_k1,$rendahk2,$lulus_k3,$rendahk4,$rendahk5),2);
$s35=number_format(min($rendahk1,$lulus_k2,$lulus_k3,$rendahk4,$rendahk5),2);
$s36=number_format(min($lulus_k1,$rendahk2,$rendahk3,$rendahk4,$rendahk5),2);
$s37=number_format(min($rendahk1,$lulus_k2,$rendahk3,$rendahk4,$rendahk5),2);
$s38=number_format(min($rendahk1,$rendahk2,$rendahk3,$rendahk4,$rendahk5),2);

	
	$z1=75-(25*$s1);
	$z2=75-(25*$s2);
	$z3=75-(25*$s3);
	$z4=75-(25*$s4);
	$z5=75-(25*$s5);
	$z6=75-(25*$s6);
	$z7=75-(25*$s7);
	$z8=75-(25*$s8);
	$z9=75-(25*$s9);
	$z10=75-(25*$s10);
	$z11=75-(25*$s11);
	$z12=75-(25*$s12);
	$z13=75-(25*$s13);
	$z14=75-(25*$s14);
	$z15=75-(25*$s15);
	$z16=75-(25*$s16);
	$z17=75-(25*$s17);
	$z18=75-(25*$s18);
	$z19=75-(25*$s19);
	$z20=75-(25*$s20);
	$z21=75-(25*$s21);
	$z22=75-(25*$s22);
	$z23=75-(25*$s23);
	$z24=75-(25*$s24);
	$z25=75-(25*$s25);
	$z26=75-(25*$s26);
	$z27=75-(25*$s27);
	$z28=75-(25*$s28);
	$z29=75-(25*$s29);
	$z30=75-(25*$s30);
	$z31=75-(25*$s31);
	$z32=75-(25*$s32);
	$z33=75-(25*$s33);
	$z34=75-(25*$s34);
	$z35=75-(25*$s35);
	$z36=75-(25*$s36);
	$z37=75-(25*$s37);
	$z38=75-(25*$s38);


	
	$total_az= ($z1*$s1)+($z2*$s2)+($z3*$s3)+($z4*$s4)+($z5*$s5)+($z6*$s6)+($z7*$s7)+($z8*$s8)+($z9*$s9)+($z10*$s10)+($z11*$s11)+($z12*$s12)+($z13*$s13)+($z14*$s14)+($z15*$s15)+($z16*$s16)+($z17*$s17)+($z18*$s18)+($z19*$s19)+($z20*$s20)+($z21*$s21)+($z22*$s22)+($z23*$s23)+($z24*$s24)+($z25*$s25)+($z26*$s26)+($z27*$s27)+($z28*$s28)+($z29*$s29)+($z30*$s30)+($z31*$s31)+($z32*$s32)+($z33*$s33)+($z34*$s34)+($z35*$s35)+($z36*$s36)+($z37*$s37)+($z38*$s38);

	$total_z= $s1+$s2+$s3+$s4+$s5+$s6+$s7+$s8+$s9+$s10+$s11+$s12+$s13+$s14+$s15+$s16+$s17+$s18+$s19+$s20+$s21+$s22+$s23+$s24+$s25
	+$s26+$s27+$s28+$s29+$s30+$s31+$s32+$s33+$s34+$s35+$s36+$s37+$s38;
	
	echo "1- $s1<br></br>";
	echo "2-$s2<br></br>";
	echo "3- $s3<br></br>";
	echo "4- $s4<br></br>";
	echo "5-$s5<br></br>";
	echo "6- $s6<br></br>";
	echo "7- $s7<br></br>";
	echo "8-$s8<br></br>";
	echo "9-$s9<br></br>";
	echo "10- $s10<br></br>";
	echo "11- $s11<br></br>";
	echo "12- $s12<br></br>";
	echo "13- $s13<br></br>";
	echo "14- $s14<br></br>";
	echo "15-$s15<br></br>";
	echo "16-$s16<br></br>";
	echo "17-$s17<br></br>";
	echo "18-$s18<br></br>";
	echo "19-$s19<br></br>";
	echo "20-$s20<br></br>";
	echo "21-$s21<br></br>";
	echo "22-$s22<br></br>";
	echo "23-$s23<br></br>";
	echo "24-$s24<br></br>";
	echo "25-$s25<br></br>";
	echo "26-$s26<br></br>";
	echo "27-$s27<br></br>";
	echo "28-$s28<br></br>";
	echo "29-$s29<br></br>";
	echo "30-$s30<br></br>";
	echo "31-$s31<br></br>";
	echo "32-$s32<br></br>";
	echo "33-$s33<br></br>";
	echo "34-$s34<br></br>";
	echo "35-$s35<br></br>";
	echo "36-$s36<br></br>";
	echo "37-$s37<br></br>";
	echo "38-$s38<br></br>";
	
	
	echo $total_z;
	
if($total_az>1){
	$nilaisistem=number_format($total_az/$total_z,2);
}else{
		$nilaisistem=0;

}

	$tampil=mysql_query("SELECT * FROM tbl_diagnosa");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "K00".$kodeid;
	}else{
		$autoid="K001";
	}
	mysql_query("INSERT INTO tbl_diagnosa VALUES('$autoid','$nama','$nilaisistem')");	
 }

header("location:library3.php");
?>