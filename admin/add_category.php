<?php
require("admin_auth.php");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add category</title>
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
		
		<h2>Add category</h2><br><br>

		<form method="POST" action="">

			<input type="text" name="name" placeholder="Name" required><br><br>

			<input type="submit" name="submit" value="Add">

		</form>

	</center>

	<div style="padding: 10px;">
		<?php
		$sql = "SELECT*FROM category ORDER BY category_id DESC";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()){

			$name = $row["name"];
			$createdDate = $row["created_date"];

			?>

			<div style="padding: 10px; border-bottom: 1px solid silver;">
				<span><?php echo $name; ?></span><br>
				<span style="font-size: 12px; color: gray;"><?php echo $createdDate; ?></span>
			</div>

			<?php
		}
		?>
	</div>

	<?php

	if(isset($_POST["submit"])){

		$name = $_POST["name"];
	
		$sql = "INSERT INTO category(name,created_date) VALUES('$name','$now')";
		$result = $conn->query($sql);

		if($result){
			echo "<script>location.href = 'add_category.php';</script>";
		}else{
			echo "Failed";
		}

	}

	?>

</body>
</html>