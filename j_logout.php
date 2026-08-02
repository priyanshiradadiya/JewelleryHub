<?php
session_start();
unset($_SESSION['jid'], $_SESSION['jname']);
header("Location: j_login.php");
exit;
