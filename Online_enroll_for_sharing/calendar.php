<?php
session_start();
require_once __DIR__ . '/includes/lib.php';
$role = 'public';
$pageTitle = 'Academic Calendar';
$wide = true;
$studentCalendar = false;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/calendar-view.php';
include __DIR__ . '/includes/footer.php';
