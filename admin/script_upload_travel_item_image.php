<?php
require("admin_auth.php");

$travelItemId = $_POST["travel_item_id"];

$name = $_FILES["image"]["name"];
$tempName = $_FILES["image"]["tmp_name"];
$fileType = $_FILES["image"]["type"];

if($fileType == "image/png" || $fileType == "image/jpg" || $fileType == "image/jpeg"){

	$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
	$randomChars = str_shuffle($chars);
	$imageId = substr($randomChars, 0,20);

	$fileExtension = pathinfo($name,PATHINFO_EXTENSION);
	$imageName = $travelItemId."_".$imageId.".".$fileExtension;

	if(move_uploaded_file($tempName,"../uploads/images/".$imageName)){

		$sql = "INSERT INTO travel_item_photo VALUES('$travelItemId','$imageName')";
		$result = $conn->query($sql);

		if($result){
			echo "success";
		}

	}


}

?>