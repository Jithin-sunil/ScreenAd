<?php
include("../Assets/Connection/Connection.php");
session_start();
$ads_id = "";
$ads_title = "";
$ads_description = "";
$ads_file = "";
$ads_price = "";

if (isset($_POST['btn_submit'])) {
    $ads_id = $_POST['txt_id'];
    $ads_title = $_POST['txt_title'];
    $ads_description = $_POST['txt_description'];
    $ads_price = $_POST['txt_price'];

    $ads_file_new = "";
    if (isset($_FILES['file_file']['name']) && $_FILES['file_file']['name'] != "") {
        $ads_file_new = $_FILES['file_file']['name'];
        move_uploaded_file($_FILES['file_file']['tmp_name'], "../Assets/Files/" . $ads_file_new);
    }

    if ($ads_id == "") {
        $insQry = "INSERT INTO tbl_ad(ads_title, ads_description, ads_file, ads_price,adprovider_id) 
                   VALUES('" . $ads_title . "','" . $ads_description . "','" . $ads_file_new . "','" . $ads_price . "','".$_SESSION['adpid']."')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Inserted");
                window.location = "Ad.php";
            </script>
            <?php
        }
    } else {
        $UpQry = "UPDATE tbl_ad SET 
                  ads_title='" . $ads_title . "', 
                  ads_description='" . $ads_description . "', 
                  ads_price='" . $ads_price . "'";
        if ($ads_file_new != "") {
            $UpQry .= ", ads_file='" . $ads_file_new . "'";
        }
        $UpQry .= " WHERE ads_id='" . $ads_id . "'";
        if ($Con->query($UpQry)) {
            ?>
            <script>
                alert("Updated");
                window.location = "Ad.php";
            </script>
            <?php
        }
    }
}

if (isset($_GET["Did"])) {
    $DelQry = "DELETE FROM tbl_ad WHERE ads_id='" . $_GET['Did'] . "'";
    if ($Con->query($DelQry)) {
        ?>
        <script>
            alert("Deleted");
            window.location = "Ad.php";
        </script>
        <?php
    }
}

if (isset($_GET['Eid'])) {
    $selQry = "SELECT * FROM tbl_ad WHERE ads_id='" . $_GET['Eid'] . "'";
    $row = $Con->query($selQry);
    $editdata = $row->fetch_assoc();
    $ads_title = $editdata['ads_title'];
    $ads_id = $editdata['ads_id'];
    $ads_description = $editdata['ads_description'];
    $ads_file = $editdata['ads_file'];
    $ads_price = $editdata['ads_price'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Ads Management</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
<input type="hidden" name="txt_id" value="<?php echo $ads_id; ?>" />
  <table width="231" border="1">
    <tr>
      <td width="105">Title</td>
      <td width="110"><input type="text" name="txt_title" id="txt_title" value="<?php echo $ads_title; ?>" /></td>
    </tr>
    <tr>
      <td>Description</td>
      <td>
          <textarea name="txt_description" id="txt_description"><?php echo $ads_description; ?></textarea></td>
    </tr>
    <tr>
      <td>File</td>
      <td><input type="file" name="file_file" id="file_file" /></td>
    </tr>
    <tr>
      <td>Price</td>
      <td><input type="text" name="txt_price" id="txt_price" value="<?php echo $ads_price; ?>" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="309" border="1">
    <tr>
      <td width="39">SNO</td>
      <td width="38">Title</td>
      <td width="93">Description</td>
      <td width="36">File</td>
      <td width="21">Price</td>
      <td width="42">Action</td>
    </tr>
     <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_ad WHERE adprovider_id='" . $_SESSION['adpid'] . "'";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
     ?>
     <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['ads_title']; ?></td>
        <td><?php echo $data['ads_description']; ?></td>
        <td><img src="../Assets/Files/<?php echo $data['ads_file']; ?>" width="50" height="50" alt="Ad Image"></td>
        <td><?php echo $data['ads_price']; ?></td>
        <td>
           <a href="Ad.php?Did=<?php echo $data['ads_id']?>">Delete</a> |
           <a href="Ad.php?Eid=<?php echo $data['ads_id']?>">Edit</a> |
           <a href="Viewdisplay.php?aid=<?php echo $data['ads_id']?>">Select Display</a>
        </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
