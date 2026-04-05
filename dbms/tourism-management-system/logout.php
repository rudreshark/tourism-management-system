<?php
include 'session_init.php';
session_destroy();
header("Location: index.php");
exit();
?>
