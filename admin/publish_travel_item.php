<?php
require("admin_auth.php");
$travelItemId = $_GET["id"];
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Publish travel item</title>
</head>
<body>

	<style type="text/css">

	</style>

	<center>

		<h2>Add more details</h2><br><br>

		<h3>Add packages</h3><br>

		<form method="POST" action="">
			<select name="package">
				<?php
				$sql = "SELECT*FROM package";
				$result = $conn->query($sql);
				while($row = $result->fetch_assoc()){
					$packageId = $row["package_id"];
					$name = $row["name"];
					?>
					<option value="<?php echo $packageId; ?>"><?php echo $name; ?></option>
					<?php
				}
				?>
			</select>

			<br>
			<input type="submit" name="package-submit" value="Add package">
		</form>

		<br><br>

		<?php
		$sql  = "SELECT*FROM travel_item_package, package WHERE travel_item_package.travel_item_id='$travelItemId' AND travel_item_package.package_id=package.package_id";
		$result = $conn->query($sql);

		$count = $result->num_rows;

		if($count > 0){

			?>

			<table border="1">

				<tr>
					<th>
						Package name
					</th>
					<th>
						Added date
					</th>
				</tr>

				<?php

				while($row = $result->fetch_assoc()){

					$packageName = $row["name"];
					$date = $row["package_added_date"];

					?>

					<tr>
						<td>
							<?php echo $packageName; ?>
						</td>
						<td>
							<?php echo $date; ?>
						</td>
					</tr>

					<?php
				}
				?>
			</table>
			<?php 
		}
		?>


		<!--Add category-->
		<h3>Add category</h3><br>

		<form method="POST" action="">
			<select name="category">
				<?php
				$sql = "SELECT*FROM category";
				$result = $conn->query($sql);
				while($row = $result->fetch_assoc()){
					$categoryId = $row["category_id"];
					$name = $row["name"];
					?>
					<option value="<?php echo $categoryId; ?>"><?php echo $name; ?></option>
					<?php
				}
				?>
			</select>

			<br>
			<input type="submit" name="category-submit" value="Add category">
		</form>

		<div style="display: flex; justify-content: center;">
			
			<?php
			$sql = "SELECT*FROM travel_item_category, category WHERE travel_item_category.travel_item_id='$travelItemId' AND travel_item_category.category_id=category.category_id";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$name = $row["name"];
			?>

			<span style="margin: 10px; padding: 5px; background: gray; border-radius: 5px;"><?php echo $name; ?></span>

			<?php 
			}
			?>

		</div>


	<br><br>

	<form method="POST" action="">
		<input name="publish-item" type="submit" style="width: 300px; height: 40px;" value="Publish travel item">
	</form>


	</center>

	<?php

	if(isset($_POST["package-submit"])){

		$packageId = $_POST["package"];

		$sql = "INSERT INTO travel_item_package VALUES('$packageId','$travelItemId','$now')";
		$result = $conn->query($sql);

		if($result){
			echo "<script>location.href = 'publish_travel_item.php?id=".$travelItemId."';</script>";
		}else{
			echo "failed";
		}

	}

	if(isset($_POST["category-submit"])){

		$categoryId = $_POST["category"];

		$sql = "INSERT INTO travel_item_category VALUES('$categoryId','$travelItemId')";
		$result = $conn->query($sql);

		if($result){
			echo "<script>location.href = 'publish_travel_item.php?id=".$travelItemId."';</script>";
		}else{
			echo "failed";
		}

	}

	if(isset($_POST["publish-item"])){

		$sql = "UPDATE travel_item SET status='publish' WHERE travel_item_id='$travelItemId'";
		$result = $conn->query($sql);

		if($result){
			echo "<script>location.href = 'manage_travel_item.php';</script>";
		}else{
			echo "Failed";
		}

	}


	?>

</body>
</html>