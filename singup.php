<?php
include("config.php");

if(isset($_POST['signup'])){

    $name = $_POST['name'];

    $email = $_POST['email'];

    $phone = $_POST['phone'];

    $password = $_POST['password'];

    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password){

        echo "Passwords do not match";

    }else{

        $sql = "INSERT INTO users(name,email,phone,password)

        VALUES('$name','$email','$phone','$password')";

        mysqli_query($conn,$sql);

        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - CHOCO LUXE</title>

  <link rel="stylesheet" href="singup.css">
</head>

<body>

 

  <section class="signup-container">

  

    <div class="logo">

      <h1>CHOCO LUXE</h1>

    </div>

    <hr>

   

    <div class="welcome">

      <h2>Create Your Account</h2>

      <p>Rejoignez l’univers CHOCO LUXE</p>

    </div>

    <hr>

    

    <form action="" method="post">

      

      <label> Full Name</label><br>

      <input
      type="text"
      name="name"
      placeholder="Enter your full name"
      required>

      <br><br>

     

      <label> Email</label><br>

      <input
      type="email"
      name="email"
      placeholder="Enter your email"
      required>

      <br><br>

   

      <label> Phone Number</label><br>

      <input
      type="text"
      name="phone"
      placeholder="Enter your phone number"
      required>

      <br><br>

     

      <label> Password</label><br>

      <input
      type="password"
      name="password"
      placeholder="Enter your password"
      required>

      <br><br>

     

      <label> Confirm Password</label><br>

      <input
      type="password"
      name="confirm_password"
      placeholder="Confirm your password"
      required>

      <br><br>

      

      <div class="terms">

        <input type="checkbox" required>

        <label>
          Accept Terms & Conditions
        </label>

      </div>

      <br>

     

      <button type="submit" name="signup">

        Create Account

      </button>

    </form>

    <hr>

  

    <div class="login-link">

      <p>Already Have an Account ?</p>

      <a href="login.php">

        <button>

          Login

        </button>

      </a>

    </div>

  </section>



  <footer>

    <p>
      © 2026 CHOCO LUXE - All Rights Reserved
    </p>

  </footer>

</body>
</html>