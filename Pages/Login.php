<?php
    session_start();

    if($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)){
        // Connessione al DB
        $conn = new mysqli("localhost", "root", "", "db_login");

        if($conn->connect_error){
            die("Connessione fallita: " . $conn->connect_error);
        }

        // Recupero dati dal form
        $nome = $_POST['username'];
        $pwd = $_POST['password'];

        // Crittografia password
        $pwd_hash = password_hash($pwd, PASSWORD_DEFAULT);

        // Prepared Statement
        $stmt = $conn->prepare("INSERT INTO accessi (username, pwd) VALUES (?, ?)");
        $stmt->bind_param("ss", $nome, $pwd_hash);

        // Esecuzione query
        if($stmt->execute()){
            $msg = "<p style='color:green'>Registrazione eseguita! Verifica l'account per la prima volta!</p><br>";
        } else {
            $msg = "<p style='color:red'>Registrazione non riuscita...</p>";
        }

        // Chiusura
        $stmt->close();
        $conn->close();
    }
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <title>Login</title>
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
            <h1>Login</h1>

            <?php
                if(isset($msg))
                    echo $msg;
            ?>

            <form action="Msg.php" method="post">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required><br><br>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required><br><br>

                <input type="submit">
                <input type="reset">
            </form>
        </main>

        <footer>
            <p>Progetto di Creazzo Nicola</p>
        </footer>
    </body>
</html>
