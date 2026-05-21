<?php
// 1. Inizializziamo la sessione per poterla chiudere
session_start();

// 2. Rimuoviamo tutte le variabili di sessione (id_utente, nickname, ecc.)
session_unset();

// 3. Distruggiamo definitivamente la sessione sul server
session_destroy();

// 4. Rimandiamo l'utente alla home del sito (index.php)
header("Location: index.php");
exit();
?>