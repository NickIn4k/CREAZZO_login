<?php
    session_start();

    if($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)){
        $conn = new mysqli("localhost", "root", "", "db_login");

        if($conn->connect_error){
            die("Connessione fallita: " . $conn->connect_error);
        }

        $nome = $_POST['username'];
        $pwd = $_POST['password'];

        // Prepared statement: controllo SOLO username (la password si verifica dopo)
        $stmt = $conn->prepare("SELECT username, pwd FROM accessi WHERE username = ?");
        $stmt->bind_param("s", $nome);
        $stmt->execute();
        $rslt = $stmt->get_result();

        if($row = $rslt->fetch_assoc()){
            // Controllo password hashata
            if(password_verify($pwd, $row['pwd'])){
                $_SESSION['username'] = $row['username'];

                $msg = "<p style='color:green'>Benvenuto " . htmlspecialchars($row['username']) . "!</p><br>
                        <button><a href='Application.php'>Entra nell'applicazione</a></button>";
            } else {
                $msg = "<p style='color:red'>Password errata.</p><br>
                        <button><a href='Login.php'>Riprova</a></button>";
            }
        } else {
            $msg = "<p style='color:red'>Username non esistente.</p><br>
                    <button><a href='Login.php'>Riprova</a></button>
                    <button><a href='Registrati.php'>Registrati</a></button>";
        }

        $stmt->close();
        $conn->close();
    }
?>

<!DOCTYPE html>
<html lang="it">
    <head>
        <title>Ciao</title>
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
            <h1>La pagina dice:</h1>
            <?php
                if(isset($msg))
                    echo $msg;
            ?>
        </main>

        <footer>
            <p>Progetto di Creazzo Nicola</p>
        </footer>
    </body>
</html>
