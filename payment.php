<?php

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$place = $_POST['place'];
$price = $_POST['price'];
$travel_date = $_POST['travel_date'];
$members = $_POST['members'];

$total = $price * $members;

?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Page</title>
<link rel="stylesheet" href="style.css">

<script>
function showOption(type) {

    let cardBox = document.getElementById("cardBox");
    let upiBox = document.getElementById("upiBox");
    let codBox = document.getElementById("codBox");

    cardBox.style.display = "none";
    upiBox.style.display = "none";
    codBox.style.display = "none";

    // Remove required from all inputs first
    let inputs = document.querySelectorAll("#cardBox input, #upiBox input");
    inputs.forEach(input => input.removeAttribute("required"));

    if(type === "CARD") {
        cardBox.style.display = "block";
        cardBox.querySelectorAll("input").forEach(input => input.setAttribute("required", "true"));
    }
    else if(type === "UPI") {
        upiBox.style.display = "block";
    
        // ONLY transaction id required
        document.querySelector("input[name='transaction_id']").setAttribute("required", "true");
    }
    else if(type === "COD") {
        codBox.style.display = "block";
    }

    document.getElementById("payment_method").value = type;
}
</script>
</head>

<body>

<h2>~Payment Details~</h2>

<div class="package">

<p><strong>Name:</strong> <?php echo $name; ?></p>
<p><strong>Place:</strong> <?php echo $place; ?></p>
<p><strong>Members:</strong> <?php echo $members; ?></p>
<p><strong>Total Amount:</strong> ₹<?php echo $total; ?></p>

</div>

<h3>Select Payment Method : </h3>

<form action="save_booking.php" method="post">

<input type="hidden" name="payment_method" id="payment_method">

<!-- Hidden booking data -->
<input type="hidden" name="name" value="<?php echo $name; ?>">
<input type="hidden" name="mobile" value="<?php echo $mobile; ?>">
<input type="hidden" name="place" value="<?php echo $place; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">
<input type="hidden" name="travel_date" value="<?php echo $travel_date; ?>">
<input type="hidden" name="members" value="<?php echo $members; ?>">

<!-- Payment Options -->
<input type="radio" id="CARD" name="payment" value="CARD" onclick="showOption('CARD')">
<label for="CARD">Card Payment</label>

<input type="radio" id="UPI" name="payment" value="UPI" onclick="showOption('UPI')">
<label for="UPI">UPI Payment</label>

<input type="radio" id="COD" name="payment" value="COD" onclick="showOption('COD')">
<label for="COD">Cash on Delivery</label>
<br><br>

<!-- Card Section -->
<div id="cardBox" style="display:none;">
    <br>
    Card Holder Name :
    <input type="text" placeholder="Enter Card Holder Name" required><br><br>

    Card Number :
    <input type="text" placeholder="Enter Card Number" required><br><br>

    Expiry Date :
    <input type="month" required><br><br>

    CVV/CVC :
    <input type="password" required><br><br>

    OTP/PIN :
    <input type="password" required><br><br>
</div>

<!-- UPI Section -->
<div id="upiBox" style="display:none;">
    UPI/BHIM ID :
    <input type="text" name="upi_id" placeholder="  Example1421@upi"><br><br>

    OR <br><br> Scan this QR & Pay (Demo)<br><br>
    <img src="5.jpeg" alt="QR Code">
    <br><br>

    Transaction ID :
    <input type="text" name="transaction_id" placeholder="Enter Transaction ID">

    <br><br>
</div>

<!-- COD Section -->
<div id="codBox" style="display:none;">
    <h4>Pay at the time of travel (Cash / Card/ UPI).</h4>
</div>

<button type="submit"> Verify & Pay ₹<?php echo $total ; ?></button>

</form>
</body>
</html>