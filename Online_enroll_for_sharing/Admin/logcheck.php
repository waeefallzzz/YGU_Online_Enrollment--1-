<?php
/* Only a logged-in administrator may open pages in /Admin. */
if (!isset($_SESSION['logcheck'])) {
    header('Location: ../login.php');
    exit;
}
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header('Location: ../student/studentindex.php');
    exit;
}
