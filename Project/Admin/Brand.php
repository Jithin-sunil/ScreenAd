<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_Submit'])) {
    // Escape user input to prevent SQL injection
    $brand = $Con->real_escape_string($_POST['txt_brand']);
    $insQry = "INSERT INTO tbl_brand(brand_name) VALUES ('$brand')";
    if ($Con->query($insQry)) {
        echo "<script>
                alert('Inserted');
                window.location = 'Brand.php';
              </script>";
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Add Brand</title>
</head>

<body>
    <form id="form1" name="form1" method="post" action="">
        <h3><u>Brand</u></h3>

        <table width="300" border="1">
            <tr>
                <td>Brand Name</td>
                <td><input type="text" name="txt_brand" id="txt_brand" required /></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" />
                </td>
            </tr>
        </table>
    </form>
</body>
</html>