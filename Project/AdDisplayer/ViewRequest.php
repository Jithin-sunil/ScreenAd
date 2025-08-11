<?php
include("../Assets/Connection/Connection.php");
session_start();

// Handle Accept action
if (isset($_GET['aid'])) {
    $updateQry = "UPDATE tbl_requestdisplay SET requestdisplay_status = 3 WHERE requestdisplay_id = '" . $_GET['aid'] . "'";
    if ($Con->query($updateQry)) {
        ?>
        <script>
            alert('Request Accepted by Displayer');
            window.location = 'ViewRequest.php';
        </script>
        <?php
    }
}

// Handle Reject action
if (isset($_GET['rid'])) {
    $updateQry = "UPDATE tbl_requestdisplay SET requestdisplay_status = 4 WHERE requestdisplay_id = '" . $_GET['rid'] . "'";
    if ($Con->query($updateQry)) {
        ?>
        <script>
            alert('Request Rejected by Displayer');
            window.location = 'ViewRequest.php';
        </script>
        <?php
    }
}

$selQry = "SELECT * FROM tbl_requestdisplay r
    INNER JOIN tbl_ad a ON r.ad_id = a.ads_id
    INNER JOIN tbl_adprovider ap ON a.adprovider_id = ap.adprovider_id
    INNER JOIN tbl_displayscreen ds ON r.displayscreen_id = ds.displayscreen_id
    INNER JOIN tbl_addisplayers d ON ds.addisplayers_id = d.addisplayers_id
    WHERE ds.addisplayers_id = '" . $_SESSION['addid'] . "' 
    ORDER BY r.requestdisplay_id DESC";
$result = $Con->query($selQry);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Ad Displayer - View Requests</title>
</head>
<body>

<h2>All Requests</h2>
<table border="1" cellpadding="5">
<tr>
    <th>Sl No.</th>
    <th>Provider Details</th>
    <th>Ad Details</th>
    <th>Ad File</th>
    <th>Request Time</th>
    <th>Request Details</th>
    <th>Status</th>
    <th>Action</th>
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
                <?php echo $data['adprovider_name']; ?><br>
                <?php echo $data['adprovider_email']; ?><br>
                <?php echo $data['adprovider_contact']; ?><br>
                <?php echo $data['adprovider_address']; ?>
            </td>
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
            <td>
                <?php
                if ($data['requestdisplay_status'] == 1) {
                    ?>
                    <a href="ViewRequest.php?aid=<?php echo $data['requestdisplay_id']; ?>" onclick="return confirm('Are you sure you want to accept this request?');">Accept</a> |
                    <a href="ViewRequest.php?rid=<?php echo $data['requestdisplay_id']; ?>" onclick="return confirm('Are you sure you want to reject this request?');">Reject</a>
                    <?php
                } else {
                    echo "No Action Available";
                }
                ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='8'>No Requests Found</td></tr>";
}
?>
</table>

</body>
</html>