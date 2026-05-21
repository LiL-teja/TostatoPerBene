<?php
session_start();
require_once 'db_config.php';

// SICUREZZA: Solo admin
if (!isset($_SESSION['id_utente']) || $_SESSION['ruolo'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$messaggio = "";

// Gestione dell'invio del modulo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titolo = trim($_POST['titolo']);
    $contenuto = trim($_POST['contenuto']);
    $tag = trim($_POST['tag']);
    
    // Gestione Immagine
    $nome_img = "";
    if (isset($_FILES['immagine']) && $_FILES['immagine']['error'] == 0) {
        // Generiamo un nome unico per l'immagine per evitare sovrascritture
        $estensione = pathinfo($_FILES['immagine']['name'], PATHINFO_EXTENSION);
        $nome_img = uniqid('post_') . '.' . $estensione;
        $destinazione = 'img/upload/post/' . $nome_img;

        // Spostiamo il file caricato nella cartella di destinazione
        if (!move_uploaded_file($_FILES['immagine']['tmp_name'], $destinazione)) {
            $messaggio = "<p style='color: #dc3545; font-weight: bold;'>Errore nel caricamento dell'immagine.</p>";
        }
    } else {
        $messaggio = "<p style='color: #dc3545; font-weight: bold;'>Devi caricare un'immagine valida.</p>";
    }

    // Se non ci sono errori e i campi sono pieni, inseriamo nel database
    if (empty($messaggio) && !empty($titolo) && !empty($contenuto) && !empty($tag)) {
        
        /* NOTA: Assicurati che il nome della colonna della data nel tuo DB sia 'data'. 
           Se si chiama diversamente (es. 'dataCreazione'), modificalo nella query qui sotto. */
        $stmt = $conn->prepare("INSERT INTO post (titolo, contenuto, img, tag, dataPubb) VALUES (?, ?, ?, ?, NOW())");
        
        if ($stmt) {
            $stmt->bind_param("ssss", $titolo, $contenuto, $nome_img, $tag);
            
            if ($stmt->execute()) {
                $messaggio = "<p style='color: #28a745; font-weight: bold;'>Post pubblicato con successo!</p>";
            } else {
                $messaggio = "<p style='color: #dc3545; font-weight: bold;'>Errore nel salvataggio: " . $conn->error . "</p>";
            }
            $stmt->close();
        } else {
            $messaggio = "<p style='color: #dc3545; font-weight: bold;'>Errore di preparazione query: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Nuovo Post | Tostato Per Bene</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        header { display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .logo { font-weight: bold; text-decoration: none; color: #333; font-size: 1.2rem; }
        .logo span { color: #f27a21; }
        
        .form-container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        textarea { resize: vertical; min-height: 200px; line-height: 1.5; }
        input[type="file"] { background: #fdfdfd; }
        
        .btn-submit { background-color: #f27a21; color: white; padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; transition: background 0.2s; }
        .btn-submit:hover { background-color: #d96818; }
        h1 { color: #333; border-left: 5px solid #f27a21; padding-left: 15px; margin-bottom: 30px; }
    </style>
</head>
<body>

<header>
    <a href="dashboard.php" class="logo">Tostato <span>Per Bene</span></a>
    <div class="nav-icons">
        <a href="dashboard.php" style="text-decoration: none; font-size: 24px; color: #000; font-weight: bold;">←</a>
    </div>
</header>

<div class="form-container">
    <h1>Crea un Nuovo Post</h1>
    
    <?php if($messaggio) echo $messaggio; ?>

    <form action="nuovoPost.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="titolo">Titolo del Post</label>
            <input type="text" id="titolo" name="titolo" required placeholder="Inserisci un titolo accattivante...">
        </div>

        <div class="form-group">
            <label for="tag">Tag</label>
            <input type="text" id="tag" name="tag" required placeholder="Es: Recensioni, Novità, Guide...">
        </div>

        <div class="form-group">
            <label for="immagine">Immagine di Copertina</label>
            <input type="file" id="immagine" name="immagine" accept="image/*" required>
            <small style="color: #888; display: block; margin-top: 5px;">L'immagine verrà rinominata in automatico e salvata in img/upload/post/</small>
        </div>

        <div class="form-group">
            <label for="contenuto">Contenuto dell'Articolo</label>
            <textarea id="contenuto" name="contenuto" required placeholder="Scrivi qui il corpo del tuo post... (puoi usare gli a capo, verranno mantenuti)"></textarea>
        </div>

        <button type="submit" class="btn-submit">Pubblica Post</button>
        
    </form>
</div>

</body>
</html>