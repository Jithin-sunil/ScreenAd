<?php
include("../Assets/Connection/Connection.php");
   
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="378" border="1">
    <tr>
      <tr>
      <td width="72">SINO</td>
      <td width="95">Name</td>
      <td width="86">Email</td>
      <td width="86">Contact</td>
      <td width="86">Address</td>
      <td width="86">Photo</td>
      <td width="86">Proof</td>
    </tr>
    <?php
    $i = 0;
    $selQry = "select * from tbl_adprovider";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) 
	{
        $i++;
?>
    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo htmlspecialchars($data['adprovider_name']); ?></td>
    <td><?php echo htmlspecialchars($data['adprovider_email']); ?></td>
    <td><?php echo htmlspecialchars($data['adprovider_contact']); ?></td>
    <td><?php echo htmlspecialchars($data['adprovider_address']); ?></td>
    
    <td>
        <img src="../Assets/Files/User/Photo/<?php echo htmlspecialchars($data['adprovider_photo']);         ?>" width="50" height="50" />
    </td>
    
    <td>
        <a href="../Assets/Files/User/Proof/<?php echo htmlspecialchars($data['adprovider_proof']); ?>" download>Download</a>

        
      </td>

</tr>

<?php
    }
?>

  </table>
</form>
</body>
</html>