<?php
session_start();
include("../Assets/Connection/Connection.php");
$feedbackcontent="";
$feedbackid="";

if(isset($_POST['btn_submit']))
{
	
	$feedbackcontent=$_POST['txt_content'];
	
	
	 $insQry="insert into tbl_feedback(feedback_content,adprovider_id)values('".$feedbackcontent."','".$_SESSION['adpid']."')";
	if($Con->query($insQry))
	{
		?>
		<script>
		alert("inserted");
		window.location="Feedback.php";
		</script>
		<?php
	}
    	
}
if(isset($_GET["Did"]))
{
		$DelQry="delete from tbl_feedback where feedback_id='".$_GET['Did']."'";
		if($Con->query($DelQry))
		{
	?>
    <script>
	alert("delection");
	window.location="Feedback.php";
	</script>
    <?php
    }
}
if(isset($_GET['Eid']))
{
	$selQry="select * from tbl_feedback where feedback_id='".$_GET['Eid']."'";
	$row=$Con->query($selQry);
	$editdata=$row->fetch_assoc();
	$feedbackcontent=$editdata['feedback_content'];
	$feedbackid=$editdata['feedback_id'];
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
      <td width="99">Content</td>
      <td width="85"><label for="txt_content"></label>
      <input type="text" name="txt_content" id="txt_content" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td width="48">SNO</td>
      <td width="72">Content</td>
      <td width="58">Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select*from tbl_feedback";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
  <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data['feedback_content']?></td>
    <td><a href="Feedback.php?Did=<?php echo $data['feedback_id']?>"> Delete</a> </td>
  </tr>
  <?php
  }
  ?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>