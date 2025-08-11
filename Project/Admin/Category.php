<?php
include("../Assets/Connection/Connection.php");
$cname="";
$cid="";
if(isset($_POST['btn_submit']))
{
	$category=$_POST['txt_category'];
	$cid=$_POST['txt_id'];
	if($cid == "")
	{
	$insQry="insert into tbl_category(category_name)values('".$category."')";
	if($Con->query($insQry))
	{
		?>
		<script>
		alert("inserted");
		window.location="Category.php";
		</script>
		<?php
	}
    }
  else
	{
		$UpQry="update tbl_category set category_name='".$category."' where category_id='".$cid."'";
		if($Con->query($UpQry))
	{
	?>
    <script>
	alert("Updated");
	window.location="Category.php";
	</script>
    <?php
	}
	}
}
if(isset($_GET["Did"]))
{
		$DelQry="delete from tbl_category where category_id='".$_GET['Did']."'";
		if($Con->query($DelQry))
		{
	?>
	<script>
	alert("delection");
	window.location="Category.php";
	</script>
    <?php
    }
}
if(isset($_GET['Eid']))
{
	$selQry="select * from tbl_category where category_id='".$_GET['Eid']."'";
	$row=$Con->query($selQry);
	$editdata=$row->fetch_assoc();
	$cname=$editdata['category_name'];
	$cid=$editdata['category_id'];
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
<h3><u>Category</u></h3>
<table width="" border="1">
  <tr>
    <td width="175" height="52">Category Name</td>
    <td width="147">
      <label for="txt_category"></label>
      <input type="text" name="txt_category" id="txt_category" value="<?php echo $cname?>" />
       <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $cid?>"/>
   </td>
  </tr>
  <tr>
    <td height="47" colspan="2">
      <div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div>
   </td>
  </tr>
</table>
<p>&nbsp;</p>
<table width="259" border="1">
  <tr>
    <td width="71">SINO</td>
    <td width="97">Category</td>
    <td width="69">Action</td>
  </tr>
  <?php
	$i=0;
	$selQry="select*from tbl_category";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
  <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data['category_name']?></td>
    <td><a href="Category.php?Did=<?php echo $data['category_id']?>"> Delete</a> <a href="Category.php?Eid=<?php echo $data['category_id']?>"> Edit</a></td>
  </tr>
  <?php
  }
  ?>
</table>
<p>&nbsp;</p>
 </form>
<p>&nbsp;</p>
</body>
</html>