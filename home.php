<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>

   <style>
      * {
         font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
      }

      h2,
      p {
         text-align: center;
      }

      a {
         color: white;
         display: block;
         width: 120px;
         margin: 20px auto;
         text-align: center;
         padding: 10px;
         border-radius: .2rem;
         background-color: #ff0000ff;
         text-decoration: none;
         transition: background-color .3s ease
      }

      a:active {
         background-color: #dc0000ff;
      }
   </style>
</head>

<body>
   <?php if (isset($_SESSION['logged_in']) && ($_SESSION['logged_in']) == true): ?>
      <h2>Welcome,&nbsp;<?php echo htmlspecialchars($_SESSION['user']); ?>! 👤</h2>
      <a href="profile.php">Go to Profile</a>
      <p>You are successfully logged in.</p>
      <a href="logout.php">Log Out</a>
   <?php else: ?>
      <p>You need to login first!</p>
      <a href="login.php">Go to Login</a>
   <?php endif; ?>
</body>

</html>