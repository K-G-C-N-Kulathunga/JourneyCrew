function showPaymentDetails(paymentMethod) {
  var paymentDetails = document.getElementsByClassName('payment-details');
  for (var i = 0; i < paymentDetails.length; i++) {
    paymentDetails[i].style.display = 'none';
  }


  var selectedDetails = document.getElementById(paymentMethod + 'Details');
  selectedDetails.style.display = 'block';
}


function goBack() {
  window.history.back();
}

