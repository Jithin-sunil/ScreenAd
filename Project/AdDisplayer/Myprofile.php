<?php
include("../Assets/Connection/Connection.php");
session_start();
  $selQry="select * from tbl_addisplayers where addisplayers_id ='".$_SESSION['addid']."'";
  $row=$Con->query($selQry);
  $data=$row->fetch_assoc();
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
<table width="416" border="1">
  <tr>
    <td colspan="2"> <img src="../Assets/Files/User/Photo/<?php echo $data['addisplayers_photo']; ?>" width="150" height="150"/></td>
  </tr>
  <tr>
    <td>Name</td>
    <td><?php echo $data['addisplayers_name']?></td>
    </tr>
     <tr>
    <td>Email</td>
    <td><?php echo $data['addisplayers_email']?></td>
    </tr>
     <tr>
    <td>Contacts</td>
    <td><?php echo $data['addisplayers_contact']?></td>
    </tr>
     <tr>
    <td>Address</td>
    <td><?php echo $data['addisplayers_address']?></td>
    </tr>
    <tr>
     <td colspan="2"><div align="center"><a href="Editprofile.php">EditProfile  </a><a href="Changepassword.php">Changepassword</a></div></td>
  </tr>
</table>
</form>
</body>
</html>