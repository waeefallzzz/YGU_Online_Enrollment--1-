<?php
session_start();
require __DIR__ . '/logcheck.php';
header('Location: userreg.php#students', true, 303);
exit;
