<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET['vid'])) {
    $upQry = "UPDATE tbl_addisplayers SET addisplayers_status = 1 WHERE addisplayers_id = '" . $_GET['vid'] . "'";
    if ($Con->query($upQry)) {
       ?><script>alert('Displayer Verified'); window.location='AdDisplayerlist.php';</script>
<?php
    }
}

if (isset($_GET['rid'])) {
    $upQry = "UPDATE tbl_addisplayers SET addisplayers_status = 2 WHERE addisplayers_id = '" . $_GET['rid'] . "'";
    
    if ($Con->query($upQry)) {
       ?><script>alert('Displayer Rejected'); window.location='AdDisplayerlist.php';</script>
<?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Verify Addisplayers</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="500" border="1">
    <tr>
      <td>SINO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Proof</td>
      <td> Action</td>
    </tr>
<?php
$i = 0;
$selQry = "SELECT * FROM tbl_addisplayers";
$row = $Con->query($selQry);
while ($data = $row->fetch_assoc()) {
    $i++;
?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo htmlspecialchars($data['addisplayers_name']); ?></td>
      <td><?php echo htmlspecialchars($data['addisplayers_email']); ?></td>
      <td><?php echo htmlspecialchars($data['addisplayers_contact']); ?></td>
      <td><?php echo htmlspecialchars($data['addisplayers_address']); ?></td>
      <td>
        <img src="../Assets/Files/User/Photo/<?php echo urlencode($data['addisplayers_photo']); ?>" width="50" height="50" />
      </td>
      <td>
        <a href="../Assets/Files/User/Proof/<?php echo urlencode($data['addisplayers_proof']); ?>" download>Download</a>
      </td>
      <td>
        <?php
        if ($data['addisplayers_status'] == 1) {
            echo " Verified";
        } elseif ($data['addisplayers_status'] == 2) {
            echo " Rejected";
        } else {
            ?><a href="AdDisplayerlist.php?vid=<?php echo $data['addisplayers_id']?>">Verify</a> | 
                  <a href="AdDisplayerlist.php?rid=<?php echo  $data['addisplayers_id'] ?>">Reject</a>
                  <?php
        }
        ?>
      </td>
    </tr>
<?php
}
?>
  </table>
</form>
</body>
</html>
