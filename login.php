<?php
session_start();
include("config.php");


if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['user'] = $email;

        header("location: home.php");

    }else{

        $error = "Email or Password Incorrect";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">

  <meta
  name="viewport"
  content="width=device-width, initial-scale=1.0">

  <title>Login - CHOCO LUXE</title>

  <link rel="stylesheet" href="login.css">

</head>

<body>


<section class="login-container">

  

    <div class="logo">

      <h1>CHOCO LUXE</h1>

    </div>

    <hr>

  

    <div class="welcome">

      <h2> Welcome Back</h2>

      <p>
        Connectez-vous à votre compte
      </p>

    </div>

    <hr>


<?php
if(isset($error)){
?>

    <p class="error">

        <?php
        echo $error;
        ?>

    </p>

<?php
}
?>

   

    <form action="" method="post">

    

      <label>
        Email
      </label>

      <br>

      <input
      type="email"
      name="email"
      placeholder="Enter your email"
      required>

      <br><br>

     

      <label>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check-icon lucide-shield-check"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg> Password
      </label>

      <br>

      <input
      type="password"
      name="password"
      placeholder="Enter your password"
      required>

      <br><br>

     

      <div class="options">

        <div>

          <input
          type="checkbox"
          id="remember">

          <label for="remember">

            Remember Me

          </label>

        </div>

        <a href="#">
          Forgot Password ?
        </a>

      </div>

      <br>

     

      <button
      type="submit"
      name="login">

        Login

      </button>

    </form>

    <hr>

   

    <div class="signup-link">

      <p>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> New Customer ?
      </p>

      <a href="singup.php">

        <button>

          Create Account

        </button>

      </a>

    </div>

    <hr>

    

    <div class="guest">

      <a href="home.php">

        <button>

          Continue as Guest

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