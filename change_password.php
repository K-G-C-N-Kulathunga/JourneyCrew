<?php
require("includes/auth.php");
require("includes/require_auth.php");
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Change account password - JourneyCrew travel guide system</title>

   <!--Link external css files-->
   <link rel="stylesheet" type="text/css" href="css/main.css">
   <link rel="stylesheet" type="text/css" href="css/header.css">
   <link rel="stylesheet" type="text/css" href="css/footer.css">

   <!--Link fa fa font icons-->
   <link rel="stylesheet" type="text/css" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">

</head>
<body>


   <!--Include website header-->
   <?php
   include_once("header.php");
   ?>


   <!--My code here(start)-->

   <style>

      .container{
         padding-top: 20px;
         padding-bottom: 20px;
         padding-left: 60px;
         padding-right: 60px;
      }

      .top-bar{
         display: flex;
         justify-content: space-between;
         align-items: center;
      }

      .top-bar h2{
         font-family: arial;
      }

      .main-container{
         padding-top: 10px;
         padding-bottom: 10px;
      }

      .item-container{
         padding: 10px;
      }

      .item-container label{
         font-family: arial;
         font-size: 12px;
      }

      .item-container > .text-input{
         width: 500px;
      }

      .loader{
         width: 25px;
         height: 25px;
      }

   </style>

   <div class="container">

      <div class="top-bar">
         <h2>Change account password</h2>
      </div>

      <div class="main-container">

         <div class="item-container">
            <label>Enter current password: </label>
            <div class="text-input">
               <div>
                  <input id="currentPassword" type="password">             
               </div>
            </div>
         </div>

         <div class="item-container">
            <label>Enter new password: </label>
            <div class="text-input">
               <div>
                  <input id="newPassword" type="password">             
               </div>
            </div>
         </div>


         <div class="item-container">
            <label>Confirm new password: </label>
            <div class="text-input">
               <div>
                  <input id="confirmNewPassword" type="password">             
               </div>
            </div>
         </div>

         <div class="item-container">
            <div style="width: 500px; text-align: right;">
               <button id="changePasswordBtn" class="btn">Change password</button>
            </div>
         </div>

      </div>

   </div>

   <script>

      var currentPassword = document.getElementById('currentPassword');
      var newPassword = document.getElementById('newPassword');
      var confirmNewPassword = document.getElementById('confirmNewPassword');
      var changePasswordBtn = document.getElementById('changePasswordBtn');

      changePasswordBtn.addEventListener("click",function(){

         if(currentPassword.value != "" && newPassword.value != "" && confirmNewPassword.value != ""){

            if(newPassword.value == confirmNewPassword.value){

               var form = new FormData();
               form.append("cpw",currentPassword.value);
               form.append("npw",newPassword.value);
               form.append("cnpw",confirmNewPassword.value);

               var xmlHttp = new XMLHttpRequest();
               xmlHttp.onreadystatechange = function(){
                  if(this.readyState == 4 && this.status == 200){
                     alert(this.responseText);
                     if(this.responseText == "Your password is changed"){
                        location.href = 'my_profile.php';;
                     }
                  }
               };
               xmlHttp.open("POST","script/change_password.php");
               xmlHttp.send(form);

            }else{
               alert("New password is not match. Recheck and try again.");
            }

         }else{
            alert("Please enter details.");
         }

      });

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