 <?php
 session_start();

 $error = "";

 if ($_SERVER["REQUEST_METHOD"] === "POST") {
     $username = trim($_POST["username"] ?? "");
     $password = $_POST["password"] ?? "";

     if (isset($_POST["register"])) {
         if ($username !== "" && $password !== "") {
             $_SESSION["registered_username"] = $username;
             $_SESSION["registered_password"] = password_hash($password, PASSWORD_DEFAULT);
         } else {
             $error = "Skriv både användarnamn och lösenord.";
         }
     }

     if (isset($_POST["login"])) {
         if (
             isset($_SESSION["registered_username"]) &&
             $username === $_SESSION["registered_username"] &&
             isset($_SESSION["registered_password"]) &&
             password_verify($password, $_SESSION["registered_password"])
         ) {
             header("Location: welcome.php");
             exit;
         }

         $error = "Fel användarnamn eller lösenord.";
     }
 }

 $hasRegisteredUser = isset($_SESSION["registered_username"]);
 ?>
 <!DOCTYPE html>
 <html lang="sv">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Webbserver[LOKALT]</title>
 </head>
 <body>
 <?php if (!$hasRegisteredUser): ?>
     <h1>Skapa användare</h1>

     <?php if ($error !== ""): ?>
         <p><?= htmlspecialchars($error) ?></p>
     <?php endif; ?>

     <form method="POST">
         <input type="text" name="username" placeholder="Användarnamn" required>
         <input type="password" name="password" placeholder="Lösenord" required>
         <button type="submit" name="register">Skapa användare</button>
     </form>
 <?php else: ?>
     <h1>Logga in</h1>

     <?php if ($error !== ""): ?>
         <p><?= htmlspecialchars($error) ?></p>
     <?php endif; ?>

     <form method="POST">
         <input type="text" name="username" placeholder="Användarnamn" required>
         <input type="password" name="password" placeholder="Lösenord" required>
         <button type="submit" name="login">Logga in</button>
     </form>
 <?php endif; ?>
 </body>
 </html>