<?php
session_start();
require __DIR__ . '/logcheck.php';
header('Location: myenrollment.php', true, 303);
exit;
