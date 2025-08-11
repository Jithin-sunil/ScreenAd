<?php
include("../Assets/Connection/Connection.php");
$dname="";
$did="";
if(isset($_POST['btn_submit']))
{
	$district=$_POST['txt_district'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
	$insQry="insert into tbl_district(district_name)values('".$district."')";
	if($Con->query($insQry))
	{
	?>
    <script>
	alert("inserted");
	window.location="District.php";
	</script>
    <?php
	}
	}
	else
	{
		$UpQry="update tbl_district set district_name='".$district."' where district_id='".$did."'";
		if($Con->query($UpQry))
	{
	?>
    <script>
	alert("Updated");
	window.location="District.php";
	</script>
    <?php
	}
	}
}
if(isset($_GET["Did"]))
{
		$DelQry="delete from tbl_district where district_id='".$_GET['Did']."'";
		if($Con->query($DelQry))
		{
	?>
	<script>
	alert("delection");
	window.location="District.php";
	</script>
    <?php
    }
}


if(isset($_GET['Eid']))
{
	$selQry="select * from tbl_district where district_id='".$_GET['Eid']."'";
	$row=$Con->query($selQry);
	$editdata=$row->fetch_assoc();
	$dname=$editdata['district_name'];
	$did=$editdata['district_id'];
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
<h1>District</h1>
  <table width="319" border="1">
    <tr>
      <td width="115">District Name</td>
      <td width="188"><label for="txt_district"></label>
      <input type="text" name="txt_district" id="txt_district" value="<?php echo $dname?>" />
       <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>" />
      </td>
    </tr>
    <tr>
      <td height="38" colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="275" border="1">
    <tr>
      <td width="72">SINO</td>
      <td width="95">District</td>
      <td width="86">Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select*from tbl_district";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['district_name']?></td>
      <td>
      <a href="District.php?Did=<?php echo $data['district_id']?>">
	  Delete</a>
      
       <a href="District.php?Eid=<?php echo $data['district_id']?>">
	  Edit</a>
      
      </td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>