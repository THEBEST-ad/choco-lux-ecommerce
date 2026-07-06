<?php
session_start();

include("config.php");



if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}



if(isset($_GET['remove'])){

    $remove_id = $_GET['remove'];

    foreach($_SESSION['cart'] as $key => $value){

        if($value == $remove_id){

            unset($_SESSION['cart'][$key]);
        }
    }

    $_SESSION['cart'] = array_values($_SESSION['cart']);
}



$total = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>
        Cart - CHOCO LUXE
    </title>

    <link
    rel="stylesheet"
    href="cart.css">

</head>

<body>



<header>

    <h1>
        CHOCO LUXE
    </h1>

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

                <a href="delivery.php">
                    Checkout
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

</header>



<div id="container">

<section>

    <h1>
        Shopping Cart
    </h1>

<?php
if(count($_SESSION['cart']) > 0){

foreach($_SESSION['cart'] as $id){

$sql = "SELECT * FROM products WHERE id='$id'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

$total += $row['price'];
?>

    <div class="product">

        <img
        src="uploads/<?php echo $row['image']; ?>"
        alt="">

        <div id="description">

            <h3>

                <?php echo $row['title']; ?>

            </h3>

            <p>

                <?php echo $row['description']; ?>

            </p>

            <h4>

                <?php echo $row['price']; ?> MAD

            </h4>

            <a
            href="cart.php?remove=<?php echo $row['id']; ?>">

                <button id="button">

                    Remove

                </button>

            </a>

        </div>

    </div>

<?php
}
?>

    <div class="total">

        <h2>

            Total :
            <?php echo $total; ?> MAD

        </h2>

    </div>

    <a href="delivery.php">

        <button>

            Checkout

        </button>

    </a>

<?php
}else{
?>

    <h2>
        Cart is Empty
    </h2>

<?php
}
?>

</section>

</div>

</body>
</html>