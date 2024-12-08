<!--Header-->
<div class="header">

   <!--Header slideshow-->
   <div class="header-slide-show">
      <div class="header-slide-show-slide-container">

         <div class="header-slide-show-slide" style="background: url('images/header_slide1.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center;"></div>
         <div class="header-slide-show-slide" style="background: url('images/header_slide2.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center;"></div>
         <div class="header-slide-show-slide" style="background: url('images/header_slide3.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center;"></div>

         <!--Filter-->
         <div class="header-slide-show-filter"></div>

      </div>
   </div>

   <!--Header top bar-->
   <div class="header-top-bar">
      <div class="header-top-bar-left">
         <div class="logo">
            <img src="images/white_logo.png">
         </div>
      </div>
      <div class="header-top-bar-center">

         <!--
         <form method="GET" action="search.php" class="search-bar-container">
            <div class="search-bar">
               <div class="input-text search-bar-input-text">
                  <div class="input-text-text-field-container search-bar-input-text-text-field-container">
                     <input type="text" name="search" placeholder="Search">
                  </div>
               </div>
               <div class="search-bar-search-btn">
                  <input type="submit" class="btn" name="search-btn" value="Search">
               </div>
            </div>
         </form>

      -->

      </div>
      <div class="header-top-bar-right">

         <?php
         if($isUserLogin == true){
            ?>

            <div class="login-user-container">

               <a href="logout.php">
                  <button class="btn">Logout</button>
               </a>

               <a href="my_profile.php">
                  <div class="profile-avatar-container">
                     <img src="images/profile-avatar.png">
                  </div>
               </a>

            </div>

            

            <?php
         }else{
            ?>

            <div class="header-top-login">
               <a href="login.php">
                  <button class="btn header-top-login-login-btn">Login</button>
               </a>
               <a href="register.php">
                  <button class="btn header-top-login-register-btn">Register</button>
               </a>
            </div>

            <?php
         }
         ?>
         
      </div>
   </div>
   <!--Header navigation bar-->
   <div class="header-nav-bar">

      <ul>
         <li><a href="index.php">Home</a></li>
         <li><a href="things_to_do.php">Things to do</a></li>
         <li><a href="packages.php">Packages</a></li>
         <li><a href="about.php">About us</a></li>
         <li><a href="contact.php">Contact us</a></li>
      </ul>

   </div>
</div>