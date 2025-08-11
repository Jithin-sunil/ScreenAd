<?php
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Display Screens</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="600" border="1">
    <tr>
      <th>SNO</th>
      <th>Ratio</th>
      <th>Screen Type</th>
      <th>Price</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_displayscreen ds 
               INNER JOIN tbl_screentype st ON ds.screentype_id = st.screentype_id";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['ratio']); ?></td>
          <td><?php echo htmlspecialchars($data['screentype_name']); ?></td>
          <td><?php echo htmlspecialchars($data['price']); ?></td>
          <td>
            <a href="Request.php?disId=<?php echo $data['displayscreen_id']?>&aid=<?php echo $_GET['aid']?>">Request</a> | 
            <a href="ViewDisplayerDetails.php?disId=<?php echo $data['displayscreen_id']?>">View More</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
