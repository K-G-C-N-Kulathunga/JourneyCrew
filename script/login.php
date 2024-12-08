<?php
sleep(2);
date_default_timezone_set("Asia/Colombo");
require("../db_connection.php");

$now = date("Y-m-d H:i:s");

//Check is received data
if(isset($_POST["email"]) AND isset($_POST["password"]) AND isset($_POST["remember_me"])){

	$email = $_POST["email"];
	$password = $_POST["password"];
	$rememberMe = $_POST["remember_me"];

	//Check email and password empty
	if($email != "" AND $password != ""){

		//Check valide data in remember me
		if($rememberMe == "true" OR $rememberMe == "false"){

			//Validate email and password
			$sql = "SELECT*FROM users WHERE email='$email' AND password='$password' AND account_status='active'";
			$result = $conn->query($sql);
			$rowCount = $result->num_rows;

			if($rowCount == 1){

				$row = $result->fetch_assoc();

				$userId = $row["user_id"];
				$device = $_SERVER["HTTP_USER_AGENT"];

				//Create login token
				$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890!@#\$%^&*+-";
				$randomChars = str_shuffle($chars);
				$token = substr($randomChars, 0,40);

				//Insert token
				$sql = "INSERT INTO log VALUES('$userId','$token','$device','$now','active')";
				$result = $conn->query($sql);

				if($result){

					//Check remember me and save cookie
					if($rememberMe == "true"){
						setcookie("auth_token",$token,time()+(86400*30),"/");//30 days login
					}else{
						setcookie("auth_token",$token,time()+86400,"/");//1 day login
					}

					$response = array("result"=>"success","token"=>$token);

				}else{
					$response = array("result"=>"failed","msg"=>"Login failed. Please try again later.");
				}

			}else{
				$response = array("result"=>"failed","msg"=>"Invalide email or password. Please check your email or password and try again.");
			}

		}else{
			$response = array("result"=>"failed","msg"=>"Somthing error.");
		}

	}else{
		$response = array("result"=>"failed","msg"=>"Somthing error.");
	}

}else{
	$response = array("result"=>"failed","msg"=>"Somthing error.");
}

echo json_encode($response);

?>