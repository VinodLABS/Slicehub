<?php
session_start();

$item = [
  "id" => $_POST['id'],
  "name" => $_POST['name'],
  "price" => $_POST['price'],
  "qty" => 1
];

$_SESSION['cart'][] = $item;

header("Location: ../checkout.php");
