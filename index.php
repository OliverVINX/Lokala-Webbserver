<?php



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Local_Webbserver</title>
</head>
<body>

<?php if(!isset($_SESSION["Logged_in"])): ?>
     <form action="index.php" method="POST">
       <input type="text" name="username" placeholder="Användarnamn" >     
       <input type="password" name="password" placeholder="Lösenord">
       <button type="submit">Logga in</button>
     </form>
   <?php endif; ?>
</body>
</html>