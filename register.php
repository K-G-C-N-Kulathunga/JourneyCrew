<?php
include_once("includes/auth.php");
?>


<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Register - JourneyCrew travel guide system</title>

   <!--Link external css files-->
   <link rel="stylesheet" type="text/css" href="css/main.css">
   <link rel="stylesheet" type="text/css" href="css/header.css">
   <link rel="stylesheet" type="text/css" href="css/footer.css">
   <link rel="stylesheet" type="text/css" href="css/regi.css">

   <!--Link fa fa font icons-->
   <link rel="stylesheet" type="text/css" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">
   
 </head>
 <body>
    


   <!--Include website header-->
   <?php
   include_once("header.php");
   ?>
 

   <!--My code here(start)-->

   <!--background open-->
  <div class="background">
     <form action="script/submitregi.php" method="post" autocomplete="off">
         <div id="regform">
         
      
          <h1 style="text-align:center;">Register Now</h1>
            <p id="paratext">Please fill this form</p>
      
            <?php
			 if(isset($_GET['errmsg'])){
				if($_GET['errmsg']=="already"){
				echo '<div class="errormessage">E-mail has already taken</div>';
				}
			 }
			 ?>
             <hr>
             <!--register form begin-->
             <!--labels and text input boxes-->
             <label class="label">First Name</label>
             <br>
             <input type="text" id="fl" class="textfield" name="fname" placeholder="First name" required>
             <br>
             <label class="label">Last Name</label>
             <br>
             <input type="text" id="sl" class="textfield" name="lname" placeholder="Last name" required>
             <br>
             <label class="label">Email Address</label>
             <br>
             <input type="email" id="tl" class="textfield" name="email" placeholder="Email" required>
             <br>
             <label class="label"> Address</label>
             <textarea cols="50" rows="5" id="add" class="textfield" name="add" placeholder="Address..."  required></textarea>
             <label class="label">Password</label>
             <br>
             <input type="password" id="pl" class="textfield" name="password" placeholder="Password" required>
             <br>
             <label class="label">Conform Password</label>
             <br>
             <input type="password" id="pl" class="textfield" name="conform_password" placeholder="Conform password" required>
             <br><br>
             <label id="yourbirth" class="birth" style="font-weight:bold;">Your Birthday</label>
             <br>
             <input class="birth" type="date" id="dob" name="dob">
             <label class="label">Choose Gender</label>
             <br>
             <input type="radio" id="gender" name="gender" value="male" required>Male
             <input type="radio" id="gender" name="gender" value="female" required>Female 
             <br><br>
             <!--select button-->
             <label class="label">Select your country:</label>
             <select name="country" id="country">
               <?php
               $sql = "SELECT*FROM country";
               $result = $conn->query($sql);
               while($row = $result->fetch_assoc()){
                $code = $row["country_code"];
                $name = $row["name"];
               ?>
               <option value="<?php echo $code; ?>"><?php echo $name; ?></option>
               <?php
                }
               ?>
             </select>
             <br>
             <br>
             <label class="label">Select your language:</label>
             <select name="language" id="language">
               <option value="English">English</option>
               <option value="Hindi">Hindi</option>
               <option value="French">French</option>
               <option value="German">German</option>
               <option value="Mandarin">Mandarin</option>
               <option value="Italian">Italian</option>
               <option value="Japanese">Japanese</option>
               <option value="Korean">Korean</option>
               <option value="Russian">Russian</option>
               <option value="Dutch">Dutch</option>
               <option value="Danish">Danish</option>
               <option value="Spanish">Spanish</option>
               <option value="Portuguese">Portuguese</option>
               <option value="Arabic">Arabic</option>
             </select>
             <br>
             <br>
             <div class="term-div">
             <input class="term" type="checkbox" name="term" value="condition">
             <label style="font-weight:bold;" class="term">I Accept All Terms & Conditions</label>
             <br>
             </div>
             <!--submit button-->
             <input type="submit" id="sub" name="register" onclick="mFunction()">
             <br>
             <div class="login">
               <p style="text-align: center;font-weight:bold;">Already have an account?<a href="login.php">Log in</a>.</p>
             </div>
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
           
      
      
      
      
      
      
      
      
      
      
                </div>
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
<!--register form end-->
   
   </form>
</div>
     <!--background end-->  

   <!--My code here(end)-->



   <!--Include website  footer-->
   <?php
   include_once("footer.php");
   ?>


<!--Link external js files-->
<script src="js/header.js"></script>


</body>
</html>