<?php
include("../Assets/Connection/Connection.php");
$cat="";
$subcategory="";
$categoryid="";
$cid="";
$subid="";
$cname="";
if(isset($_POST["btn_submit"]))
{
 $cat=$_POST["sel_category"];
 $subcategory=$_POST["txt_sub"];
 $id=$_POST['txt_id'];
 if($id=="")
 {
 $insQry = "insert into tbl_subcat(category_id,subcategory_name) values('".$cat."','".$subcategory."')";
    if($Con->query($insQry))
  {
   ?>
     <script>
    alert("inserted");
    
   window.location="subcategory.php";
   </script>
     <?php
    }
  }      
 else
  {
 $upQry="update tbl_subcat set category_id='".$cat."',subcategory_name='".$subcategory."' where subcategory_id='".$id."'";
 if($Con->query($upQry))
  {
   ?>
   <script>
   alert("updated")
   window.location="subcategory.php";
   </script>
   <?php
    }
 }
  
}    
 if(isset($_GET["Did"]))
 {
  $delQry="delete from tbl_subcat where subcategory_id='".$_GET["Did"]."'";
  if($Con->query($delQry))
  {
  ?>
   <script>
   alert("deleted")
   window.location="subcategory.php";
   </script>
   <?php
  }
 }
 
 if(isset($_GET["ed"]))
 {
  $selQry="select * from tbl_subcat where  subcategory_id='".$_GET["ed"]."'";
  $row=$Con->query($selQry);
  $data=$row->fetch_assoc();
  $cid= $data['category_id'];
  $subid= $data['subcategory_id'];
  $cname=$data['subcategory_name'];
  
 }
 ?>    
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>SUB CATEGORY</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>category</td>
          <td><select name="sel_category">
           <option>--select--</option>
           <?php
           $selQry="select *from tbl_category";
           $row=$Con->query($selQry);
           while($data=$row->fetch_assoc())
           {
               ?>
               <option <?php if($cid==$data['category_id'])
      {
       echo "selected";
      }
      ?>
                value="<?php echo $data['category_id']?>"><?php echo $data['category_name']?></option>
               <?php
           }
           ?>
          </select>   
      </td>
    </tr>
    <tr>
      <td>subcategory</td>
      <td><label for="txt_sub"></label>
      <input name="txt_id" type="hidden" value="<?php echo$subid ?>" />
      <input type="text" name="txt_sub" id="txt_sub" value="<?php echo $cname ?>"/></td>
     
    </tr>
    <tr>
    <td colspan="2">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  
  <p>&nbsp;</p>
  <table width="200" border="1">
  <tr>
    <td>Sl no</td>
    <td>category</td>
    <td>subcategory</td>
    <td>action</td>
  </tr>
  <tr>
   <?php
  $t=0;
  $selQry="select * from tbl_subcat p inner join tbl_category d on p.category_id=d.category_id";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
   $t++;
   ?>
    <td><?php echo $t ?></td>
    <td><?php echo $data['category_name']?></td>
    <td><?php echo $data['subcategory_name']?></td>
    <td><a href="subcategory.php?Did=<?php echo $data['subcategory_id']?>">delete</a>
         <a href="subcategory.php?ed=<?php echo $data['subcategory_id']?>">edit</a></td>
  </tr>
  <?php 
  }
  ?>
</table>
</form>
</body>
</html>