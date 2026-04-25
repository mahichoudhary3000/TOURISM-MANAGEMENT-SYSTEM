<?php

include "db.php";

$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>All Tour Bookings</h2>

<table class="booking-table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Mobile</th>
<th>Place</th>
<th>Price</th>
<th>Travel Date</th>
<th>Members</th>
<th>Total</th>
<th>Payment Method</th> <!-- ✅ added -->
</tr>

<?php

while($row = $result->fetch_assoc())
{
echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['mobile']."</td>";
echo "<td>".$row['place']."</td>";
echo "<td>".$row['price']."</td>";
echo "<td>".$row['travel_date']."</td>";
echo "<td>".$row['members']."</td>";
echo "<td>".$row['total']."</td>";
echo "<td>".$row['payment_method']."</td>"; // ✅ added

echo "</tr>";
}

?>

</table>

</body>
</html>