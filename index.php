 <?php

$username = $_POST["username"];
$password = $_POST["password"];

$password = password_hash($password, PASSWORD_DEFAULT);
echo $username;
echo $password;
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webbserver[LOKALT]</title>
 </head>
 <body>
<form method="POST"> 
  <input type="text" name="username" placeholder="Användarnamn">
<input type="password" placeholder="Lösenord">
<button type="submit">Logga in</button>
</form>

 </body>
 </html>