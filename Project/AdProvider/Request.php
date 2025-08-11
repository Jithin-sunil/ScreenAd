<?php
include("../Assets/Connection/Connection.php");

$requestdisplay_id = "";
$requestdisplay_time = "";

if (isset($_POST['btn_submit'])) {
    $requestdisplaytime = $_POST['txt_time'];
    $requestdetails = $_POST['txt_details'];

    $insQry = "INSERT INTO tbl_requestdisplay(requestdisplay_time, requestdisplay_details, ad_id, displayscreen_id) 
               VALUES('" . $requestdisplaytime . "', '" . $requestdetails . "', '" . $_GET['aid'] . "', '" . $_GET['disId'] . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Inserted");
            window.location = "MyRequest.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Request Display</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="300" border="1">
    <tr>
      <td width="74">Time</td>
      <td width="200">
        <input type="text" name="txt_time" id="txt_time" required />
      </td>
    </tr>
    <tr>
      <td>Details</td>
      <td>
        <textarea name="txt_details" id="txt_details" rows="4" cols="25" required></textarea>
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
</form>
</body>
</html>
