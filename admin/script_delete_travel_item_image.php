<?php
require("admin_auth.php");

$travelItemId = $_POST["travel_item_id"];
$photoUrl = $_POST["photo_url"];

if(unlink("../uploads/images/".$photoUrl)){

	$sql = "DELETE FROM travel_item_photo WHERE travel_item_id='$travelItemId' AND photo='$photoUrl'";
	$result = $conn->query($sql);

	if($result){
		echo "success";
	}

}


?>