<?php
session_start();
include('logcheck.php');
require('includes/conn.php');

if (isset($_GET['accid'])) {
    $num = (int)$_GET['accid'];
    $getval = mysqli_query($conn, "SELECT * FROM studenttbl WHERE ID = $num");
    $rowval = mysqli_fetch_array($getval);
    if ($rowval) {
        $accountID = (int)$rowval['accountID'];
        mysqli_query($conn, "DELETE FROM usertbl WHERE ID = $accountID");
        mysqli_query($conn, "DELETE FROM studenttbl WHERE ID = $num");
        echo "<script>window.alert('Successfully Removed the selected account')</script>";
    }
}
echo "<script>window.location='userreg.php'</script>";
