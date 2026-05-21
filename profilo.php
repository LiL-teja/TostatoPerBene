<?php
session_start();
include('db_config.php');

if (!isset($_SESSION['id_utente'])) { header("Location: login.php"); exit(); }

$id_utente = $_SESSION['id_utente'];
$messaggio = "";

/* --- GESTIONE AGGIORNAMENTI E CANCELLAZIONE ACCOUNT --- */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    /* 1. Aggiornamento nickname o email */
    if (isset($_POST['aggiorna_campo'])) {
        $campi_permessi = ['nickname', 'email'];
        $nome_campo = $_POST['nome_campo'];
        $valore     = trim($_POST['valore_campo']);

        /* Whitelist: accetta solo i campi in elenco per evitare manipolazioni */
        if (!in_array($nome_campo, $campi_permessi)) {
            header("Location: profilo.php?res=errore"); exit();
        }

        $stmt = $conn->prepare("UPDATE utente SET $nome_campo = ? WHERE id = ?");
        $stmt->bind_param("si", $valore, $id_utente);
        if ($stmt->execute()) {
            if ($nome_campo == 'nickname') $_SESSION['nickname'] = $valore;
            $stmt->close();
            header("Location: profilo.php?res=ok"); exit();
        }
        $stmt->close();
    }

    /* 2. Aggiornamento password */
    if (isset($_POST['aggiorna_password'])) {
        $nuova_password = $_POST['pass1'] ?? '';
        if (!empty($nuova_password)) {
            $hash = password_hash($nuova_password, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $conn->prepare("UPDATE utente SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hash, $id_utente);
            $stmt->execute();
            $stmt->close();
            $messaggio = "Password aggiornata!";
        } else {
            $messaggio = "Inserisci una password valida.";
        }
    }

    /* 3. Aggiornamento foto profilo (con controllo tipo MIME reale) */
    if (isset($_FILES['nuova_foto']) && $_FILES['nuova_foto']['error'] === UPLOAD_ERR_OK) {
        $tipi_permessi = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $estensioni_permesse = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $dimensione_massima  = 5 * 1024 * 1024; // 5MB

        $file_tmp    = $_FILES['nuova_foto']['tmp_name'];
        $dimensione  = $_FILES['nuova_foto']['size'];
        $estensione  = strtolower(pathinfo($_FILES['nuova_foto']['name'], PATHINFO_EXTENSION));

        /* finfo legge i byte reali del file, non ci si fida dell'estensione */
        $finfo     = finfo_open(FILEINFO_MIME_TYPE);
        $tipo_reale = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);

        if (in_array($tipo_reale, $tipi_permessi) && in_array($estensione, $estensioni_permesse) && $dimensione <= $dimensione_massima) {
            $nome_foto = time() . '_' . bin2hex(random_bytes(4)) . '.' . $estensione;
            $cartella  = 'img/upload/profile/';
            if (!is_dir($cartella)) mkdir($cartella, 0755, true);

            if (move_uploaded_file($file_tmp, $cartella . $nome_foto)) {
                $stmt = $conn->prepare("UPDATE utente SET fotoprofilo = ? WHERE id = ?");
                $stmt->bind_param("si", $nome_foto, $id_utente);
                $stmt->execute();
                $stmt->close();
                header("Location: profilo.php"); exit();
            }
        }
        /* Se il file non è valido: ignora silenziosamente e resta sulla pagina */
    }

    /* 4. Eliminazione account */
    if (isset($_POST['conferma_eliminazione'])) {
        $stmt = $conn->prepare("DELETE FROM utente WHERE id = ?");
        $stmt->bind_param("i", $id_utente);
        if ($stmt->execute()) {
            $stmt->close();
            session_unset();
            session_destroy();
            header("Location: index.php"); exit();
        }
        $stmt->close();
    }
}

/* Recupero i dati aggiornati dell'utente */
$risultato = mysqli_query($conn, "SELECT * FROM utente WHERE id = $id_utente");
$utente    = mysqli_fetch_assoc($risultato);
$percorso_foto = (!empty($utente['fotoprofilo'])) ? 'img/upload/profile/' . $utente['fotoprofilo'] : 'img/upload/profile/default.png';
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Impostazioni Profilo | Tostato Per Bene</title>
    <style>
        :root { --arancio: #f27a21; --scuro: #333; --rosso: #dc3545; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding-top: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            position: fixed; top: 0; width: 100%;
            background: white;
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            box-sizing: border-box;
        }
        .logo { text-decoration: none; color: var(--scuro); font-weight: bold; font-size: 1.2rem; }
        .logo span { color: var(--arancio); }

        /* Scheda principale */
        .scheda-profilo {
            background: white;
            width: 90%; max-width: 450px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
            margin-bottom: 50px;
        }

        /* Avatar */
        .contenitore-avatar {
            position: relative; width: 110px; height: 110px;
            margin: 0 auto 20px; cursor: pointer;
        }
        .contenitore-avatar img {
            width: 100%; height: 100%;
            border-radius: 50%; object-fit: cover;
            border: 3px solid var(--arancio);
            transition: 0.3s;
        }
        .contenitore-avatar:hover img { opacity: 0.6; }
        .contenitore-avatar::after {
            content: 'Modifica';
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: var(--scuro); font-weight: bold; opacity: 0;
        }
        .contenitore-avatar:hover::after { opacity: 1; }

        /* Righe informazioni */
        .riga-info {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 0; border-bottom: 1px solid #f0f0f0;
        }
        .etichetta-campo { color: #aaa; font-size: 0.8em; text-transform: uppercase; }
        .valore-campo    { font-weight: 600; color: var(--scuro); display: block; margin-top: 3px; }

        .icona-modifica { cursor: pointer; fill: #ccc; width: 18px; transition: 0.2s; }
        .icona-modifica:hover { fill: var(--arancio); transform: scale(1.1); }

        /* Zona pericolosa */
        .zona-pericolo {
            margin-top: 30px; padding-top: 20px;
            border-top: 2px dashed #eee;
        }
        .btn-elimina-account {
            background: none; border: 1px solid var(--rosso);
            color: var(--rosso); padding: 8px 15px;
            border-radius: 5px; cursor: pointer;
            font-size: 0.9em; transition: 0.3s;
        }
        .btn-elimina-account:hover { background: var(--rosso); color: white; }

        /* Modali */
        .modale-sfondo {
            display: none; position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
            align-items: center; justify-content: center; z-index: 2000;
        }
        .modale-sfondo.aperta { display: flex; }
        .modale-riquadro {
            background: white; padding: 25px;
            border-radius: 12px; width: 90%; max-width: 350px; text-align: center;
        }
        .modale-riquadro input {
            width: 100%; padding: 12px; margin: 15px 0;
            border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;
        }
        .btn-conferma {
            background: var(--arancio); color: white; border: none;
            padding: 12px; border-radius: 6px; cursor: pointer;
            width: 100%; font-weight: bold;
        }
        .btn-annulla-modale {
            background: none; border: none; color: #888;
            margin-top: 15px; cursor: pointer; display: block; width: 100%;
        }

        #input-foto { display: none; }
    </style>
</head>
<body>

<header>
    <?php $link_home = isset($_SESSION['id_utente']) ? 'dashboard.php' : 'index.php'; ?>
    <a href="<?php echo $link_home; ?>" class="logo">TOSTATO <span>PER BENE</span></a>
    <div class="nav-icons">
        <a href="javascript:history.back()" style="text-decoration: none; font-size: 24px; color: var(--arancio); font-weight: bold;">←</a>
    </div>
</header>

<div class="scheda-profilo">
    <?php if($messaggio): ?>
        <p style="color: var(--arancio); font-size: 0.9em;"><?php echo $messaggio; ?></p>
    <?php endif; ?>

    <!-- Form per cambiare la foto (si invia automaticamente al click) -->
    <form id="modulo-foto" action="profilo.php" method="POST" enctype="multipart/form-data">
        <div class="contenitore-avatar" onclick="document.getElementById('input-foto').click();">
            <img src="<?php echo $percorso_foto; ?>" alt="Foto profilo">
        </div>
        <input type="file" id="input-foto" name="nuova_foto" onchange="document.getElementById('modulo-foto').submit();">
    </form>

    <h2 style="margin-bottom: 30px;">Impostazioni Account</h2>

    <div class="riga-info">
        <div>
            <span class="etichetta-campo">Nickname</span>
            <span class="valore-campo"><?php echo htmlspecialchars($utente['nickname']); ?></span>
        </div>
        <svg class="icona-modifica" onclick="apriModaleModifica('nickname', '<?php echo $utente['nickname']; ?>')" viewBox="0 0 24 24">
            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
        </svg>
    </div>

    <div class="riga-info">
        <div>
            <span class="etichetta-campo">Email</span>
            <span class="valore-campo"><?php echo htmlspecialchars($utente['email']); ?></span>
        </div>
        <svg class="icona-modifica" onclick="apriModaleModifica('email', '<?php echo $utente['email']; ?>')" viewBox="0 0 24 24">
            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
        </svg>
    </div>

    <div class="riga-info">
        <div>
            <span class="etichetta-campo">Password</span>
            <span class="valore-campo">••••••••••••</span>
        </div>
        <svg class="icona-modifica" onclick="document.getElementById('modale-password').classList.add('aperta')" viewBox="0 0 24 24">
            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
        </svg>
    </div>

    <div class="zona-pericolo">
        <button class="btn-elimina-account" onclick="document.getElementById('modale-eliminazione').classList.add('aperta')">Elimina Account</button>
    </div>
</div>

<!-- MODALE: modifica nickname o email -->
<div id="modale-modifica" class="modale-sfondo">
    <div class="modale-riquadro">
        <h3 id="titolo-modale-modifica">Modifica</h3>
        <form action="profilo.php" method="POST">
            <input type="hidden" name="nome_campo" id="nome-campo-nascosto">
            <input type="text"   name="valore_campo" id="valore-campo-input" required>
            <button type="submit" name="aggiorna_campo" class="btn-conferma">Salva</button>
            <button type="button" onclick="chiudiTutteLeModali()" class="btn-annulla-modale">Annulla</button>
        </form>
    </div>
</div>

<!-- MODALE: cambia password -->
<div id="modale-password" class="modale-sfondo">
    <div class="modale-riquadro">
        <h3>Nuova Password</h3>
        <form action="profilo.php" method="POST">
            <input type="password" name="pass1" placeholder="Nuova password" required>
            <input type="password" name="pass2" placeholder="Ripeti la password" required>
            <button type="submit" name="aggiorna_password" class="btn-conferma">Aggiorna Password</button>
            <button type="button" onclick="chiudiTutteLeModali()" class="btn-annulla-modale">Annulla</button>
        </form>
    </div>
</div>

<!-- MODALE: conferma eliminazione account -->
<div id="modale-eliminazione" class="modale-sfondo">
    <div class="modale-riquadro">
        <h3 style="color: var(--rosso);">Sei sicuro?</h3>
        <p style="font-size: 0.9em; color: #666;">Questa azione cancellerà definitivamente il tuo account e tutti i tuoi commenti. Non potrai tornare indietro.</p>
        <form action="profilo.php" method="POST">
            <button type="submit" name="conferma_eliminazione" class="btn-conferma" style="background: var(--rosso);">Sì, elimina per sempre</button>
            <button type="button" onclick="chiudiTutteLeModali()" class="btn-annulla-modale">No, ci ho ripensato</button>
        </form>
    </div>
</div>

<script>
function apriModaleModifica(nomeCampo, valoreAttuale) {
    document.getElementById('nome-campo-nascosto').value = nomeCampo;
    document.getElementById('valore-campo-input').value  = valoreAttuale;
    document.getElementById('titolo-modale-modifica').innerText = 'Modifica ' + nomeCampo.charAt(0).toUpperCase() + nomeCampo.slice(1);
    document.getElementById('modale-modifica').classList.add('aperta');
}

function chiudiTutteLeModali() {
    document.querySelectorAll('.modale-sfondo').forEach(function(m) {
        m.classList.remove('aperta');
    });
}

/* Chiude cliccando sullo sfondo scuro */
window.onclick = function(e) {
    document.querySelectorAll('.modale-sfondo').forEach(function(m) {
        if (e.target === m) m.classList.remove('aperta');
    });
}
</script>

</body>
</html>