<?php

include "db.php";

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$place = $_POST['place'];
$price = $_POST['price'];
$travel_date = $_POST['travel_date'];
$members = $_POST['members'];
$payment = $_POST['payment_method'];
$transaction_id = $_POST['transaction_id'];
$payment = $_POST['payment_method'];

$total = $price * $members;

$sql = "INSERT INTO bookings
(name, mobile, place, price, travel_date, members, total, payment_method)
VALUES
('$name', '$mobile', '$place', '$price', '$travel_date', '$members', '$total', '$payment')";
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Status</title>
<link rel="stylesheet" href="success.css">
</head>

<body>

<div class="success-box">

<?php
if($conn->query($sql)==TRUE)
{
    echo "<h1>✅ Booking Successful!</h1>";
    echo "<p>Your trip to <b>$place</b> has been booked.</p>";

    echo "<div class='details'>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Mobile:</strong> $mobile</p>
            <p><strong>Travel Date:</strong> $travel_date</p>
            <p><strong>Members:</strong> $members</p>
            <p><strong>Total Price:</strong> ₹$total</p>
          </div>";

    if(!empty($transaction_id)) {
    echo "<p><strong>Transaction ID:</strong> $transaction_id</p>";
}

    echo "<a href='index.html' class='btn'>Back To Home</a>";
}
else
{
    echo "<h1>❌ Booking Failed</h1>";
    echo "<p>Something went wrong.</p>";
}
?>

</div>

</body>
</html>