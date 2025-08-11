<?php
include("../Assets/Connection/Connection.php");
session_start(); 

$dsname = "";
$dsid = "";
$dsratio = "";
$dsprice = "";
$dsscreentype = "";

if (isset($_POST['btn_submit'])) {
    $displayscreen = $_POST['txt_displayscreen'] ?? "";
    $ratio = $_POST['txt_ratio'];
    $screentype = $_POST['sel_screentype'];
    $price = $_POST['txt_price'];
    $did = $_POST['txt_id'];

    $addisplayer_id = $_SESSION['addid']; 

    if ($did == "") {
        $insQry = "INSERT INTO tbl_displayscreen(displayscreen_name, ratio, screentype_id, price, addisplayers_id) 
                   VALUES('" . $displayscreen . "', '" . $ratio . "', '" . $screentype . "', '" . $price . "', '" . $addisplayer_id . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Inserted");
                window.location = "Displayscreen.php";
            </script>
            <?php
        }
    } else {
        $UpQry = "UPDATE tbl_displayscreen 
                  SET ratio='" . $ratio . "', screentype_id='" . $screentype . "', price='" . $price . "' 
                  WHERE displayscreen_id='" . $did . "' AND addisplayers_id='" . $addisplayer_id . "'";
        if ($Con->query($UpQry)) {
            ?>
            <script>
                alert("Updated");
                window.location = "Displayscreen.php";
            </script>
            <?php
        }
    }
}

if (isset($_GET["Did"])) {
    $DelQry = "DELETE FROM tbl_displayscreen 
               WHERE displayscreen_id='" . $_GET['Did'] . "' 
               AND addisplayers_id='" . $_SESSION['addid'] . "'";
    if ($Con->query($DelQry)) {
        ?>
        <script>
            alert("Deleted");
            window.location = "Displayscreen.php";
        </script>
        <?php
    }
}

if (isset($_GET['Eid'])) {
    $selQry = "SELECT * FROM tbl_displayscreen 
               WHERE displayscreen_id='" . $_GET['Eid'] . "' 
               AND addisplayers_id='" . $_SESSION['addid'] . "'";
    $row = $Con->query($selQry);
    if ($editdata = $row->fetch_assoc()) {
        $dsname = $editdata['displayscreen_name'];
        $dsid = $editdata['displayscreen_id'];
        $dsratio = $editdata['ratio'];
        $dsprice = $editdata['price'];
        $dsscreentype = $editdata['screentype_id'];
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Display Screen</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="232" border="1">
    <tr>
      <td>Ratio</td>
      <td>
        <input type="text" name="txt_ratio" id="txt_ratio" value="<?php echo $dsratio; ?>" />
        <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $dsid; ?>" />
      </td>
    </tr>
    <tr>
      <td>Screentype</td>
      <td>
        <select name="sel_screentype" id="sel_screentype">
          <option value="">---select---</option>
          <?php
          $selQry = "SELECT * FROM tbl_screentype";
          $row = $Con->query($selQry);
          while ($data = $row->fetch_assoc()) {
              ?>
              <option value="<?php echo $data['screentype_id']; ?>" <?php if ($dsscreentype == $data['screentype_id']) echo "selected"; ?>>
                <?php echo $data['screentype_name']; ?>
              </option>
              <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Price</td>
      <td>
        <input type="text" name="txt_price" id="txt_price" value="<?php echo $dsprice; ?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2">
        <div align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        </div>
      </td>
    </tr>
  </table>

  <p>&nbsp;</p>
  <table width="350" border="1">
    <tr>
      <th>SNO</th>
      <th>Ratio</th>
      <th>Screentype</th>
      <th>Price</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_displayscreen ds 
               INNER JOIN tbl_screentype st ON ds.screentype_id = st.screentype_id
               WHERE ds.addisplayers_id = '" . $_SESSION['addid'] . "'";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data['ratio']; ?></td>
          <td><?php echo $data['screentype_name']; ?></td>
          <td><?php echo $data['price']; ?></td>
          <td>
            <a href="Displayscreen.php?Did=<?php echo $data['displayscreen_id']; ?>">Delete</a> | 
            <a href="Displayscreen.php?Eid=<?php echo $data['displayscreen_id']; ?>">Edit</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
