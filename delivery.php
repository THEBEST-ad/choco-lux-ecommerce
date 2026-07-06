<?php
session_start();
include("config.php");

$total = 0;

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Checkout - CHOCO LUXE</title>
  <link rel="stylesheet" href="delivery.css">
</head>
<body>



  <header>

    <div class="logo">
      <h1>CHOCO LUXE</h1>
    </div>

    <nav>

      <ul>

        <li>
          <a href="home.php">
            Home
          </a>
        </li>

        <li>
          <a href="shop.php">
            Shop
          </a>
        </li>

        <li>
          <a href="contact.php">
            Contact
          </a>
        </li>

        <li>
          <a href="cart.php">
            Cart
          </a>
        </li>

      </ul>

    </nav>

  </header>

  <hr>

 

  <section>

    <h2>📦 Checkout</h2>

  </section>

  <hr>

  

  <section>

    <h3>👤 Customer Info</h3>

    <form action="save_order.php" method="post">

      <label>Full Name</label><br>

      <input
      type="text"
      name="fullname"
      placeholder="Your Name"
      required>

      <br><br>

      <label>Phone Number</label><br>

      <input
      type="text"
      name="phone"
      placeholder="Phone Number"
      required>

      <br><br>

      <label>Address</label><br>

      <input
      type="text"
      name="address"
      placeholder="Address"
      required>

      <br><br>

      <hr>

     

      <h3>🚚 Delivery</h3>

      <label>City</label><br>

      <input
      type="text"
      name="city"
      placeholder="City"
      required>

      <br><br>

      <label>Delivery Option</label><br>

      <select name="delivery">

        <option value="Standard Delivery">
          Standard Delivery
        </option>

        <option value="Express Delivery">
          Express Delivery
        </option>

      </select>

      <br><br>

      <hr>

      

      <h3>💳 Payment</h3>

      <input
      type="radio"
      name="payment"
      value="Cash on Delivery"
      checked>

      <label>
        Cash on Delivery
      </label>

      <br><br>

      <hr>

    

      <h3>🧾 Order Summary</h3>

      <div>

<?php

foreach($_SESSION['cart'] as $id){

    $sql = "SELECT * FROM products WHERE id = $id";

    $result = mysqli_query($conn,$sql);

    $row = mysqli_fetch_assoc($result);

    $total += $row['price'];

?>

        <div class="order-product">

          <p>

            <?php
            echo $row['title'];
            ?>

          </p>

          <p>

            <?php
            echo $row['price'];
            ?> MAD

          </p>

        </div>

        <hr>

<?php
}
?>

        <h4>

          Total Price :
          <?php echo $total; ?> MAD

        </h4>

      </div>

      <br>

      

      <button type="submit">

        Confirm Order

      </button>

    </form>

  </section>

  <hr>


  <footer>

    <p>
      © 2026 CHOCO LUXE - All Rights Reserved
    </p>

  </footer>

</body>
</html>