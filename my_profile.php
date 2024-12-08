<?php
require("includes/auth.php");
require("includes/require_auth.php");
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>My Profile - JourneyCrew travel guide system</title>

   <!--Link external css files-->
   <link rel="stylesheet" type="text/css" href="css/main.css">
   <link rel="stylesheet" type="text/css" href="css/header.css">
   <link rel="stylesheet" type="text/css" href="css/footer.css">
   <link rel="stylesheet" type="text/css" href="css/my-profile.css">

   <!--Link fa fa font icons-->
   <link rel="stylesheet" type="text/css" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">

</head>
<body>


   <!--Include website header-->
   <?php
   include_once("header.php");
   ?>

   <style type="text/css">
      input[disabled], select[disabled]{
         cursor: not-allowed;
      }
   </style>

   <!--My code here(start)-->

   <div class="container">

      <div class="top-bar">
         <h2>My Profile</h2>
         <a href="logout.php">
            <button class="btn">Logout</button>
         </a>
      </div>

      <div class="profile-main-details-container">

         <div class="profile-main-details">
            <img src="images/profile-avatar.png">
            <div class="profile-main-details-label">
               <label class="profile-main-details-name"><?php echo $name; ?></label>
               <label class="profile-main-details-username"><?php echo $email; ?></label>
            </div>
         </div>

         <div class="profile-action-container">
            <button id="editProfileDetailsBtn" class="btn profile-action-edit-details">Edit details</button>
            <a href="change_password.php">
               <button class="btn profile-action-change-password">Change password</button>
            </a>
         </div>

      </div>

      <h4 class="more-details">More details</h4>

      <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit="return validateUserdetails()" class="profile-details-container">
        
         <div class="profile-details-column">

            <div class="profile-details-item-container">
               <label>NIC/Passport/Driving License: </label>
               <div class="text-input">
                  <div>
                     <input id="profileDetailsNICInput" name="profile-details-nic" value="<?php echo $nic; ?>" type="number" disabled>             
                  </div>
               </div>
            </div>

            <div class="profile-details-item-container">
               <label>Gender: </label>
               <select id="profileDetailsGenderSelect" name="profile-details-gender" class="select gender-select" disabled>
                  <option value="select">Select your gender</option>
                  <option value="male" <?php if($gender == "male"){ ?> selected <?php } ?> >Male</option>
                  <option value="female" <?php if($gender == "female"){ ?> selected <?php } ?> >Female</option>
               </select>
            </div>

            <div class="profile-details-item-container">
               <label>Street: </label>
               <div class="text-input">
                  <div>
                     <input id="profileDetailsStreetInput" name="profile-details-street" value="<?php echo $street; ?>" type="text" disabled>             
                  </div>
               </div>
            </div>

            <div class="profile-details-item-container">
               <label>City: </label>
               <div class="text-input">
                  <div>
                     <input id="profileDetailsCityInput" name="profile-details-city" value="<?php echo $city; ?>" type="text" disabled>             
                  </div>
               </div>
            </div>            

            <div class="profile-details-item-container">
               <label>Province: </label>
               <div class="text-input">
                  <div>
                     <input id="profileDetailsProvinceInput" name="profile-details-province" value="<?php echo $province; ?>" type="text" disabled>             
                  </div>
               </div>
            </div>

            <div class="profile-details-item-container">
               <label>Postal code: </label>
               <div class="text-input">
                  <div>
                     <input id="profileDetailsPostalCodeInput" name="profile-details-postal-code" value="<?php echo $postal_code; ?>" type="number" disabled>             
                  </div>
               </div>
            </div>             

         </div>

         <div class="profile-details-column">

            <div class="profile-details-item-container">
               <label>Dath of birth: </label>
               <div class="text-input">
                  <div>
                     <input id="profileDetailsDOBSet" name="profile-details-dob" type="date" value="<?php echo $dob; ?>" disabled>             
                  </div>
               </div>
            </div>            

            <div class="profile-details-item-container">
               <label>Country: </label>
               <select id="profileDetailsCountrySelect" name="profile-details-country" class="select country-select" disabled>
                  
                  <?php
                  $sql = "SELECT*FROM country ORDER by country_code ASC";
                  $result = $conn->query($sql);
                  while($row = $result->fetch_assoc()){

                     $cCode = $row["country_code"];
                     $cName = $row["name"];

                  ?>

                  <option value="<?php echo $cCode; ?>" <?php if($cCode == $country_code){ ?> selected <?php } ?>><?php echo $cName; ?></option>

                  <?php
                  }
                  ?>

               </select>
            </div>

            <div id="profileDetailsChangedDetailsSaveBtn" class="edit-details-save-button-container">
               <input type="submit" name="change_profile_details" value="Save changes" class="btn">
            </div>

         </div>
      
      </div>

</div>

<?php

if(isset($_POST["change_profile_details"])){

   $nic = $_POST["profile-details-nic"];
   $gender = $_POST["profile-details-gender"];
   $street = $_POST["profile-details-street"];
   $city = $_POST["profile-details-city"];
   $province = $_POST["profile-details-province"];
   $postalCode = $_POST["profile-details-postal-code"];
   $dob = $_POST["profile-details-dob"];
   $country = $_POST["profile-details-country"];

   //Validate data
   if($nic != "" && $gender != "" && $street != "" && $province != "" && $postalCode != "" && $dob != "" && $country != ""){
      if(is_numeric($nic) && is_numeric($postalCode)){

         $sql = "UPDATE users SET nic='$nic', street='$street', city='$city', province='$province', postal_code='$postalCode', gender='$gender', date_of_birth='$dob', country_code='$country' WHERE user_id='$userId'";
         $result = $conn->query($sql);

         if($result){
            echo "<script>location.href = 'my_profile.php';</script>";
         }

      }
   }

}

?>

<script>
   
   var editProfileDetailsBtn = document.getElementById('editProfileDetailsBtn');
   var profileDetailsChangedDetailsSaveBtn = document.getElementById('profileDetailsChangedDetailsSaveBtn');

   var profileDetailsNICInput = document.getElementById('profileDetailsNICInput');
   var profileDetailsGenderSelect = document.getElementById('profileDetailsGenderSelect');
   var profileDetailsStreetInput = document.getElementById('profileDetailsStreetInput');
   var profileDetailsCityInput = document.getElementById('profileDetailsCityInput');
   var profileDetailsProvinceInput = document.getElementById('profileDetailsProvinceInput');
   var profileDetailsPostalCodeInput = document.getElementById('profileDetailsPostalCodeInput');
   var profileDetailsDOBSet = document.getElementById('profileDetailsDOBSet');
   var profileDetailsCountrySelect = document.getElementById('profileDetailsCountrySelect');

   editProfileDetailsBtn.addEventListener("click",function(){

      enableProfileDetailsEdit();

   });

   function enableProfileDetailsEdit(){

      profileDetailsNICInput.disabled = false;
      profileDetailsGenderSelect.disabled = false;
      profileDetailsStreetInput.disabled = false;
      profileDetailsCityInput.disabled = false;
      profileDetailsProvinceInput.disabled = false;
      profileDetailsPostalCodeInput.disabled = false;
      profileDetailsDOBSet.disabled = false;
      profileDetailsCountrySelect.disabled = false;

      profileDetailsChangedDetailsSaveBtn.style.display = "block";

   }

   function disableProfileDetailsEdit(){

      profileDetailsNICInput.disabled = true;
      profileDetailsGenderSelect.disabled = true;
      profileDetailsStreetInput.disabled = true;
      profileDetailsCityInput.disabled = true;
      profileDetailsProvinceInput.disabled = true;
      profileDetailsPostalCodeInput.disabled = true;
      profileDetailsDOBSet.disabled = true;
      profileDetailsCountrySelect.disabled = true;

      profileDetailsChangedDetailsSaveBtn.style.display = "none";

   }

   function validateUserdetails(){

      if(profileDetailsNICInput.value != "" && profileDetailsGenderSelect.value != "select" && profileDetailsStreetInput.value != "" && profileDetailsCityInput.value != "" && profileDetailsProvinceInput.value != "" && profileDetailsPostalCodeInput.value != "" && profileDetailsDOBSet.value != "" && profileDetailsCountrySelect.value != ""){
         return true;
      }

      alert("Please enter all profile details.");

      return false;
   }

</script>

<!--My code here(end)-->



<!--Include website  footer-->
<?php
include_once("footer.php");
?>


<!--Link external js files-->
<script src="js/header.js"></script>


</body>
</html>