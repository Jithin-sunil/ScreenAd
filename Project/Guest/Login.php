<?php
 include("../Assets/Connection/Connection.php");
 session_start();
 if(isset($_POST["btn_Submit"]))
 {
	 $email=$_POST['txt_email'];
	 $password=$_POST['txt_password'];
	 echo $selQry="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	  $row1=$Con->query($selQry);
	  
	  
	  $selQry1="select * from tbl_addisplayers where addisplayers_email='".$email."' and addisplayers_password='".$password."'";
	  $row2=$Con->query($selQry1);
	  
	  $selQry2="select * from tbl_adprovider where adprovider_email='".$email."' and adprovider_password='".$password."'";
	  $row3=$Con->query($selQry2);
	  
	  if($data1=$row1->fetch_assoc())
	  {
		  $_SESSION['aid']=$data1['admin_id'];
		   $_SESSION['aname']=$data1['admin_name'];
		  header("location:../Admin/Homepage.php");
	  }
	  else if($addisplayersdata=$row2->fetch_assoc())
	  {
	  $_SESSION['addid']=$addisplayersdata['addisplayers_id'];
	  $_SESSION['addname']=$addisplayersdata['addisplayers_name'];
	  header("location:../AdDisplayer/Homepage.php");
 }
 else if ($adproviderdata=$row3->fetch_assoc())
 {
	  $_SESSION['adpid']=$adproviderdata['adprovider_id'];
	  $_SESSION['adpname']=$adproviderdata['adprovider_name'];
	  header("location:../AdProvider/Homepage.php");
 }
else
 {
	 ?>
			 <script>
			 alert("Invalid Login");
			 window.location="Login.php";
			 </script>
			 <?php
		 }
	 }
	 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h2><u>Login</u></h2>
<p>&nbsp;</p>
<form id="form1" name="form1" method="post" action="">
  <table width="257" border="1">
    <tr>
      <td width="169">Email</td>
      <td width="72"><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>