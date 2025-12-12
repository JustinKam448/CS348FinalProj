<?php
$serverName = "localhost";
$port = 8889;
$db = "Comp_Sci_IA_Project";
$username = "root";
$password = "root";

$mysqli = new mysqli($serverName, $username, $password, $db, $port);

if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>