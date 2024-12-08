<?php
require("admin_auth.php");
$travelItemId = $_GET["id"];
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add travel item itinerary</title>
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
		
		<h2>Add travel itinerary</h2><br><br>

		<form method="POST" action="" enctype="multipart/form-data">

			<input value="Test title" type="text" name="title" placeholder="Title" required><br><br>
			<input value="Test sub title" type="text" name="sub-title" placeholder="Sub title" required><br><br>
			<textarea name="description" rows="5" placeholder="Description">Test description</textarea><br><br>
			<input value="1" type="number" name="flow-order" placeholder="Flow order" required><br><br>
			
			<input type="submit" name="submit" value="Add Itinerary">

		</form>

		<br><br>

		<a href="publish_travel_item.php?id=<?php echo $travelItemId; ?>">
			<button>Next</button>
		</a>


	</center>


	<div style="padding: 10px;">
		
		<?php
		$sql = "SELECT*FROM travel_item_itinerary WHERE travel_item_id='$travelItemId' ORDER by id DESC";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()){
			$title = $row["title"];
			$subTitle = $row["sub_title"];
			$description = $row["description"];
			$flowOrder = $row["flow_order"];
			$image = $row["image"];
			?>

			<div style="padding: 10px;">
				<div style="background: silver; border-radius: 10px; padding: 10px; display: flex; flex-direction: column;">
					<div style="display: flex;">
						<div style="width: 50px; height: 50px; border-radius: 100%; display: flex; justify-content: center; align-items: center; background: black;">
							<span style="color: white; font-weight: bold; font-size: 20px;"><?php echo $flowOrder; ?></span>
						</div>
						<div style="margin-left: 20px; display: flex; justify-content: center; flex-direction: column;">
							<span style="font-size: 18px; color: black;"><?php echo $title; ?></span>
							<span style="font-size: 14px; color: gray;"><?php echo $subTitle; ?></span>
						</div>
					</div>
					<div style="padding: 10px;">
						<span><?php echo $description; ?></span>
					</div>
				</div>
			</div>

			<?php
		}
		?>

	</div>


	<script>
		


	</script>

	<?php

	if(isset($_POST["submit"]) AND isset($_POST["title"]) AND isset($_POST["sub-title"]) AND isset($_POST["description"]) AND isset($_POST["flow-order"])){

		$title = mysqli_real_escape_string($conn,$_POST["title"]);
		$subTitle = mysqli_real_escape_string($conn,$_POST["sub-title"]);
		$description = mysqli_real_escape_string($conn,$_POST["description"]);
		$flowOrder = $_POST["flow-order"];

		$sql = "INSERT INTO travel_item_itinerary VALUES('$travelItemId','$flowOrder','$title','$subTitle','$description','$flowOrder','Not set')";
		$result = $conn->query($sql);

		if($result){
			echo "<script>location.href = 'add_travel_item_itinerary.php?id=".$travelItemId."';</script>";
		}else{
			echo "Failed";
		}

	}

	?>

</body>
</html>