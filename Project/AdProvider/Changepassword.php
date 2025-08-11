<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
   $old= $_POST['txt_password'];
     $new= $_POST['txt_newpassword'];
   $repass= $_POST['txt_repassword'];
   
   $selQry = "select adprovider_password from tbl_adprovider where adprovider_id='".$_SESSION['adpid']."'";
   $row=$Con->query($selQry);
   $data=$row->fetch_assoc();
    if ($data['adprovider_password'] == $old)
    {
     if($new == $repass)
       {
          $adproviderid = $_SESSION['adpid'];
          $upQry="update tbl_adprovider set adprovider_password='".$new."'where adprovider_id='".$adproviderid."'";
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
<title>Change password</title>
</head>

<body>
<h2> Change password</h2>
<form id="form1" name="form1" method="post" action="">
  <table width="429" border="1">
    <tr>
      <td width="249">old password</td>
      <td width="168"><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td>New password</td>
      <td><label for="txt_newpassword"></label>
      <input type="text" name="txt_newpassword" id="txt_newpassword" /></td>
    </tr>
    <tr>
      <td>Re_type password</td>
      <td><label for="txt_repassword"></label>
      <input type="text" name="txt_repassword" id="txt_repassword" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"> <input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>