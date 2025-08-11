<?php
$adproviderid="";
$adprovidername="";
$adprovidercontact="";
$adprovideraddress="";
include("../Assets/Connection/Connection.php");
session_start();
$selQry = "select * from tbl_adprovider where adprovider_id='".$_SESSION['adpid']."'";
$row=$Con->query($selQry);
  $data=$row->fetch_assoc();
         $adproviderid= $data['adprovider_id'];
    $adprovidername= $data['adprovider_name'];
    $adprovideremail= $data['adprovider_email'];
    $adprovidercontact=$data['adprovider_contact'];
	$adprovideraddress=$data['adprovider_address'];
	
if(isset($_POST['btn_submit'])) {
      $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact= $_POST['txt_contact'];
	$address= $_POST['txt_address'];
     $upQry="update tbl_adprovider set  adprovider_name='".$name."',adprovider_email='".$email."',adprovider_contact='".$adprovidercontact."',adprovider_address='".$adprovideraddress."' where adprovider_id='".$adproviderid."'";
     if($Con->query($upQry))
    {
      ?>
      echo "<script>
       alert('Inserted');
      window.location='Myprofile.php';
      </script>";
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
<form name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="name.txt"></label>
        <input type="text" name="txt_name" id="txt_name" value="<?php echo $username ?>"/></td>
   </tr>
   <tr>
   <td>Email</td>
   <td><label for="txt_email"></label>
   <input type="text" name="txt_email" id="txt_email" value="<?php echo $useremail ?>" /></td>
   </tr>
    <tr>
   <td>Contact</td>
   <td><label for="txt_contact"></label>
   <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $usercontact ?>" /></td>
   </tr>
   <tr>
   <td>Address</td>
   <td><label for="txt_address"></label>
   <input type="text" name="txt_address" id="txt_address" value="<?php echo $useraddress ?>" /></td>
   </tr>
   <tr>
   <td colspan="2" align+"center"> <div align="center">
     <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
   </div></td>
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>