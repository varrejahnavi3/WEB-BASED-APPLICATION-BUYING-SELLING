<?php
session_start();

session_destroy();

echo "<script>window.open('http://localhost/studenthalver/index.php','_self')</script>";
?>
