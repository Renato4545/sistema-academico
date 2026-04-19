//session_start();
//session_destroy();
//header("Location: login.php");

<?php
include "config.php";

session_destroy();

header("Location: /sistema_academico/login.php");
exit;
?>