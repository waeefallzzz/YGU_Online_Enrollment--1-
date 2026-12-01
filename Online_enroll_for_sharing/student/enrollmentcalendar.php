<?php
session_start();
require __DIR__ . '/logcheck.php';
$studentCalendar = true;
$role = 'student';
$pageTitle = 'Enrollment Calendar';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/calendar-view.php';
include __DIR__ . '/../includes/footer.php';
