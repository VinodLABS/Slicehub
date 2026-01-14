<?php
include "config.php";

$name = $_POST['name'];
$address = $_POST['address'];
$items = $_POST['items'];
$total = $_POST['total'];

mysqli_query($conn, "INSERT INTO orders (customer_name,address,items,total)
VALUES ('$name','$address','$items','$total')");

header("Location: ../success.php");
