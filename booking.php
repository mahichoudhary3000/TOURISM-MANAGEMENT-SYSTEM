<?php
$place = $_GET['place'];
$price = $_GET['price'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Tour</title>
<link rel="stylesheet" href="style.css">

<script>
function calculateTotal() {
    let price = document.getElementById("price").value;
    let members = document.getElementById("members").value;

    if (members == "" || members <= 0) {
        document.getElementById("total").value = "";
        return;
    }

    let total = price * members;
    document.getElementById("total").value = total;
}
</script>

</head>

<body>

<h2>Book Your Tour</h2>

<form action="payment.php" method="post">

Name :
<input type="text" name="name" required>

<br><br>

Mobile No. :
<input type="text" name="mobile" required>

<br><br>

Place :
<input type="text" name="place" value="<?php echo $place; ?>" readonly>

<br><br>

Price :
<input type="text" id="price" name="price" value="<?php echo $price; ?>" readonly>

<br><br>

Travel Date :
<input type="date" name="travel_date" required>

<br><br>

Members :
<input type="number" id="members" name="members" oninput="calculateTotal()" required>

<br><br>

Total Amount :
<input type="text" id="total" name="total" readonly>

<br><br>

<button type="submit">Confirm Booking</button>

</form>

</body>
</html>