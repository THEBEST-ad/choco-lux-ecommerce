<?php
include("config.php");



if(isset($_POST['add_product'])){

    $title = $_POST['title'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $category = $_POST['category'];

    $image = $_FILES['image']['name'];

    $tmp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp_name, "uploads/".$image);

    $sql = "INSERT INTO products(title,description,price,category,image)

    VALUES('$title','$description','$price','$category','$image')";

    mysqli_query($conn,$sql);
}



$sql = "SELECT * FROM products";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Panel - CHOCO LUXE</title>

<link
rel="stylesheet"
href="gerie.css">

</head>

<body>



<header>

    <div class="logo">

        <h1>CHOCO LUXE</h1>

    </div>

    <nav>

        <ul>

            <li>
                <a href="">
                    Admin Panel
                </a>
            </li>

            <li>
                <a href="logout.php">
                    Logout
                </a>
            </li>

        </ul>

    </nav>

</header>

<hr>



<section class="add-product">

    <h2>
        ➕ Add Product
    </h2>

    <form
    action=""
    method="post"
    enctype="multipart/form-data">

       

        <label>
            Title
        </label>

        <br>

        <input
        type="text"
        name="title"
        placeholder="Product Title"
        required>

        <br><br>

        

        <label>
            Description
        </label>

        <br>

        <textarea
        name="description"
        placeholder="Product Description"
        required>
        </textarea>

        <br><br>

        <!-- adam driouich -->

        <label>
            Price
        </label>

        <br>

        <input
        type="number"
        name="price"
        placeholder="Price"
        required>

        <br><br>

        <!-- adam -->

        <label>
            Category
        </label>

        <br>

        <select
        name="category">

            <option>
                Chocolate
            </option>

            <option>
                Caramel
            </option>

            <option>
                Coco
            </option>

            <option>
                Energy Balls
            </option>

        </select>

        <br><br>

        <!-- THE BEST -->

        <label>
            Upload Image
        </label>

        <br>

        <input
        type="file"
        name="image"
        required>

        <br><br>

       

        <button
        type="submit"
        name="add_product">

            Add Product

        </button>

    </form>

</section>

<hr>



<section class="products-list">

    <h2>
        📋 Products List
    </h2>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

    <div class="product-item">

        <img
        src="uploads/<?php echo $row['image']; ?>"
        width="80">

        <p>

            <?php echo $row['title']; ?>

            -
            <?php echo $row['price']; ?> MAD

        </p>

        <div class="actions">

            <a
            href="edit.php?id=<?php echo $row['id']; ?>">

                <button>
                    Edit
                </button>

            </a>

            <a
            href="delete.php?id=<?php echo $row['id']; ?>">

                <button>
                    Delete
                </button>

            </a>

        </div>

    </div>

<?php
}
?>

</section>

<hr>



<footer>

    <p>
        © 2026 CHOCO LUXE - Admin Dashboard
    </p>

</footer>

</body>
</html>