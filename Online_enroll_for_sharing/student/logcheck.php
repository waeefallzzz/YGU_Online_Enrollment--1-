<?php
/* Only a logged-in student may open pages in /student. */
if (!isset($_SESSION['logcheck'])) {
    header('Location: ../login.php');
    exit;
}
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'student') {
    header('Location: ../Admin/adminindex.php');
    exit;
}
