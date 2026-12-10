<?php

$rätt_lösenord = "ABC123_"; //Detta är det rätta lösenordet


session_start();

$namn = "";




if(isset($_SESSION["logged_in"])){
           $namn = $_SESSION["name"];
           echo "Välkommen $namn"; //Om användaren redan är inloggad eller loggar in så kommer detta meddelande att visas
} else {

       $namn = $_GET["name"]; //Assosiative array. //Nykeln är name. //Värdet är det som användaren skriver in i URL:en
       $inmatat_lösenord = $_GET["password"]; // Assosiative array. //Nykeln är password. //Värdet är det som användaren skriver in i URL:en
  if(isset($_GET["password"])){

      if($inmatat_lösenord == $rätt_lösenord) { //Logga in användaren
            $_SESSION["logged_in"] = true;
            $_SESSION["name"] = $namn; //Spara användarens namn i sessionen
        } else { 
            echo "Fel lösenord"; //Om användaren skriver in fel lösenord så kommer detta meddelande att visas
        }
      }else {
            echo "Vänligen skriv ditt lösenord"; //Om användaren inte skriver in något lösenord så kommer det meddelandet att visas
    }
}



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