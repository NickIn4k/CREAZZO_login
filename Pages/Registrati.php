<!DOCTYPE html>
<html lang="it">
    <head>
        <title>Sign up</title>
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
            <h1>Sing up</h1>
            <form action="Login.php" method="post">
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