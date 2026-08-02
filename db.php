<?php
$conn = mysqli_connect("localhost", "root", "", "jewelleryhub_db");

if(!$conn){
    die("DB connection failed: ".mysqli_connect_error());
}
?>
