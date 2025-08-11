<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
   $old= $_POST['txt_password'];
     $new= $_POST['txt_newpassword'];
   $repass= $_POST['txt_repassword'];
   
   $selQry = "select addisplayers_password from tbl_addisplayers where addisplayers_id='".$_SESSION['adpid']."'";
   $row=$Con->query($selQry);
   $data=$row->fetch_assoc();
    if ($data['addisplayers_password'] == $old)
    {
     if($new == $repass)
       {
          $addisplayersid = $_SESSION['adpid'];
          $upQry="update tbl_addisplayers set addisplayers_password='".$new."'where addisplayers_id='".$addisplayersid."'";
          if($Con->query($upQry))
         {
          ?>
           <script>
           alert("password change sucessfully");
          window.location="Myprofile.php";
          </script>
            <?php
          }
      }
      else
      {
      echo"new password do not match";  
      }
    }
    else
    {
      echo"enter wrong password";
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
<form id="form1" name="form1" method="post" action="">
  <table width="285" border="1">
    <tr>
      <td width="150">Old Password</td>
      <td width="119"><label for="txt_old"></label>
      <input type="text" name="txt_old" id="txt_old" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_new"></label>
      <input type="text" name="txt_new" id="txt_new" /></td>
    </tr>
    <tr>
      <td>Re-type Password</td>
      <td><label for="txt_retype"></label>
      <input type="text" name="txt_retype" id="txt_retype" /></td>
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