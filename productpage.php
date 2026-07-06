<?php
session_start();

include("config.php");

/* CREATE CART */

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}



if(!isset($_GET['id'])){
    die("Product ID Missing");
}

$id = $_GET['id'];



$sql = "SELECT * FROM products WHERE id='$id'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);



if(!$row){
    die("Product Not Found");
}


if(isset($_POST['add_to_cart'])){

    $quantity = $_POST['quantity'];

    for($i = 0; $i < $quantity; $i++){
        $_SESSION['cart'][] = $id;
    }

    header("Location: cart.php");

    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>

        <?php echo $row['title']; ?>

    </title>

    <link
    rel="stylesheet"
    href="adam.css">

</head>

<body>



<header>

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

                <a href="cart.php">

                    Cart

                    <div id="count">

                        <?php
                        echo count($_SESSION['cart']);
                        ?>

                    </div>

                </a>

            </li>

        </ul>

    </nav>

    <h2>
        CHOCO LUXE
    </h2>

</header>



<div class="container">

    <div id="product">

        <div id="product-image">

            <img
            src="uploads/<?php echo $row['image']; ?>"
            alt="">

        </div>

    </div>

    <div class="description">

        <h1>

            <?php echo $row['title']; ?>

        </h1>

        <p>

            <?php echo $row['description']; ?>

        </p>

        <div class="payment">

            <h1 id="price">

                <?php echo $row['price']; ?> MAD

            </h1>

            <h3>
                In Stock
            </h3>

            <form method="post">

                <select name="quantity">

                    <option value="1">1</option>

                    <option value="2">2</option>

                    <option value="3">3</option>

                    <option value="4">4</option>

                    <option value="5">5</option>

                </select>

                <br><br>

                <button
                type="submit"
                name="add_to_cart">

                    Add to cart

                </button>

            </form>

            <br>

            <a href="cart.php">

                <button>

                    Buy now

                </button>

            </a>

        </div>

    </div>

</div>

</body>
</html>