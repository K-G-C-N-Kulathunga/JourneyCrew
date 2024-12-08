<?php
require("admin_auth.php");

$travelItemId = $_GET["id"];

$sql = "DELETE FROM travel_item_photo WHERE travel_item_id='$travelItemId'";
$result = $conn->query($sql);

$sql = "DELETE FROM travel_item_category WHERE travel_item_id='$travelItemId'";
$result = $conn->query($sql);

$sql = "DELETE FROM travel_item_itinerary WHERE travel_item_id='$travelItemId'";
$result = $conn->query($sql);


$sql = "DELETE FROM travel_item_package WHERE travel_item_id='$travelItemId'";
$result = $conn->query($sql);

$sql = "DELETE FROM travel_item WHERE travel_item_id='$travelItemId'";
$result = $conn->query($sql);

if($result){
	echo "<script>location.href = 'manage_travel_item.php';</script>";
}

?>