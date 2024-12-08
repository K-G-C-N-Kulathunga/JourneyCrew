<?php
require("admin_auth.php");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add packages</title>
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
		
		<h2>Manage packages</h2><br><br>

		<form method="POST" action="">

			<input type="text" name="name" placeholder="Name" required><br><br>
			<textarea name="description" rows="5" placeholder="Description"></textarea><br><br>
			<input type="text" name="currency" placeholder="Currency(Ex: LKR)" required><br><br>
			<input type="number" name="children-price" placeholder="Children price" required><br><br>
			<input type="number" name="adult-price" placeholder="Adult price" required><br><br>

			<input type="submit" name="submit" value="Add">

		</form>

	</center>

	<div style="padding: 10px;">
		<?php
		$sql = "SELECT*FROM package ORDER BY package_id DESC";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()){

			$name = $row["name"];
			$description = $row["description"];
			$currency = $row["currency"];
			$childrenPrice = $row["children_price"];
			$adultPrice = $row["adult_price"];

			?>

			<div style="padding: 10px; border-bottom: 1px solid silver;">
				<span><?php echo $name; ?></span>
				<p><?php echo $description; ?></p>
				<span>Children price : <?php echo $currency." ".$childrenPrice; ?></span><br>
				<span>Adult price : <?php echo $currency." ".$adultPrice; ?></span>
			</div>

			<?php
		}
		?>
	</div>

	<?php

	if(isset($_POST["submit"])){

		$name = $_POST["name"];
		$description = $_POST["description"];
		$currency = $_POST["currency"];
		$childrenPrice = $_POST["children-price"];
		$adultPrice = $_POST["adult-price"];
		
		$sql = "INSERT INTO package(name,description,currency,children_price,adult_price) VALUES('$name','$description','$currency','$childrenPrice','$adultPrice')";
		$result = $conn->query($sql);

		if($result){
			echo "<script>location.href = 'manage_packages.php';</script>";
		}else{
			echo "Failed";
		}

	}

	?>

</body>
</html>