<?php
session_start();
require __DIR__ . '/logcheck.php';
header('Location: studentprofile.php', true, 303);
exit;
