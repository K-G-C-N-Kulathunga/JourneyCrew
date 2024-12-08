<?php
require("admin_auth.php");
$travelItemId = $_GET["id"];
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add photos</title>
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
		
		<h2>Add photo gallery</h2><br><br>


		<input type="file" id="image">
		<button onclick="uploadImage()">Upload</button><br><br>
		<a href="add_travel_item_itinerary.php?id=<?php echo $travelItemId; ?>">
			<button>Next</button>
		</a>
		

		<div style="padding: 30px; display: flex; justify-content: center; flex-direction: row; flex-wrap: wrap;">
			
			<?php
			$sql = "SELECT*FROM travel_item_photo WHERE travel_item_id='$travelItemId'";
			$result = $conn->query($sql);
			$count = $result->num_rows;
			while($row = $result->fetch_assoc()){
				$photoUrl = $row["photo"];

			?>

			<div style="padding: 10px; position: relative;">
				<div style="position: absolute; top: 0; right: 0; margin-right: 20px; margin-top: 20px; padding: 10px; border-radius: 10px; background: rgba(0, 0, 0, 0.6);">
					<button onclick="deleteImage('<?php echo $travelItemId; ?>','<?php echo $photoUrl; ?>')">Delete</button>
				</div>
				<div style="width: 350px; height: 220px; background: url('../uploads/images/<?php echo $photoUrl; ?>'); background-size: cover; background-position: center; background-repeat: no-repeat; border: 1px solid silver; border-radius: 10px;"></div>
			</div>

			<?php
			}
			?>

		</div>

	</center>


	<script>
		
		function uploadImage(){

			var image = document.getElementById('image');

			var form = new FormData();
			form.append("travel_item_id","<?php echo $travelItemId; ?>")
			form.append("image",image.files[0]);

			var xmlHttp = new XMLHttpRequest();
			xmlHttp.onreadystatechange = function(){
				if(this.readyState == 4 && this.status == 200){
					if(this.responseText == "success"){
						location.href = 'add_travel_guide_item_photos.php?id=<?php echo $travelItemId; ?>';
					}
				}
			}
			xmlHttp.open("POST","script_upload_travel_item_image.php");
			xmlHttp.send(form);

		}

		function deleteImage(x,y){

			var form = new FormData();
			form.append("travel_item_id",x)
			form.append("photo_url",y);

			var xmlHttp = new XMLHttpRequest();
			xmlHttp.onreadystatechange = function(){
				if(this.readyState == 4 && this.status == 200){
					if(this.responseText == "success"){
						location.href = 'add_travel_guide_item_photos.php?id=<?php echo $travelItemId; ?>';
					}
				}
			}
			xmlHttp.open("POST","script_delete_travel_item_image.php");
			xmlHttp.send(form);

		}

	</script>

</body>
</html>