<?php
include_once("includes/auth.php");
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Search - JourneyCrew travel guide system</title>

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


   <div style="width: 100%; display: flex; flex-direction: column; height: auto; padding-top: 50px; padding-bottom: 50px; align-items: center;">
   	<img src="images/blue_check.png" style="width: 200px;">
   	<h2 style="color: white;">Payment succesfull and enjoy your travel!!!</h2>

   	<a href="index.php">
   		<button style="width: 200px; height: 50px; background: #00FF46; border: none; cursor: pointer; border-radius: 6px; color: white; font-size: 20px; font-weight: bold;">Home</button>
   	</a>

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