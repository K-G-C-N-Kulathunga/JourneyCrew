<?php
require("includes/auth.php");
$travelItemId = $_GET["id"];

$sql = "SELECT*FROM travel_item WHERE travel_item_id='$travelItemId'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$title = $row["title"];
$description = $row["description"];
$ageRange = $row["age_range"];
$duration = $row["duration"];
$language = $row["language"];
$startTime = $row["start_time"];
$maxPerGroup = $row["max_per_group"];
$thumbnail = $row["thumbnail"];
$whatIsInclude = $row["what_is_include"];
$whatIsNotInclude = $row["what_is_not_include"];
$whatToExpect = $row["what_to_expect"];
$depatureDetails = $row["depature_details"];
$returnDetails = $row["return_details"];
$accessibility = $row["accessibility"];
$additionalInformation = $row["additional_information"];

?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?php echo $title; ?> - JourneyCrew travel guide system</title>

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

   <style>
      *{
         font-family: arial;
         margin: 0;
         padding: 0;
      }

      table, td, th {
        border: 1px solid;
     }
     table{
      width: 500px;
      border-collapse: collapse;
   }

   td, th{
      text-align: center;
      padding: 10px;
   }

</style>


<!--My code here(start)-->


<div id="purchaseWindow" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.6); display: none;">
   <div style="width: 100%; height: 100%; overflow: auto;">
      <div style="width: 100%; min-height: 100%; display: flex; align-items: center; justify-content: center;">

       <div style="color: black; width: 700px; background: white; border-radius: 20px; border: 1px solid silver;">
         <div style="padding: 20px;">
            <div style="padding: 10px; text-align: center;">
               <h3>Purchase item</h3>
            </div>
            <div style="padding: 10px;">
               <label style="font-weight: bold; color: #3D89FF; font-size: 20px;">Select package: </label>

               <div style="padding: 10px;">

                  <?php
                  $sql = "SELECT*FROM package, travel_item_package WHERE package.package_id=travel_item_package.package_id AND travel_item_package.travel_item_id='$travelItemId'";
                  $result = $conn->query($sql);
                  while($row1 = $result->fetch_assoc()){
                     $packageId = $row1["package_id"];
                     $name = $row1["name"];
                     $desc = $row1["description"];
                     $currency = $row1["currency"];
                     $ap = $row1["adult_price"];
                     $cp = $row1["children_price"];
                     ?>


                     <div style="padding: 10px; border: 1px solid gray; display: flex; border-radius: 5px;">
                        <div style="min-width: 75px; max-width: 75px; display: flex; align-items: center; justify-content: center;">
                           <input oninput="onChangePackage('<?php echo $ap; ?>','<?php echo $cp; ?>','<?php echo $currency; ?>','<?php echo $packageId; ?>')" type="radio" name="package" style="cursor: pointer; width: 30px; height: 30px;">
                        </div>
                        <div>
                           <h4><?php echo $name; ?></h4>
                           <p style="margin: 0; padding: 0;"><?php echo $desc; ?></p><br>
                           <span style="font-size: 12px; padding: 5px; background: silver; border-radius: 4px;">
                              Adult - <?php echo $currency." ".$ap; ?>
                           </span>
                           <span style="margin-left: 10px; font-size: 12px; padding: 5px; background: silver; border-radius: 4px;">
                              Children - <?php echo $currency." ".$cp; ?>
                           </span>
                        </div>
                     </div>

                     <?php
                  }
                  ?>


               </div>

            </div>
            <div style="padding: 10px;">
               <label style="font-weight: bold; color: #3D89FF; font-size: 20px;">Package pricing: </label>
               <table style="margin-top: 20px;">
                  <tr style="border-bottom: 1px solid gray;">
                     <th>Type</th>
                     <th>Price</th>
                  </tr>
                  <tr>
                     <td>Adult</td>
                     <td id="adultPriceView">0</td> 
                  </tr>
                  <tr>
                     <td>Children</td>
                     <td id="childrenPriceView">0</td> 
                  </tr>
               </table>
               <br>
               <label style="font-weight: bold; color: #3D89FF; font-size: 20px; margin-top: 20px;">Enter your details: </label><br><br>
               <label>Number of adult: </label>
               <input oninput="changeCount()" type="number" value="0" id="adultCount"><br><br>
               <label>Number of children: </label>
               <input oninput="changeCount()" type="number" value="0" id="childrenCount"><br><br>

               <div style="padding: 20px; text-align: center; background: silver; border-radius: 20px;">
                  <h2>Total price</h2><br>
                  <h4 id="totalPriceView">0</h4>
               </div>

               <div style="padding: 20px; text-align: right;">
                  <button onclick="closePWindow()" style="width: 150px; height: 50px; color: silver; border: 2px solid silver; border-radius: 30px; outline: none; background: none; font-weight: bold; font-size: 18px; cursor: pointer;">Cancel</button>
                  <button onclick="payBtn()" style="width: 150px; height: 50px; color: white; border: none; border-radius: 30px; outline: none; background: #0064FF; font-weight: bold; font-size: 18px; cursor: pointer;">Pay</button>
               </div>

            </div>
         </div>
      </div>

   </div>
</div>
</div>

<div style="padding: 20px;">

   <div style="display: flex;">

      <div style="border-radius: 20px; width:600px; height: 450px; background: url('uploads/thumbnail/<?php echo $thumbnail; ?>'); background-repeat: no-repeat; background-size: cover; background-position: center;">
      </div>

      <div style="padding-left: 30px; padding-top: 30px; padding-bottom: 30px; padding-right: 10px; display: flex; flex-direction: column;">
         <h1><?php echo $title; ?></h1>
         <div style="display: flex; flex-wrap: wrap;">
            <?php
            $sql = "SELECT*FROM category, travel_item_category WHERE travel_item_category.travel_item_id='$travelItemId' AND travel_item_category.category_id=category.category_id";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
               $name = $row["name"];
               echo '<span style="margin: 10px; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; border-radius: 30px; background: #4D4D4D; color: white; font-size: 14px;">'.$name.'</span>';
            }
            ?>
         </div>

         <div style="padding: 10px; display: flex; align-items: center;">
            <i class="fa fa-calendar" style="font-size: 16px;"></i>
            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">Age range - <?php echo $ageRange; ?></span>
         </div>

         <div style="padding: 10px; display: flex; align-items: center;">
            <i class="fa fa-hourglass" style="font-size: 16px;"></i>
            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">Duration - <?php echo $duration; ?></span>
         </div>            

         <div style="padding: 10px; display: flex; align-items: center;">
            <i class="fa fa-language" style="font-size: 16px;"></i>
            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">Language - <?php echo $language; ?></span>
         </div>            

         <div style="padding: 10px; display: flex; align-items: center;">
            <i class="fa fa-clock-o" style="font-size: 16px;"></i>
            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">Start time - <?php echo $startTime; ?></span>
         </div>            

         <div style="padding: 10px; display: flex; align-items: center;">
            <i class="fa fa-group" style="font-size: 16px;"></i>
            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">Max per group- <?php echo $maxPerGroup; ?></span>
         </div>

         <button onclick="buy()" style="width: 200px; height: 50px; margin-top: 20px; border-radius: 50px; outline: none; background: #FF9700; border: none; font-size: 20px; color: white; cursor: pointer;">Buy</button>

      </div>

   </div>

   <div style="margin-top: 20px; padding: 20px; background: #282828; border-radius: 10px;">
      <h2>Description</h2>
      <p style="margin-top: 10px;"><?php echo $description; ?></p>
   </div>

   <div style="margin-top: 20px; padding: 20px; background: #282828; border-radius: 10px;">
      <h2>Image Gallery</h2>
      <div class="imageGallery" style="padding: 10px; display: flex; flex-direction: row; flex-wrap: nowrap; overflow-x: scroll;">
         <?php
         $sql = "SELECT*FROM travel_item_photo WHERE travel_item_id='$travelItemId'";
         $result = $conn->query($sql);
         while($row = $result->fetch_assoc()){
            $photoUrl = $row["photo"];
            ?>

            <div style="margin: 10px; border-radius: 10px; max-width: 400px; min-width: 400px; height: 250px; background: url('uploads/images/<?php echo $photoUrl; ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">

            </div>

            <?php
         }
         ?>
      </div>
   </div>


   <div style="margin-top: 20px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>What is include</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $whatIsInclude; ?></p>
   </div>

   <div style="margin-top: 5px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>What is not include</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $whatIsNotInclude; ?></p>
   </div>

   <div style="margin-top: 5px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>What to expect</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $whatToExpect; ?></p>
   </div>

   <div style="margin-top: 5px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>Depature details</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $depatureDetails; ?></p>
   </div>

   <div style="margin-top: 5px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>Return details</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $returnDetails; ?></p>
   </div>           

   <div style="margin-top: 5px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>Accessibility</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $accessibility; ?></p>
   </div>  

   <div style="margin-top: 5px; padding: 10px; border: 1px solid gray; border-radius: 5px;">
      <h4>Additional information</h4>
      <p style="padding: 10px; font-size: 12px; color: silver;"><?php echo $additionalInformation; ?></p>
   </div>        


   <div style="margin-top: 20px; padding: 20px; background: #282828; border-radius: 10px;">
      <h2>Itinerary</h2>
      <div class="imageGallery" style="padding: 10px; display: flex; flex-direction: column;">
         <?php
         $sql = "SELECT*FROM travel_item_itinerary WHERE travel_item_id='$travelItemId' ORDER by flow_order ASC";
         $result = $conn->query($sql);
         while($row = $result->fetch_assoc()){
            $title = $row["title"];
            $subTitle = $row["sub_title"];
            $description = $row["description"];
            $flowOrder = $row["flow_order"];
            ?>

            <div style="display: flex; flex-direction: column; margin: 10px; padding: 10px; border-radius: 15px; background: #030303;">
               <div style="display: flex;">
                  <div style="display: flex; align-items: center; justify-content: center; width: 75px; height: 75px; background: #2175FF; border-radius: 100%;">
                     <span style="font-size: 35px; color: white;"><?php echo $flowOrder; ?></span>
                  </div>
                  <div style="padding-left: 20px; display: flex; justify-content: center; flex-direction: column;">
                     <h4><?php echo $title; ?></h4>
                     <h6 style="color: gray;"><?php echo $subTitle; ?></h4>
                     </div>
                  </div>
                  <h4 style="padding: 10px; color: gray; font-size: 13px;">
                     <?php echo $description; ?>
                  </h4>
               </div>

               <?php
            }
            ?>
         </div>
      </div>

   </div>


   <script>

      var adultPrice = 0;
      var childrenPrice = 0;
      var packageId = "";
      var currency = "";
      var purchaseWindow = document.getElementById('purchaseWindow');
      var adultCount = document.getElementById('adultCount');
      var childrenCount = document.getElementById('childrenCount');
      var totalPriceView = document.getElementById('totalPriceView');
      var adultPriceView = document.getElementById('adultPriceView');
      var childrenPriceView = document.getElementById('childrenPriceView');

      function buy(){
         purchaseWindow.style.display = "flex";
      }

      function closePWindow(){
         purchaseWindow.style.display = "none";
      }

      function changeCount(){
         var adultTotal = adultCount.value * adultPrice;
         var childrenTotal = childrenCount.value * childrenPrice;
         var total = adultTotal + childrenTotal;
         totalPriceView.innerHTML = currency+" "+total;
      }

      function onChangePackage(x,y,z,a){
         adultPrice = x;
         childrenPrice = y;
         currency = z;
         packageId = a;
         adultPriceView.innerHTML = z+" "+x;
         childrenPriceView.innerHTML = z+" "+y;
         adultCount.value = "1";
         adultCount.oninput();
      }

      function payBtn(){

         if(packageId == "" || adultCount.value <= 0 || adultCount.value == ""){
            return;
         }

         var form = document.createElement("form");
         form.action = "payment.php";
         form.method = "post";

         var inputData1 = document.createElement("input");
         inputData1.type = "hidden";
         inputData1.name = "package_id";
         inputData1.value = packageId;

         form.appendChild(inputData1);

         var inputData2 = document.createElement("input");
         inputData2.type = "hidden";
         inputData2.name = "adult_count";
         inputData2.value = adultCount.value;

         form.appendChild(inputData2);

         var inputData3 = document.createElement("input");
         inputData3.type = "hidden";
         inputData3.name = "children_count";
         inputData3.value = childrenCount.value;

         form.appendChild(inputData3);


         var inputData4 = document.createElement("input");
         inputData4.type = "hidden";
         inputData4.name = "travel_item_id";
         inputData4.value = '<?php echo $travelItemId; ?>';

         form.appendChild(inputData4);

         document.body.appendChild(form);
         form.submit();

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