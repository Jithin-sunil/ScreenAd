<?php
include("../Assets/Connection/Connection.php");
session_start();

$adprovider_id = $_SESSION['adpid'];

$selQry = "SELECT * FROM tbl_requestdisplay r
    INNER JOIN tbl_ad a ON r.ad_id = a.ads_id
    INNER JOIN tbl_displayscreen ds ON r.displayscreen_id = ds.displayscreen_id
    INNER JOIN tbl_addisplayers d ON ds.addisplayers_id = d.addisplayers_id
    WHERE a.adprovider_id = '" . $adprovider_id . "'";
$result = $Con->query($selQry);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>My Requests</title>
</head>
<body>

<h2>My Requests</h2>
<table border="1" cellpadding="5">
<tr>
    <th>S.No</th>
    <th>Ad Details</th>
    <th>Ad File</th>
    <th>Request Time</th>
    <th>Request Details</th>
    <th>Displayer Details</th>
    <th>Status</th>
</tr>
<?php
if ($result->num_rows > 0) {
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
                <?php echo $data['ads_title']; ?><br>
                <?php echo $data['ads_description']; ?><br>
                <?php echo $data['ads_price']; ?>
            </td>
            <td>
                <img src="../Assets/Files/<?php echo $data['ads_file']; ?>" width="80" height="80" alt="Ad Image" />
            </td>
            <td><?php echo $data['requestdisplay_time']; ?></td>
            <td><?php echo $data['requestdisplay_details']; ?></td>
            <td>
                <?php echo $data['addisplayers_name']; ?><br>
                <?php echo $data['addisplayers_email']; ?><br>
                <?php echo $data['addisplayers_contact']; ?><br>
                <?php echo $data['addisplayers_address']; ?>
            </td>
            <td>
                <?php
                if ($data['requestdisplay_status'] == 0) {
                    echo "<span style='color:orange;'>Pending Admin Approval</span>";
                } else if ($data['requestdisplay_status'] == 1) {
                    echo "<span style='color:blue;'>Approved by Admin, Awaiting Displayer Approval</span>";
                } else if ($data['requestdisplay_status'] == 2) {
                    echo "<span style='color:red;'>Rejected by Admin</span>";
                } else if ($data['requestdisplay_status'] == 3) {
                    echo "<span style='color:green;'>Accepted by Displayer</span>";
                } else if ($data['requestdisplay_status'] == 4) {
                    echo "<span style='color:red;'>Rejected by Displayer</span>";
                } else {
                    echo "Unknown Status";
                }
                ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='7'>No Requests Found</td></tr>";
}
?>
</table>

</body>
</html>