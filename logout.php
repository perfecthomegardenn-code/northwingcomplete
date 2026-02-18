<?php
session_start();

$_SESSION['isLogin'] == false;

unset($_SESSION['isLogin']);

session_destroy();


header("Location:login.php");
exit();
?>