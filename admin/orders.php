<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include "../backend/config.php"; ?>
<h2>Admin Orders</h2>

<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Address</th><th>Total</th><th>Date</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($res)) {
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['customer_name']}</td>
<td>{$row['address']}</td>
<td>₹{$row['total']}</td>
<td>{$row['created_at']}</td>
</tr>";
}
?>
</table>
