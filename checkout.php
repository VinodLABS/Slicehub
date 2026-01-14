<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Checkout | SliceHub</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<section class="checkout">
  <h2>Your Cart</h2>

  <?php if(empty($_SESSION['cart'])): ?>
    <p>Cart is empty</p>
  <?php else: ?>

    <?php $total = 0; ?>
    <?php foreach($_SESSION['cart'] as $item): ?>
      <div class="cart-item">
        <?php echo $item['name']; ?> - ₹<?php echo $item['price']; ?>
        <?php $total += $item['price']; ?>
      </div>
    <?php endforeach; ?>

    <h3>Total: ₹<?php echo $total; ?></h3>

    <form action="backend/place_order.php" method="post">
      <button class="btn">Place Order</button>
    </form>

  <?php endif; ?>
</section>

</body>
</html>
