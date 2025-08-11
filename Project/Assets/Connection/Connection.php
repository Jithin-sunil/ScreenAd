<?php
$Server="localhost";
$User="root";
$Password="";
$Db="db_screenadsmanagementsystem";
$Con=mysqli_connect($Server,$User,$Password,$Db);
if(!$Con)
{
	echo"Connection error";
}
?>