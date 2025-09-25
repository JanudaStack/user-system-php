<?php
session_start();

session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>

   <style>
      * {
         font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
      }

      p {
         font-size: 1.5rem;
         text-align: center;
      }

      a {
         font-size: 1.2rem;
         text-decoration: none;
         background-color: #007bff;
         color: white;
         border: none;
         cursor: pointer;
         border-radius: .2rem;
         padding: .8rem;
         transition: background-color .3s ease;
         text-align: center;
         display: block;
         width: 120px;
         margin: 1rem auto;
      }

      a:hover {
         background-color: #0265ceff;
      }

      a:active {
         background-color: #004494;
      }
   </style>
</head>

<body>
   <p>You have been logged out!</p>
   <a href="login.php">Log In</a>
</body>

</html>