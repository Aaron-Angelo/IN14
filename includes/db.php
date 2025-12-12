<?php
$mysqli = new mysqli('localhost','root','','in14');
if ($mysqli->connect_error) die('DB connection failed: '.$mysqli->connect_error);
$mysqli->set_charset('utf8mb4');
