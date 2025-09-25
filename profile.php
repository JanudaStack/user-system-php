<?php
session_start();

if (isset($_SESSION['color'])) {
   $_SESSION['color'] = array();
}

if (isset($_POST['item'])) {
   $item = $_POST['item'];
   $_SESSION['color'][] = $item;
   echo "<p>Added '$item' to your color pallette!</p>";
}

echo "<h3>Your color pallette: </h3>";

if (empty($_SESSION['color'])) {
   echo "<p>Your color pallette is empty!</p>";
} else {
   echo "<ul>";
   foreach ($_SESSION['color'] as $item) {
      echo "<li>$item</li>";
   }
   echo "</ul>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profile</title>
</head>

<body>
   <form method="POST">
      <input type="hidden" name="item" value="Green">
      <button type="submit">Green</button>
   </form>

   <form method="POST">
      <input type="hidden" name="item" value="Orange">
      <button type="submit">Orange</button>
   </form>

   <form method="POST">
      <input type="hidden" name="item" value="Red">
      <button type="submit">Red</button>
   </form>

   <p><a href="clear_pallette.php">Clear Pallette</a></p>
</body>

</html>