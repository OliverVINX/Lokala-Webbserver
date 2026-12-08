 <?php
 if ($_SERVER["REQUEST_METHOD"] === "POST") {
     $username = trim($_POST["username"] ?? "");
     $password = $_POST["password"] ?? "";

     if ($username === "admin" && $password === "hemligt") {
         echo "<h1>Välkommen</h1>";
         exit;
     }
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
     <form method="POST">
         <input type="text" name="username" placeholder="Användarnamn" required>
         <input type="password" name="password" placeholder="Lösenord" required>
         <button type="submit">Logga in</button>
     </form>
 </body>
 </html>