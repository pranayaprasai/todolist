<?php
$hostname = "localhost:3307";
$user = "root";
$pass = "";
$DB = "todo";
$conn = mysqli_connect($hostname, $user, $pass, $DB);
if (!$conn) {
    die("something went wrong");
}
