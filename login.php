<?php
if(isset($_COOKIE["auth_token"])){  
   $authToken = $_COOKIE["auth_token"];
   if($authToken != ""){
      echo "<script>location.href = 'index.php';</script>";
      die();
   }
}
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Login account - JourneyCrew travel guide system</title>

   <!--Link external css files-->
   <link rel="stylesheet" type="text/css" href="css/main.css">
   <link rel="stylesheet" type="text/css" href="css/footer.css">
   <link rel="stylesheet" type="text/css" href="css/login.css" />

   <!--Link fa fa font icons-->
   <link rel="stylesheet" type="text/css" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">

</head>
<body>

   <!--My code here(start)-->

   <div class="login-container">
      <div class="login">

         <div class="login-header">

            <div class="logo">
               <img src="images/logo.png">
            </div>

            <label class="hello">Hello!</label>
            <label class="welcome">Welcome back JourneyCrew</label>
         </div>

         <div class="login-main">

            <div class="item-container">
               <div class="text-input">
                  <div>
                     <input id="email" placeholder="Email" type="text">             
                  </div>
               </div>
            </div>

            <div class="item-container">
               <div class="text-input">
                  <div>
                     <input id="password" placeholder="Password" type="password">             
                  </div>
               </div>
            </div>

            <div class="item-container">
               <div class="remember-me">
                  <input id="rememberMe" type="checkbox" name="remember-me" checked="true">
                  <label>Remember me</label>
               </div>
            </div>

            <div id="error-container" class="item-container">
               <div class="error">
                  <label id="error-text">Error text</label>
                  <div id="error-close-btn" class="error-close-btn">
                     <i class="fa fa-close"></i>
                  </div>
               </div>
            </div>

            <div class="item-container" style="margin-top: 20px;">
               <div class="login-btn-main">
                  <div id="login-btn-progress" class="login-btn-progress">
                     <div class="loader"></div>
                  </div>
                  <div id="login-btn-container" class="login-btn-container">
                     <button id="loginBtn" class="btn login-btn">Login account</button>
                  </div>
               </div>
            </div>

            <div class="item-container">
               <div class="or">
                  <div class="hr-container">
                     <hr>
                  </div>
                  <div class="or-content">
                     <label>OR</label>
                  </div>
                  <div class="hr-container">
                     <hr>
                  </div>
               </div>
            </div>

            <div class="item-container">
               <div class="register-container">
                  <div class="register-content">
                     <label>don't have an account yet?</label>
                  </div>
                  <div class="register-btn">
                     <a href="register.php">
                        <span>Register</span>
                     </a>
                  </div>
               </div>
            </div>

         </div>      

      </div>
   </div>

   <script>

      var loginBtn = document.getElementById('loginBtn');
      var email = document.getElementById('email');
      var password = document.getElementById('password');
      var rememberMe = document.getElementById('rememberMe');

      loginBtn.addEventListener("click",function(){

         if(email.value != "" && password.value != ""){
            error("");
            loading(true);

            var isRememberMe = "false";
            if(rememberMe.value == "on"){
               isRememberMe = "true";
            }

            var form = new FormData();
            form.append("email",email.value);
            form.append("password",password.value);
            form.append("remember_me",isRememberMe);

            var xmlHttp = new XMLHttpRequest();
            xmlHttp.onreadystatechange = function(){
               if(this.readyState == 4 && this.status == 200){

                  try{
                     
                     var json = JSON.parse(this.response);
                     var result = json["result"];

                     if(result == "success"){
                        location.href = "index.php";
                     }else{
                        var msg = json["msg"];
                        error(msg);
                     }

                  }catch(e){
                     error("Somthing error. Please try again later.")
                  }

                  loading(false);

               }
            };
            xmlHttp.open("POST","script/login.php");
            xmlHttp.send(form);

         }else{
            error("Enter email and password");
         }

      });

      //Loading
      var loginBtnProgress = document.getElementById('login-btn-progress');
      var loginBtnContainer = document.getElementById('login-btn-container');

      function loading(isLoading){
         if(isLoading){
            loginBtnContainer.style.display = "none";
            loginBtnProgress.style.display = "flex";
         }else{
            loginBtnProgress.style.display = "none";
            loginBtnContainer.style.display = "flex";
         }
      }

      //Error box
      var errorContainer = document.getElementById('error-container');
      var errorText = document.getElementById('error-text');
      var errorCloseBtn = document.getElementById('error-close-btn');

      function error(text){
         if(text == ""){
            errorContainer.style.display = "none";
            errorText.innerHTML = "";
         }else{
            errorContainer.style.display = "block";
            errorText.innerHTML = text;
         }
      }

      errorCloseBtn.addEventListener("click",function(){
         errorContainer.style.display = "none";
      })

   </script>

   <!--My code here(end)-->



   <!--Include website  footer-->
   <?php
   include_once("footer.php");
   ?>

</body>
</html>