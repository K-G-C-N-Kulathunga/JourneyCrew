<?php

$conn = new mysqli("localhost","root","","journeycrew");

if($conn->connect_error){
	die("Db connection failed - ".$conn->connect_error);
}

?>