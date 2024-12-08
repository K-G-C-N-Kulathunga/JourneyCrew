<?php
require("../db_connection.php");
//Validate authentication

$isUserLogin = false;
if(isset($_COOKIE["auth_token"])){

	$authToken = $_COOKIE["auth_token"];

	if($authToken != ""){

      //Validate token
		$sql = "SELECT*FROM log WHERE session_id='$authToken' AND status='active'";
		$result = $conn->query($sql);
		$count = $result->num_rows;

		if($count == 1){

			$row = $result->fetch_assoc();
			$userId = $row["user_id"];

         	//Check user and get user details
			$sql = "SELECT*FROM users WHERE user_id='$userId' AND account_status='active'";
			$result = $conn->query($sql);
			$userCount = $result->num_rows;

			if($userCount == 1){

				if(isset($_POST["cpw"]) AND isset($_POST["npw"]) AND isset($_POST["cnpw"])){

					$cpw = $_POST["cpw"];
					$npw = $_POST["npw"];
					$cnpw = $_POST["cnpw"];

					if($cnpw == $cnpw){

						$sql = "SELECT*FROM users WHERE password='$cpw' AND user_id='$userId'";
						$result = $conn->query($sql);
						$count = $result->num_rows;

						if($count == 1){

							$sql = "UPDATE users SET password='$npw' WHERE user_id='$userId'";
							$result = $conn->query($sql);
							if($result){
								echo "Your password is changed";
							}

						}else{
							echo "Current password is not match.";
						}

					}else{
						echo "Password is not match.";
					}

				}


			}

		}

	}

}

?>