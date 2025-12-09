<?php
    session_start();
    if(!isset($_SESSION['username'])){
        header("Location: Login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="it">
    <head>
        <title>Application</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Style/Stile.css">
    </head>
    <body>
        <header>
            <nav>
                <fieldset>
                    <button><a href="../Home.html">Home</a></button>
                    <button><a href="Login.php">Login</a></button>
                    <button><a href="Registrati.php">Sign up</a></button>
                    <button><a href="Application.php">Applicazione</a></button>
                </fieldset>
            </nav>
        </header>
        <main>
            <h1>Ecco l'applicazione!!</h1>
        </main>
        <footer>
            <p>Progetto di Creazzo Nicola</p>
        </footer>
    </body>
</html>