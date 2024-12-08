<?php
require("db_connection.php");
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

            $row = $result->fetch_assoc();
            
            $name = $row["first_name"]." ".$row["last_name"];
            $nic = $row["nic"];
            $email = $row["email"];
            $dob = $row["date_of_birth"];
            $gender = $row["gender"];
            $street = $row["street"];
            $city = $row["city"];
            $province = $row["province"];
            $postal_code = $row["postal_code"];
            $account_status = $row["account_status"];
            $country_code = $row["country_code"];


            $isUserLogin = true;


         }else{
            //Invalid user
            //Redirect logout
            echo "<script>location.href = 'logout.php';</script>";
            die();
         }

      }else{
         //Invalid auth
         //Redirect logout
         echo "<script>location.href = 'logout.php';</script>";
         die();
      }

   }

}

?>