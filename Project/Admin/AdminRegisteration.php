<?php
$adminid="";
$adminname="";
$adminemail="";
$adminpass="";
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $password = $_POST['txt_pass'];
 $adminid=$_POST['txt_id'];
 
 
 if($adminid=="")
 {
     echo $insQry = "INSERT INTO tbl_admin(admin_name, admin_email,admin_password) VALUES ('$name', '$email', '$password')";
  if($Con->query($insQry))
  {
    ?>
     <script>
    alert("inserted");
   window.location="Adminregistration.php";
   </script>
     <?php
    }
  }
   else
   {
echo $upQry="update tbl_admin set  admin_name='".$name."',admin_email='".$email."',admin_password='".$password."' where admin_id='".$adminid."'";
  if($Con->query($upQry))
  {
   ?>
   <script>
   alert("updated")
   window.location="Adminregistration.php";
   </script>
   <?php
   
    
   }
  }
  
          }
 if(isset($_GET["Did"]))
 {
  $delQry="delete from tbl_admin where admin_id='".$_GET["Did"]."'";
  if($Con->query($delQry))
  {
  ?>
   <script>
   alert("deleted")
   window.location="Adminregistration.php";
   </script>
   <?php
  }
 }
if(isset($_GET["ed"]))
 {
  $selQry="select * from tbl_admin where admin_id='".$_GET["ed"]."'";
  $row=$Con->query($selQry);
  $data=$row->fetch_assoc();
  $adminid= $data['admin_id'];
  $adminname= $data['admin_name'];
  $adminpass=$data['admin_password'];
  $adminemail=$data['admin_email'];
 }
 ?> 
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>admin registraion</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h3><u>Admin Registration</u></h3>
<table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
        <input name="txt_id" type="hidden" value="<?php echo $adminid ?>" />
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $adminname ?>" /></td>
 </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email"  value="<?php
   echo $adminemail ?> "/></td>
    </tr>
    <tr>
      <td>password</td>
      <td><label for="txt_pass"></label>
      <input type="password" name="txt_pass" id="txt_pass" value="<?php echo $adminpass ?>" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <br />
  <br />
  <table width="364" border="1">
    <tr>
    <td width="=80">slno</td>
      <td width="81">Name</td>
      <td width="47">Email</td>
      <td width="46">password</td>
      <td width="162">action</td>
    </tr>
    <?php
 $p=0;
  $selQry="select*from tbl_admin";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
    $p++;  
    ?>
    <tr>
      <td><?php echo $p ?></td>
      <td><?php echo $data['admin_name']?></td>
      <td><?php echo $data['admin_email']?></td>
      <td><?php echo $data['admin_password']?></td>
      <td><a href="Adminregistration.php?Did=<?php echo $data['admin_id']?>">delete</a>
      <a href="Adminregistration.php?ed=<?php echo $data['admin_id']?>">edit</a></td>
    </tr>
    <?php
  }
  ?>
  </table>
</form>
</body>
</html>