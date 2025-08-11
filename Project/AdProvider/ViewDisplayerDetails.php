<?php
include("../Assets/Connection/Connection.php");


$disId = $_GET['disId'];

$selQry = "SELECT * FROM tbl_displayscreen ds
           INNER JOIN tbl_screentype st ON ds.screentype_id = st.screentype_id
           INNER JOIN tbl_addisplayers adp ON ds.addisplayers_id = adp.addisplayers_id
           WHERE ds.displayscreen_id = '$disId'";

$res = $Con->query($selQry);
if ($res->num_rows > 0) {
   

$data = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Displayer Details</title>
</head>
<body>
<h2>Display Screen Details</h2>
<p><strong>Screen Type:</strong> <?php echo $data['screentype_name'] ?></p>
<p><strong>Ratio:</strong> <?php echo $data['ratio'] ?></p>
<p><strong>Price:</strong> <?php echo $data['price'] ?></p>

<h2>Displayer Details</h2>
<p><strong>Name:</strong> <?php echo $data['addisplayers_name'] ?></p>
<p><strong>Email:</strong> <?php echo $data['addisplayers_email'] ?></p>
<p><strong>Contact:</strong> <?php echo $data['addisplayers_contact'] ?></p>
<p><strong>Address:</strong> <?php echo $data['addisplayers_address'] ?></p>
<p><img src="../Assets/Files/User/Photo/<?php echo $data['addisplayers_photo']; ?>" width="100" height="100"></p>
<?php
} else {
    echo "<p>No details found for this display screen.</p>";
}
?>

</body>
</html>
