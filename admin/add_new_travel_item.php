<?php
require("admin_auth.php");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add new travel item</title>
</head>
<body>

	<style type="text/css">
		input, textarea{
			width: 500px;
		}

		input{
			height: 35px;
			outline: none;
		}
	</style>

	<center>
		
		<h2>Add new travel item</h2><br><br>

		<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">

			<input value="Test title" type="text" name="title" placeholder="Title" required><br><br>
			<textarea name="description" rows="10" placeholder="Description">Test desc</textarea><br><br>
			<input value="0-10" type="text" name="age-range" placeholder="Age range(Ex: 18-60)" required><br><br>
			<input value="3 days" type="text" name="duration" placeholder="Duration(Ex: 1 Day)" required><br><br>
			<input value="Sinhala/English" type="text" name="language" placeholder="Language(Ex: Sinhala)" required><br><br>
			<label>Start time: </label><br>
			<input value="10:30" type="time" name="start-time" required><br><br>
			<input value="15" type="number" name="max-per-group" placeholder="Max per group" required><br><br>
			<label>Thumbnail: </label><br>
			<input type="file" name="thumbnail" accept="image/*" required><br><br>
			
			<textarea name="what_is_include" rows="5" placeholder="What is include">Test include</textarea><br><br>
			<textarea name="what_is_not_include" rows="5" placeholder="What is not include">Test not include</textarea><br><br>
			<textarea name="what_to_expect" rows="5" placeholder="What to expect">Test expect</textarea><br><br>
			<textarea name="depature_details" rows="5" placeholder="Depature details">Test depature</textarea><br><br>
			<textarea name="return_details" rows="5" placeholder="Return details">Test return</textarea><br><br>
			<textarea name="accessibility" rows="5" placeholder="Accessibility">Test accessbility</textarea><br><br>
			<textarea name="additional_information" rows="5" placeholder="Additional information">Test aditional information</textarea><br><br>
			
			<input type="submit" name="submit" value="NEXT">

		</form>

	</center>

	<?php

	if(isset($_POST["submit"]) AND isset($_FILES["thumbnail"]) AND isset($_POST["title"]) AND isset($_POST["description"]) AND isset($_POST["age-range"]) AND isset($_POST["duration"]) AND isset($_POST["language"]) AND isset($_POST["start-time"]) AND isset($_POST["max-per-group"]) AND isset($_POST["what_is_include"]) AND isset($_POST["what_is_not_include"]) AND isset($_POST["what_to_expect"]) AND isset($_POST["depature_details"]) AND isset($_POST["return_details"]) AND isset($_POST["accessibility"]) AND isset($_POST["additional_information"])){

		$title = $_POST["title"];
		$description = $_POST["description"];
		$ageRange = $_POST["age-range"];
		$duration = $_POST["duration"];
		$language = $_POST["language"];
		$startTime = $_POST["start-time"];
		$maxPerGroup = $_POST["max-per-group"];
		$whatIsInclude = $_POST["what_is_include"];
		$whatIsNotInclude = $_POST["what_is_not_include"];
		$whatToExpect = $_POST["what_to_expect"];
		$depatureDetails = $_POST["depature_details"];
		$returnDetails = $_POST["return_details"];
		$accessibility = $_POST["accessibility"];
		$additionalInformation = $_POST["additional_information"];

		$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
		$randomChars = str_shuffle($chars);
		$travelItemId = substr($randomChars, 0,20);

		//Upload thumbnail
		$name = $_FILES["thumbnail"]["name"];
		$tempName = $_FILES["thumbnail"]["tmp_name"];
		$fileType = $_FILES["thumbnail"]["type"];

		if($fileType == "image/png" || $fileType == "image/jpg" || $fileType == "image/jpeg"){

			$fileExtension = pathinfo($name,PATHINFO_EXTENSION);
			$thumbnailName = $travelItemId.".".$fileExtension;

			if(move_uploaded_file($tempName,"../uploads/thumbnail/".$thumbnailName)){


				$sql = "INSERT INTO travel_item VALUES('$travelItemId','$title','$description','$ageRange','$duration','$language','$startTime','$maxPerGroup','$thumbnailName','$whatIsInclude','$whatIsNotInclude','$whatToExpect','$depatureDetails','$returnDetails','$accessibility','$additionalInformation','draft')";
				$result = $conn->query($sql);

				if($result){
					echo "<script>location.href = 'add_travel_guide_item_photos.php?id=".$travelItemId."';</script>";
				}else{
					echo "Added Failed";
				}

			}

		}else{
			echo "Invalide file type";
		}

	}

	?>

</body>
</html>