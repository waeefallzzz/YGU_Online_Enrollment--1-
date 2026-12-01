<?php
session_start();
include('logcheck.php');
require('includes/conn.php');

if (isset($_GET['accid'])) {
    $num = (int)$_GET['accid'];
    mysqli_query($conn, "DELETE FROM subjecttbl WHERE ID = $num");
    echo "<script>window.alert('Course removed successfully')</script>";
}
echo "<script>window.location='subjectreg.php'</script>";
