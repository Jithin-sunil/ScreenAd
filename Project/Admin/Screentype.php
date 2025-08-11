<?php
include("../Assets/Connection/Connection.php");
$stname="";
$stid="";
if(isset($_POST['btn_submit']))
{
	$screentype=$_POST['txt_screentype'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
	$insQry="insert into tbl_screentype(screentype_name)values('".$screentype."')";
	if($Con->query($insQry))
	{
	?>
      <script>
	alert("inserted");
	window.location="Screentype.php";
	</script>
    <?php
	}
	}
	else
	{
		$UpQry="update tbl_screentype set screentype_name='".$screentype."' where screentype_id='".$did."'";
		if($Con->query($UpQry))
	{
    ?>
    <script>
	alert("Updated");
	window.location="Screentype.php";
	</script>
    <?php
	}
	}
}
if(isset($_GET["Did"]))
{
		$DelQry="delete from tbl_screentype where screentype_id='".$_GET['Did']."'";
		if($Con->query($DelQry))
		{
	?>
	<script>
	alert("Deleted");
	window.location="Screentype.php";
	</script>
     <?php
    }
}


if(isset($_GET['Eid']))
{
	$selQry= "select * from tbl_screentype where screentype_id='".$_GET['Eid']."'";
	$row=$Con->query($selQry);
	$editdata=$row->fetch_assoc();
	$stname=$editdata['screentype_name'];
	$stid=$editdata['screentype_id'];
}
	
	
	?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="Screentype.php">
  <table width="200" border="1">
    <tr>
      <td>Screentype</td>
      <td>
      <input type="text" name="txt_screentype" id="txt_screentype" value="<?php echo htmlspecialchars($stname); ?>" />
      <input type="hidden" name="txt_id" id="txt_id" value="<?php echo htmlspecialchars($stid); ?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        </div>
      </td>
    </tr>
  </table>
  <p>&nbsp;</p>
    <table width="275" border="1">
    <tr>
      <td width="72">SINO</td>
      <td width="95">Screentype</td>
      <td width="86">Action</td>
    </tr>
    <?php
	     $i=0;
	     $selQry="select * from tbl_screentype";
	     $row=$Con->query($selQry);
	     while($data=$row->fetch_assoc())
	     {
		 $i++;
    ?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo htmlspecialchars($data['screentype_name']); ?></td>
      
    <td>
      <a href="Screentype.php?Did=<?php echo $data['screentype_id']?>">
	  Delete
      </a>
      
      <a href="Screentype.php?Eid=<?php echo $data['screentype_id']?>">
	  Edit
      </a>
      
    </td>
    </tr>
    <?php
	}
	?>
  </table>

  <p>&nbsp;</p>
</form>
</body>
</html>