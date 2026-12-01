<?php
session_start();
include('logcheck.php');
include('includes/conn.php');
require_once __DIR__ . '/../includes/lib.php';

$role = 'student';
$pageTitle = 'Home';
$wide = true;
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/includes/home.php';
include __DIR__ . '/../includes/footer.php';
