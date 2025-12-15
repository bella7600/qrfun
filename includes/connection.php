<?php
$server_name = "localhost";
$username = "bella";
$password = "910706";
$dbname = "qrfun";
$db_port = "3306";
$link = mysqli_connect($server_name, $username, $password, $dbname, $db_port);
if (!@mysqli_connect($server_name, $username, $password, $dbname, $db_port)) {
    die("無法連線至資料庫");
}
mysqli_query($link, "SET NAMES UTF8");
