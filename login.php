<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
   header("Location: home.php");
   exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $username = $_POST['username'];
   $password = $_POST['password'];

   if (!empty($username) && $password === 'secret') {
      $_SESSION['logged_in'] = true;
      $_SESSION['user'] = $username;

      header("Location: home.php");
      exit;
   } else {
      $error = "Invalid username or password!";
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login to Your Account</title>

   <style>
      * {
         font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
      }

      h2 {
         text-align: center;
      }

      .form-container {
         display: flex;
         justify-content: center;
      }

      form {
         width: 20%;
         padding: 2rem 3rem;
         border-radius: 1rem;
         background-color: #e1e1e1ff;
         display: flex;
         flex-direction: column;
      }

      input[type="text"],
      input[type="password"] {
         font-family: Arial, Helvetica, sans-serif;
         font-size: 1rem;
         width: 100%;
         padding: .5rem;
         margin: .5rem 0;
         border-radius: .2rem;
         border: 1px solid #ccc;
      }

      input[type="submit"] {
         font-size: 1rem;
         width: 106%;
         margin-top: 1rem;
         padding: .8rem;
         background-color: #007bff;
         color: white;
         border: none;
         cursor: pointer;
         border-radius: .2rem;
         transition: background-color .3s ease
      }

      input[type="submit"]:hover {
         background-color: #0056b3;
      }

      input[type="submit"]:active {
         background-color: #004494;
      }
   </style>
</head>

<body>
   <?php
   if (isset($error)) {
      echo "<p style='color:red;'>$error</p>";
   }
   ?>

   <h2>Welcome to User System</h2>

   <div class="form-container">
      <form action="login.php" method="post">
         <label for="username">Username:</label>
         <input type="text" id="username" name="username" required>

         <label for="passwrod">Password:</label>
         <input type="password" id="password" name="password" required>

         <input type="submit" value="Submit">
      </form>
   </div>

</body>

</html>