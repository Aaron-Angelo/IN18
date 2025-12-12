<?php
$mysqli = new mysqli('localhost','root','','in18_gs');
if ($mysqli->connect_error) { die('DB connection failed: '.$mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');
