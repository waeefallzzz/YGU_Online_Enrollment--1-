<?php
error_reporting(E_ALL & ~E_DEPRECATED);

// Existing pages check mysqli return values for errors.
mysqli_report(MYSQLI_REPORT_OFF);

// XAMPP database connection.
$conn = mysqli_init();
mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 3);
mysqli_options($conn, MYSQLI_OPT_READ_TIMEOUT, 5);
$connected = @mysqli_real_connect($conn, "127.0.0.1", "root", "", "online_enroll", 3307);

if (!$connected) {
    error_log('YGU database connection failed: ' . mysqli_connect_error());
    $conn = null;
    if (!empty($allowDatabaseUnavailable)) {
        return;
    }
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit("The enrollment database is temporarily unavailable.\nIf you are running the site locally, start MySQL in the XAMPP Control Panel and reload this page.");
}

mysqli_set_charset($conn, "utf8");

// Some legacy forms submit an empty value for their auto-increment ID.
mysqli_query($conn, "SET SESSION sql_mode=''");
?>
