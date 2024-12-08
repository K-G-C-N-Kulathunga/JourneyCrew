<?php
include_once("includes/auth.php");
?>


<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Welcome - JourneyCrew travel guide system</title>

   <!--Link external css files-->
   <link rel="stylesheet" type="text/css" href="css/main.css">
   <link rel="stylesheet" type="text/css" href="css/header.css">
   <link rel="stylesheet" type="text/css" href="css/footer.css">
   <link rel="stylesheet" type="text/css" href="css/homepage.css">

   <!--Link fa fa font icons-->
   <link rel="stylesheet" type="text/css" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">

</head>
<body>

   <style>
      *{
         text-decoration: none;
      }
   </style>


   <!--Include website header-->
   <?php
   include_once("header.php");
   ?>


   <!--open banner div-->
   <div id="banner">
      <div class="banner_img">
         <div class="banner_img_images banner_img_image1">
            <img class="banner_imges" src="images/HPimg/banner_img1.jpg"></img>
         </div>
         <div class="banner_img_images banner_img_image2">
            <img class="banner_imges" src="images/HPimg/banner_img2.jpg"></img>
         </div>
         <div class="banner_img_images banner_img_image3">
            <img class="banner_imges" src="images/HPimg/banner_img3.jpg"></img>
         </div>
         <div class="banner_img_images banner_img_image4">
            <img class="banner_imges" src="images/HPimg/banner_img4.jpg"></img>
         </div>
         <div class="banner_img_images banner_img_image5">
            <img class="banner_imges" src="images/HPimg/banner_img5.jpg"></img>
         </div>
      </div>
      
      <div class="banner_title">
         <h1 class="banner_title_text">Travel memories<br> you'll never forget</h1>

         <form method="GET" action="search.php" class="search-bar-container">
            <div class="search-bar">
               <div class="input-text search-bar-input-text">
                  <div class="input-text-text-field-container search-bar-input-text-text-field-container">
                     <input type="text" name="search" placeholder="Where are you going?">
                  </div>
               </div>
               <div class="search-bar-search-btn">
                  <img src="images/HPimg/search.png"></img>
                  <input type="submit" class="btn" name="search-btn" value="Search">
               </div>
            </div>
         </form>
         
      </div>
   </div>
   <!--close banner div-->


   <!--open desc1 div-->
   <div id="desc1">
      <h1 class="desc1_title">Join with us to experience the wonder of Sri Lanka</h1>
      <p class="desc1_text">Discover the Sri Lanka with JourneyCrew! Our private tours offer you a unique and<br> personalized experience in any destination.</p>
   </div>
   <!--close desc1 div-->


   <!--open Why_book_with_JourneyCrew div-->
   <div id="Why_book_with_JourneyCrew">
      <img class="Why_book_with_JourneyCrew_title_img" src="images/HPimg/white_logo.png"></img>
      <h1 class="Why_book_with_JourneyCrew_title">Why book with JourneyCrew?</h1>

      <div class="Why_book_with_JourneyCrew_ad ad1">
         <img class="Why_book_with_JourneyCrew_ad_img" src="images/HPimg/memorable.png"></img>
         <h2 class="Why_book_with_JourneyCrew_subtopic">Memorable experiences</h2>
         <p class="Why_book_with_JourneyCrew_ad_content">Browse and book tours and activities<br> so incredible, you’ll want to tell your<br> friends.</p>
      </div>

      <div class="Why_book_with_JourneyCrew_ad ad2">
         <img class="Why_book_with_JourneyCrew_ad_img" src="images/HPimg/magictool.png"></img>
         <h2 class="Why_book_with_JourneyCrew_subtopic">100% Customizable</h2>
         <p class="Why_book_with_JourneyCrew_ad_content">Let your local host tailor the tour <br>completely to your wishes.</p>
      </div>

      <div class="Why_book_with_JourneyCrew_ad ad3">
         <img class="Why_book_with_JourneyCrew_ad_img" src="images/HPimg/face.png"></img>
         <h2 class="Why_book_with_JourneyCrew_subtopic">Private guided tours</h2>
         <p class="Why_book_with_JourneyCrew_ad_content">No strangers on your tour. <br>It’s just you and your local host.</p>
      </div>

      <div class="Why_book_with_JourneyCrew_ad ad4">
         <img class="Why_book_with_JourneyCrew_ad_img" src="images/HPimg/support.png"></img>
         <h2 class="Why_book_with_JourneyCrew_subtopic">Award-winning support</h2>
         <p class="Why_book_with_JourneyCrew_ad_content">New price? New plan? No problem.<br> We’re here to help, 24/7.</p>
      </div>

   </div>
   <!--close Why_book_with_JourneyCrew div-->


   <!--open Top Destinations div-->
   <div id="top_destinations">
      <h1 class="top_destinations_title">Top Destinations</h1>
      <p class="top_destinations_text">Looking for your next great adventure? We can help. Here is a sampling of our most<br> popular destinations. Experience private tours with authentic local flavour.</p>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/ella.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Ella</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/kandalama.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Kandalama</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/sigiriya.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Sigiriya</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/mirissa.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Mirissa</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/kitulgala.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Kitulgala</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/pinnawala.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Pinnawala</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/arugam bay.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Arugam Bay</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/jaffna.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Jaffna</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/sri padaya.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Sri Padaya</label>
         </div>
      </div>

      <div class="top_destinations_ad">
         <img class="top_destinations_ad_img" src="images/HPimg/nuwara_eliya.jpg"></img>
         <div class="top_destinations_ad_img_text">
            <label>Nuwara Eliya</label>
         </div>
      </div>
   </div>
   <!--close Top Destinations div-->


   <div style="background-color: white; height: auto; font-family: Calibri; padding-top: 40px; padding-left: 7%; padding-right: 7%;">
      <h1 class="top_destinations_title">Travel items</h1>

      <div style="display: flex; flex-wrap: wrap; justify-content: center;">
         <?php
         $sql = "SELECT*FROM travel_item";
         $result = $conn->query($sql);
         while($row = $result->fetch_assoc()){
            $id = $row["travel_item_id"];
            $title = $row["title"];
            $thumbnailName = $row["thumbnail"];
            $description = $row["description"];
            ?>

            <a href="travel_item_view.php?id=<?php echo $id; ?>">

               <div style="padding: 20px;">
                  <div style="width: 340px; cursor: pointer; height: auto; border-radius: 10px; border: 1px solid silver;">
                     <div style="border-top-left-radius: 10px; border-top-right-radius: 10px; width: 100%; height: 200px; background: url('uploads/thumbnail/<?php echo $thumbnailName; ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">

                     </div>
                     <div style="padding: 10px;">
                        <label style="font-size: 24px; color: black; font-weight: bold;"><?php echo $title; ?></label><br>
                        <label style="font-size: 16px; color: black;"><?php echo substr($description, 0,100); ?></label>
                     </div>
                  </div>
               </div>

            </a>

            <?php
         }
         ?>
      </div>

   </div>


   <!--open description2 div-->
   <div id="desc2">
      <div class="desc2_text">
         <h1 class="desc2_title_with">With</h1>
         <h1 class="desc2_title_JourneyCrew">JourneyCrew</h1>
         <p class="desc2_smalltext">JourneyCrew we offer unique experiences with locals srilanka. We are a global community of locals and travelers who share a passion for travel and a desire to connect with each other. We are  committed to sustainable tourism.</p>
      </div>
      <div class="desc2_img">
         <img class="desc2_img_image" src="images/white_logo.png"></img>
      </div>
   </div>
   <!--close description2 div-->


   <!--open Find your perfect experience div-->
   <div id="find_your_perfect_experience">

      <div class="find_your_perfect_experience_title">
         Find your perfect experience
      </div>

      <div class="find_your_perfect_experience_title_2">
         Discover experience based on your interest
      </div>

      <div class="find_your_perfect_experience_ad">
         <div>
            <img class="find_your_perfect_experience_ad_img" src="images/HPimg/bike.png"></img>
         </div>
         <div>
            <div class="find_your_perfect_experience_ad_text_1">Active</div>
            <div class="find_your_perfect_experience_ad_text_2">Bike tour</div>
         </div>
      </div>
      <div class="find_your_perfect_experience_ad">
         <div>
            <img class="find_your_perfect_experience_ad_img" src="images/HPimg/moon.png"></img>
         </div>
         <div>
            <div class="find_your_perfect_experience_ad_text_1">Enchanting</div>
            <div class="find_your_perfect_experience_ad_text_2">Night tour</div>
         </div>
      </div>
      <div class="find_your_perfect_experience_ad">
         <div>
            <img class="find_your_perfect_experience_ad_img" src="images/HPimg/spoon.png"></img>
         </div>
         <div>
            <div class="find_your_perfect_experience_ad_text_1">Delicious</div>
            <div class="find_your_perfect_experience_ad_text_2">Food tours</div>
         </div>
      </div>
      <div class="find_your_perfect_experience_ad">
         <div>
            <img class="find_your_perfect_experience_ad_img" src="images/HPimg/walk.png"></img>
         </div>
         <div>
            <div class="find_your_perfect_experience_ad_text_1">Amazing</div>
            <div class="find_your_perfect_experience_ad_text_2">Walking tour</div>
         </div>
      </div>

      <div class="find_your_perfect_experience_ad_null"></div>

      <div class="find_your_perfect_experience_ad">
         <div>
            <img class="find_your_perfect_experience_ad_img" src="images/HPimg/map.png"></img>
         </div>
         <div>
            <div class="find_your_perfect_experience_ad_text_1">Gorgeous</div>
            <div class="find_your_perfect_experience_ad_text_2">Day trips</div>
         </div>
      </div>
      <div class="find_your_perfect_experience_ad">
         <div>
            <img class="find_your_perfect_experience_ad_img" src="images/HPimg/family.png"></img>
         </div>
         <div>
            <div class="find_your_perfect_experience_ad_text_1">Memories</div>
            <div class="find_your_perfect_experience_ad_text_2">With the family</div>
         </div>
      </div>

      <div class="find_your_perfect_experience_ad_null"></div>

   </div>
   <!--closed Find your perfect experience div-->


   <!--open Free Cancellation div-->
   <div id="free_cancellation">
      <h1 class="free_cancellation_title">Free cancellation</h1>
      <p class="free_cancellation_text">You'll receive a full refund if you cancel at least 24<br> hours in advance of most experiences.</p>
   </div>
   <!--close Free Cancellation div-->


   
   







   <!--Include website  footer-->
   <?php
   include_once("footer.php");
   ?>


   <!--Link external js files-->
   <script src="js/header.js"></script>


</body>
</html>