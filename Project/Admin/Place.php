<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$place=$_POST['txt_placename'];
	$district=$_POST['sel_district'];
	$insQry="insert into tbl_place(district_id,place_name)values('".$district."','".$place."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("inserted")
		window.location="Place.php";
		</script>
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
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>District</td>
      <td><label for="txt_select"></label>
        <select name="sel_district" id="sel_district">
        <option value="">---select---</option>
		<?php
		$selQry="select * from tbl_district";
		$row=$Con->query($selQry);
		while($data=$row->fetch_assoc())
		{
			?>
            <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name'] ?></option>
            <?php
		}
		
		?>
       				
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="txt_placename"></label>							
      <input type="text" name="txt_placename" id="txt_placename" placeholder="enter the place"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="btn_submit2" id="btn_submit2" value="Clear" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>