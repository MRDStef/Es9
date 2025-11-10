<?php
session_start();

if (!isset($_SESSION["utente"])) {
    header("Location: login.php");
    exit;
}

$utente = $_SESSION["utente"];

// Verifica se l'utente vuole eliminare il proprio account
if (isset($_POST['delete_account']) && $_POST['delete_account'] == 'yes') {
    // Elimina l'utente dalla sessione
    if (isset($_SESSION["users_extra"][$utente])) {
        unset($_SESSION["users_extra"][$utente]);
    }
    
    // Elimina la sessione e reindirizza al login
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
    <h2>Benvenuto, <?php echo htmlspecialchars($utente); ?>!</h2>

    <!-- Form per eliminare l'account -->
    <form method="post" action="">
        <input type="hidden" name="delete_account" value="yes">
        <input type="submit" value="Elimina il mio account" style="color: red; background-color: lightgray;">
    </form>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
