<?php
require("admin_auth.php");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Manage travel item</title>
</head>
<body>

	<style type="text/css">
		input, textarea{
			width: 500px;
			outline: none;
		}

		input{
			height: 35px;
		}
	</style>

	<center>
		
		<h2>Manage travel item</h2><br><br>

		<div style="width: 700px;">
			
			<?php
			$sql = "SELECT*FROM travel_item";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$id = $row["travel_item_id"];
				$title = $row["title"];
				$thumbnailName = $row["thumbnail"];
			?>

			<div style="margin: 10px; padding: 10px; background: silver; border-radius: 10px;">
				<div style="display: flex;">
					<div>
						<img src="../uploads/thumbnail/<?php echo $thumbnailName; ?>" style="width: 200px; height: 120px;">
					</div>
					<div style="display: flex; align-items: flex-start; flex-direction: column; padding-left: 20px;">
						<label style="font-size: 20px;"><?php echo $title; ?></label>
						<div style="display: flex; flex-direction: row; flex-wrap: wrap;">
							<a href="add_travel_guide_item_photos.php?id=<?php echo $id; ?>">
								<button style="margin: 10px;">Change photo gallery</button>
							</a>
							<a href="add_travel_item_itinerary.php?id=<?php echo $id; ?>">
								<button style="margin: 10px;">Add itinerary</button>
							</a>
							<a href="delete_travel_item.php?id=<?php echo $id; ?>">
								<button style="margin: 10px;">Delete</button>
							</a>
						</div>
					</div>
				</div>
			</div>

			<?php 
			}
			?>

		</div>
		
	</center>

</body>
</html>