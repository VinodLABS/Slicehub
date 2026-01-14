<?php
$pizzas = [
  ["id"=>1,"name"=>"Neon Margherita","price"=>299,"img"=>"pizza1.jpg"],
  ["id"=>2,"name"=>"Cyber Pepperoni","price"=>399,"img"=>"pizza2.jpg"],
  ["id"=>3,"name"=>"Quantum BBQ","price"=>449,"img"=>"pizza3.jpg"]
];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Menu | SliceHub</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'index.php'; ?>

<section class="menu-section">
  <h2>🔥 Popular Pizzas</h2>

  <div class="pizza-grid">
    <?php foreach($pizzas as $pizza): ?>
      <div class="pizza-card">
        <img src="assets/images/<?php echo $pizza['img']; ?>">
        <h3><?php echo $pizza['name']; ?></h3>
        <p>₹<?php echo $pizza['price']; ?></p>

        <form method="post" action="backend/add_to_cart.php">
          <input type="hidden" name="id" value="<?php echo $pizza['id']; ?>">
          <input type="hidden" name="name" value="<?php echo $pizza['name']; ?>">
          <input type="hidden" name="price" value="<?php echo $pizza['price']; ?>">
          <button class="btn">Add to Cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>

</body>
</html>
