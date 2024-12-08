<?php
require("includes/auth.php");
$invalid_class_name="";
$message_sent = false;

//check email & password valid or invalid
if(isset($_POST['email']) && $_POST['email'] != ''){
  

  if( filter_var($_POST['username']) ){

         // submit form
         $userName = $_POST['username'];
         $userEmail = $_POST['email'];
         $subject = $_POST['Subject'];
         $message = $_POST['message'];
  
  
  
         $to = "abc@abc.com";
         $body = "";
  
        $body .= "From: ".$userName. "\r\n";
        $body .= "Email: ".$userEmail. "\r\n";
        $body .= "Message: ".$message. "\r\n";
  
        //mail($to,$subject,$body);
        
        $message_sent = true;
  } else{
    $invalid_class_name ="form_notvalid";
  }
        
        




}




?>








<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Contact - JourneyCrew travel guide system</title>

   <!--Link external css files-->
   <link rel="stylesheet" type="text/css" href="css/main.css">
   <link rel="stylesheet" type="text/css" href="css/header.css">
   <link rel="stylesheet" type="text/css" href="css/footer.css">
   <link rel="stylesheet" type="text/css" href="css/contact.css">

   <!--Link fa fa font icons-->
   <link rel="stylesheet" type="text/css" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">

</head>
<body>
 

   <!--Include website header-->
   <?php
   include_once("header.php");
   ?>
   
    

   <!--My code here(start)-->
    <?php
     if($message_sent){ ?>
       <h3>We are avalible all time<h3>
     <?php } ?>

     <!-- background photo-->
   <div id ="background">
    
     

     <form action="" method="POST" auto:complete="off">
         <div id="contform">
         
          <p id="hc">Contact Us<p>
          <p class="pargraphtext">We are always give our full support for you</p>
          <p class="pargraphtext">Please leave your massege hear......</p>
         
          <hr>

          <!--form labels and input boxes-->
           <label class="label">Username</label>
            <br><br>
            <input type="text" id="un" class="textf  <?php $invalid_class_name ?? "" ?>" name="username"  placeholder="Username"   required>
            <br><br>
            <label class="label">Email</label>
            <br><br>
            <input  type="email" id="em" class="textf" name="email"  placeholder="Email"   required>
            <br><br>
            <label  class="label">Subject</label>
            <br><br>
            <input type="text" id="ph" class="textf" name="Subject"  placeholder="Subject"   required>
            <br><br>
            <label  class="label">Write a message</label>
            <br><br>
            <textarea cols="100" rows="10" id="wm" class="textf" name="message" placeholder="Your message here....."  required></textarea>
            <br><br>
            <input type="submit" id="sub" name="sub" onclick="mFunction()">
            <hr>
            
           
    
    
    
    
    
    
    
    
      
     
     
     
     
     
     
          </div>
          </form>
          <!--contact us form end-->
          </div>
   <!--My code here(end)-->



   <!--Include website  footer-->
   <?php
   include_once("footer.php");
   ?>


 <!--Link external js files-->
 <script src="js/header.js"></script>


 </body>
</html>