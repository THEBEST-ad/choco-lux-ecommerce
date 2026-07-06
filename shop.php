<?php
include("config.php");

$sql = "SELECT * FROM products";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Shop - CHOCO LUXE</title>

    <link
    rel="stylesheet"
    href="shopp.css">
</head>

<body>

<!-- HEADER -->

<header>

    <h2>CHOCO LUXE</h2>

    <nav>

        <ul>

            <li>
                <a href="home.php">
                    home
                </a>
            </li>

            <li>
                <a href="shop.php">
                    shop
                </a>
            </li>

            <li>
                <a href="contact.php">
                    contact
                </a>
            </li>

            <li>
                <a href="cart.php">
                    cart
                </a>
            </li>

        </ul>

    </nav>

</header>



<section id="first">

    <div>

        <svg
        xmlns="http://www.w3.org/2000/svg"
        width="36"
        height="36"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1"
        stroke-linecap="round"
        stroke-linejoin="round">

            <path d="M12 7v14"/>

            <path
            d="M20 11v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8"/>

            <path
            d="M7.5 7a1 1 0 0 1 0-5A4.8 8 0 0 1 12 7a4.8 8 0 0 1 4.5-5 1 1 0 0 1 0 5"/>

            <rect
            x="3"
            y="7"
            width="18"
            height="4"
            rx="1"/>

        </svg>

    </div>

    <h1>
        our products
    </h1>

</section>


<section id="second">

    <ul>

        <li><a href="">all</a></li>

        <li><a href="">chocolate</a></li>

        <li><a href="">coco</a></li>

        <li><a href="">caramel</a></li>

        <li><a href="">energy balls</a></li>

    </ul>

</section>



<section class="third">

<?php
while($row = mysqli_fetch_assoc($result)){
?>

    <div class="card">

        <img
        src="uploads/<?php echo $row['image']; ?>"
        alt="">

        <h3>
            <?php echo $row['title']; ?>
        </h3>

        <p>
            <?php echo $row['description']; ?>
        </p>

        <h3>
            <?php echo $row['price']; ?> MAD
        </h3>

        <a
        href="productpage.php?id=<?php echo $row['id']; ?>">

            <button type="submit">
                Add to cart
            </button>
            
        </a>
    

    </div>

<?php
}
?>

</section>

</body>
</html>