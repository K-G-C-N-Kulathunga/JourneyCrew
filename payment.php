<!DOCTYPE html>
<html>
<head>
  <title>JourneyCrew Payment</title>

  <link rel="stylesheet" type="text/css" href="css/payment.css">
  <link rel="stylesheet" type="text/css" href="css/footer.css">

</head>
<body>

  <div class="container">

    <h1>JourneyCrew Payment</h1>
    <h2 id="h2">Payment Method <span id="min">choose your best payment method</samp></h2>

    <div class="payment-methods">
      <img src="image/visa1.png" alt="Visa/MasterCard" onclick="showPaymentDetails('visaMasterCard')" >
      <img src="image/PayPal.png" alt="PayPal" onclick="showPaymentDetails('paypal')" >
      <img src="image/ae.png" alt="American Express" onclick="showPaymentDetails('americanExpress')" >
    </div>

  

    <div id="visaMasterCardDetails" class="payment-details">
      <h2>Visa/MasterCard Details</h2>
        <form action="" method="post"  onsubmit="return">
        <input type="hidden" name="paymentMethod" value="visaMasterCard">
        <input type="text" class="cardNumber" name="cardNumber" placeholder="Card Number" >
        <label class="edLable">Expiration Date</label>
        <select class="selectM" name="exMonth" >
          <option value="01">01</option>
          <option value="02">02</option>
          <option value="03">03</option>
          <option value="04">04</option>
          <option value="05">05</option>
          <option value="06">06</option>
          <option value="07">07</option>
          <option value="08">08</option>
          <option value="09">09</option>
          <option value="10">10</option>
          <option value="11">11</option>
          <option value="12">12</option>
        </select>
        <select class="selectY" name="year" >
          <option value="2023">2023</option>
          <option value="2024">2024</option>
          <option value="2025">2025</option>
          <option value="2026">2026</option>
        </select><br><br> <br><br> 

        <input type="text" class="cName" name="cName" placeholder="Name on CArd" >
        <label class="cvvLable">CVV</label>
        <input type="text" class="cvv" name="cvv" >
        <img src="image/cvv.png" class="cvvImage"><br><br><br><br>
        <input type="text" class="fName" name="fName" placeholder="First Name" >
        <input type="text" class="lName" name="lName" placeholder="Last Name" ><br><br><br><br>
        <input type="country" class="country" name="country" placeholder="Country" >
        <input type="city" class="city" name="city" placeholder="city" >

        <input type="submit" id="sub2" value="Confirm Payment" name="vsasubmit">
      </form>
    </div>
    <div id="paypalDetails" class="payment-details">
      <h2>PayPal Details</h2>

      <form action="" method="post"  >
        <input type="hidden" name="paymentMethod" value="paypal">
        <input type="text" id="paypal" name="paypalEmail" placeholder="PayPal Email" ><br><br><br>
        <input type="text" class="fName" name="fName" placeholder="First Name" >
        <input type="text" name="lName" class="lName" placeholder="Last Mame" ><br><br><br><br>
        <input type="country" class="country" name="country" placeholder="Country" >
        <input type="city" class="city" name="city" placeholder="city" >

        <input type="submit" id="sub2" value="Confirm Payment" name="paypalsubmit">
      </form>
    </div>

    <div id="americanExpressDetails" class="payment-details">
      <h2>American Express Details</h2>
      <form action="" method="post" >
        <input type="hidden" name="paymentMethod" value="americanExpress">
        <input type="text" class="cardNumber" name="cardNumber" placeholder="Card Number">

        <label class="edLable">Expiration Date</label>
        <select class="selectM" name="exMonth" >
          <option value="01">01</option>
          <option value="02">02</option>
          <option value="03">03</option>
          <option value="04">04</option>
          <option value="05">05</option>
          <option value="06">06</option>
          <option value="07">07</option>
          <option value="08">08</option>
          <option value="09">09</option>
          <option value="10">10</option>
          <option value="11">11</option>
          <option value="12">12</option>
        </select>

        <select class="selectY" name="year" >
          <option value="2023">2023</option>
          <option value="2024">2024</option>
          <option value="2025">2025</option>
          <option value="2026">2026</option>
        </select> <br><br> <br><br>

        <input type="text" class="cName" name="cName" placeholder="Name on CArd" >
        <label class="cvvLable">CVV</label>
        <input type="text" class="cvv" name="cvv" >
        <img src="image/cvv.png" class="cvvImage"><br><br><br><br>
        <input type="text" class="fName" name="fName" placeholder="First Name" >
        <input type="text" class="lName" name="lName" placeholder="Last Name" ><br><br><br><br>
        <input type="country" class="country" name="country" placeholder="Country" >
        <input type="city" class="city" name="city" placeholder="city" >

        <input type="submit" id="sub2" value="Confirm Payment" name="axsubmit">
      </form>
      </div>

  </div>

  <?php
   include_once("footer.php");
  ?>

  <?php

    include 'db_connection.php';

    if (isset($_POST["vsasubmit"])) {

          $cardNumber = $_POST['cardNumber'];
          $nameoncard = $_POST['cName'];
          $yerae = $_POST['year'];
          $exmonth = $_POST['exMonth'];
          $cvv = $_POST['cvv'];
          $fName = $_POST['fName'];
          $lName = $_POST['lName'];
          $country = $_POST['country'];
          $city = $_POST['city'];

          $sql="INSERT INTO cardpayment(card_no,name_on_card,ex_mont,year,cvv,first_name,last_name,country,city) VALUES('$cardNumber','$nameoncard','$exmonth','$yerae','$cvv','$fName','$lName','$country','$city')"; 

            if($conn->query($sql)){
              echo "<script>location.href = 'success_purchase.php';</script>";
            }
            else{
              echo "Error inserted :".$conn->connect_error;
            }
    }
    else if (isset($_POST["paypalsubmit"])) {
          $paypalEmail = $_POST['paypalEmail'];
          $fName = $_POST['fName'];
          $lName = $_POST['lName'];
          $country = $_POST['country'];
          $city = $_POST['city'];

          $sql="INSERT INTO paypalayment(first_name,last_name,paypal_email,country,city) VALUES(' $fName', '$lName','$paypalEmail','$country', '$city')";

            if($conn->query($sql)){
              echo "<script>location.href = 'success_purchase.php';</script>";

            }else{
              echo "Error inserted :".$conn->connect_error;
            }

    }
    else if (isset($_POST["axsubmit"])){
          $cardNumber = $_POST['cardNumber'];
          $nameoncard = $_POST['cName'];
          $yerae = $_POST['year'];
          $exmonth = $_POST['exMonth'];;
          $cvv = $_POST['cvv'];
          $fName = $_POST['fName'];
          $lName = $_POST['lName'];
          $country = $_POST['country'];
          $city = $_POST['city'];

          $sql="INSERT INTO cpayment(card_no,name_on_card,ex_mont,year,cvv,first_name,last_name,country,city) VALUES('$cardNumber','$nameoncard','$exmonth','$yerae','$cvv','$fName','$lName','$country','$city')";

          if($conn->query($sql)){
              echo "<script>location.href = 'success_purchase.php';</script>";

          }else{
            echo "Error inserted :".$conn->connect_error;
          }
    }


  ?>




  <script src="js/payment.js"></script>
</body>
</html>