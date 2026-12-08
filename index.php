 <?php
 session_start();

 if (isset($_POST["create"])) {
     $username = $_POST["username"];
     $password = $_POST["password"];

     if ($username != "" && $password != "") {
         $_SESSION["username"] = $username;
         $_SESSION["password"] = $password;
         echo "<p>Användaren är skapad.</p>";
     }
 }

 if (isset($_POST["login"])) {
     $username = $_POST["username"];
     $password = $_POST["password"];

     if (isset($_SESSION["username"]) && isset($_SESSION["password"])) {
         if (
             $username == $_SESSION["username"] &&
             $password == $_SESSION["password"]
         ) {
             echo "<h1>Välkommen</h1>";
             exit;
         }
     }

     echo "<p>Fel användarnamn eller lösenord.</p>";
 }
 ?>
 <!DOCTYPE html>
 <html lang="sv">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Webbserver[LOKALT]</title>
 </head>
 <body>
 <?php if (!isset($_SESSION["username"])): ?>
     <h1>Skapa användare</h1>

     <form method="POST">
         <input type="text" name="username" placeholder="Användarnamn" required>
         <input type="password" name="password" placeholder="Lösenord" required>
         <button type="submit" name="create">Skapa användare</button>
     </form>
 <?php else: ?>
     <h1>Logga in</h1>

     <form method="POST">
         <input type="text" name="username" placeholder="Användarnamn" required>
         <input type="password" name="password" placeholder="Lösenord" required>
         <button type="submit" name="login">Logga in</button>
     </form>
 <?php endif; ?>
 </body>
 </html>