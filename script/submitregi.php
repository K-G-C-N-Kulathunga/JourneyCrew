<?php
require("../db_connection.php");

	// $email_error=null;
	// $password_error=null;

if(!empty($_SESSION["id"])){

	header("location:home.php");
}

if(isset($_POST['register'])){

	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$address = $_POST['add'];
	$email = $_POST['email'];
	$password = $_POST['password'];
	$confirmPassword = $_POST['conform_password'];
	$birthday = $_POST['dob'];
	$gender = $_POST['gender'];
	$country = $_POST['country'];
	$language = $_POST['language'];



	$duplicate = mysqli_query($conn,"SELECT * FROM users WHERE email = '$email'");

	if (mysqli_num_rows($duplicate)>0){


		
			// $email_error="Email has already taken";		
		header("location:../register.php?errmsg=already");

	}else{

		if ($password == $confirmPassword){

			$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
			$randomChars = str_shuffle($chars);
			$userId = substr($randomChars, 0,30);

			$query = "INSERT INTO users(user_id,first_name,last_name,nic,email,password,date_of_birth,gender,street,city,province,postal_code,account_status,country_code) VALUES ('$userId','$fname', '$lname','','$email','$password','$birthday','$gender','','','',0,'active','94')";
			if(mysqli_query($conn,$query)){
				echo "Register successful...";
				header("Location: ../login.php");
			}else{
				echo "Failed";
			}


				// $errmessage="Registration successfully";		
				// echo"<script> alert('Registration successfully');</script>";		
			

		}else{

			echo "Inavlida";
			// $password_error="password does not match";		


				// echo"<script> alert('Password does not match');</script>";		



		}

	}

}else{
			echo "Error 3";
}
?>