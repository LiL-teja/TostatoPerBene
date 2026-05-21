<?php
// Mostra errori per il debug (utile in sviluppo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('db_config.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nickname = mysqli_real_escape_string($conn, $_POST['nickname']);
    $password = $_POST['password']; // La password inserita nel form (testo semplice)

    // Cerchiamo l'utente per nickname
    $sql = "SELECT * FROM utente WHERE nickname = '$nickname'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $utente = mysqli_fetch_assoc($result);
        
        // MODIFICA CRITICA: Usiamo password_verify per confrontare
        // la password inserita con l'hash salvato nel database
        if (password_verify($password, $utente['password'])) {
            
            // Login riuscito: salviamo i dati in sessione
            $_SESSION['id_utente'] = $utente['id']; // Comodo averlo per i commenti
            $_SESSION['nickname'] = $utente['nickname'];
            $_SESSION['ruolo'] = $utente['ruolo']; // Utile per permessi admin
            $_SESSION['immagine'] = $utente['fotoprofilo']; // Nome colonna corretto
            
            header("Location: dashboard.php");
            exit();
        } else {
            // Password sbagliata
            header("Location: login.php?msg=wrong_pass");
            exit();
        }
    } else {
        // Utente non trovato
        header("Location: login.php?msg=user_not_found");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>