<?php
session_start();
include('db_config.php');

/* Solo gli admin possono accedere a questa pagina */
if (!isset($_SESSION['id_utente']) || $_SESSION['ruolo'] !== 'admin') {
    header("Location: index.php"); exit();
}

$mio_id = $_SESSION['id_utente'];

/* --- AZIONI (con redirect dopo ogni operazione) --- */
if (isset($_GET['azione'])) {
    $azione = $_GET['azione'];

    if ($azione == 'elimina_utente' && isset($_GET['id'])) {
        $id_bersaglio = (int)$_GET['id'];
        
        if ($id_bersaglio !== (int)$mio_id) {
            // Prima di eliminare, controllo che ruolo ha il bersaglio
            $res_check = mysqli_query($conn, "SELECT ruolo FROM utente WHERE id = $id_bersaglio");
            $target_data = mysqli_fetch_assoc($res_check);

            // Se l'utente esiste e NON è un admin, procedo con l'eliminazione
            if ($target_data && $target_data['ruolo'] !== 'admin') {
                mysqli_query($conn, "DELETE FROM utente WHERE id = $id_bersaglio");
                header("Location: moderatore.php?msg=utente_eliminato"); 
                exit();
            } else {
                // Se è un admin, blocco tutto e restituisco un errore
                header("Location: moderatore.php?msg=errore_admin"); 
                exit();
            }
        }
        header("Location: moderatore.php"); 
        exit();
    }

    if ($azione == 'toggle_muto' && isset($_GET['id'])) {
        $id_bersaglio = (int)$_GET['id'];
        $res  = mysqli_query($conn, "SELECT mutato FROM utente WHERE id = $id_bersaglio");
        $riga = mysqli_fetch_assoc($res);
        $nuovo_stato = ($riga['mutato'] == 1) ? 0 : 1;
        mysqli_query($conn, "UPDATE utente SET mutato = $nuovo_stato WHERE id = $id_bersaglio");
        header("Location: moderatore.php?msg=muto_aggiornato"); exit();
    }

    if ($azione == 'elimina_commento' && isset($_GET['id_comm'])) {
        $id_commento = (int)$_GET['id_comm'];
        mysqli_query($conn, "DELETE FROM commento WHERE id_commento = $id_commento");
        header("Location: moderatore.php?msg=commento_eliminato"); exit();
    }

    if ($azione == 'rimuovi_segnalazione' && isset($_GET['id_comm'])) {
        $id_commento = (int)$_GET['id_comm'];
        mysqli_query($conn, "UPDATE commento SET segnalato = 0 WHERE id_commento = $id_commento");
        header("Location: moderatore.php?msg=segnalazione_rimossa"); exit();
    }
}

/* Messaggi di conferma operazione */
$messaggi_flash = [
    'utente_eliminato'     => 'Utente eliminato con successo.',
    'muto_aggiornato'      => 'Stato muto aggiornato.',
    'commento_eliminato'   => 'Commento rimosso.',
    'segnalazione_rimossa' => 'Segnalazione archiviata.',
    'errore_admin'         => 'Azione negata: non puoi eliminare un altro amministratore.' // NUOVO MESSAGGIO
];
$messaggio_flash = '';
if (isset($_GET['msg']) && isset($messaggi_flash[$_GET['msg']])) {
    // Se il messaggio è di errore, il colore sarà rosso, altrimenti verde
    $coloreTesto = ($_GET['msg'] == 'errore_admin') ? '#dc3545' : 'green';
    $messaggio_flash = "<p style='color:$coloreTesto; font-weight:600; margin-bottom:16px;'>" . $messaggi_flash[$_GET['msg']] . "</p>";
}

/* Query per la lista utenti (escludo me stesso) */
$lista_utenti = mysqli_query($conn, "SELECT id, nickname, email, ruolo, mutato FROM utente WHERE id != $mio_id ORDER BY nickname");

/* Query per tutti i commenti, ordinati per segnalati prima */
$lista_commenti = mysqli_query($conn, "
    SELECT c.id_commento, c.contenuto, c.dataCommento, c.segnalato,
           u.nickname, p.titolo, p.id AS id_post_originale
    FROM commento c
    JOIN utente u ON c.autore = u.id
    JOIN post p ON c.articolo_rif = p.id
    ORDER BY c.segnalato DESC, c.dataCommento DESC
");
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Pannello Moderatore | Tostato Per Bene</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; padding: 0; }

        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 30px; background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .pannello-admin {
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 40px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background-color: #f27a21; color: white; text-transform: uppercase; letter-spacing: 1px; }

        .pulsante-icona {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 4px;
            border: none; cursor: pointer; transition: 0.2s; margin-right: 5px;
        }
        .sfondo-rosso    { background: #dc3545; }
        .sfondo-arancio  { background: #ffc107; }
        .sfondo-verde    { background: #28a745; }

        .etichetta-stato {
            padding: 4px 8px; border-radius: 12px;
            font-size: 11px; font-weight: bold; color: white;
        }
        .riga-segnalata { background-color: #fff1f0 !important; }

        h2 { border-left: 5px solid #f27a21; padding-left: 15px; margin-top: 40px; color: #333; }

        /* --- MODALI DI CONFERMA --- */
        .modale-sfondo {
            display: none; position: fixed; z-index: 9999; inset: 0;
            background: rgba(0,0,0,0.5);
            align-items: center; justify-content: center;
        }
        .modale-sfondo.aperta { display: flex; }

        .modale-riquadro {
            background: white; padding: 32px 28px; border-radius: 14px;
            text-align: center; max-width: 380px; width: 90%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
        .modale-icona {
            width: 48px; height: 48px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .modale-icona.pericolo { background: #fff0f0; }
        .modale-riquadro h3 { margin: 0 0 8px; font-size: 1.1rem; color: #111; }
        .modale-riquadro p  { font-size: 0.88rem; color: #666; margin: 0 0 24px; line-height: 1.5; }

        .pulsanti-modale { display: flex; gap: 10px; justify-content: center; }

        .btn-annulla {
            background: #f0f0f0; color: #444; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 600;
        }
        .btn-annulla:hover { background: #e0e0e0; }

        .btn-elimina {
            background: #e74c3c; color: white; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 700;
            text-decoration: none; display: inline-block;
        }
        .btn-elimina:hover { opacity: 0.88; }
    </style>
</head>
<body>

<?php $link_home = isset($_SESSION['nickname']) ? 'dashboard.php' : 'index.php'; ?>
<header>
    <a href="<?php echo $link_home; ?>" class="logo">Tostato <span>Per Bene</span></a>
    <div class="nav-icons">
        <a href="<?php echo $link_home; ?>" style="text-decoration: none; font-size: 24px; color: var(--accent); font-weight: bold;">←</a>
    </div>
</header>

<div class="pannello-admin">
    <h1>Pannello Moderatore</h1>
    <?php if($messaggio_flash) echo $messaggio_flash; ?>

    <!-- ===== TABELLA UTENTI ===== -->
    <h2>Gestione Utenti</h2>
    <table>
        <thead>
            <tr><th>Nickname</th><th>Email</th><th>Stato</th><th>Azioni</th></tr>
        </thead>
        <tbody>
            <?php while($utente = mysqli_fetch_assoc($lista_utenti)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($utente['nickname']); ?></strong></td>
                <td><?php echo htmlspecialchars($utente['email']); ?></td>
                <td>
                    <span class="etichetta-stato" style="background: <?php echo ($utente['mutato'] == 1 ? '#dc3545' : '#28a745'); ?>;">
                        <?php echo ($utente['mutato'] == 1 ? 'MUTATO' : 'ATTIVO'); ?>
                    </span>
                </td>
                <td>
                    <!-- Muta/Smuta: non serve conferma, è reversibile -->
                    <a href="moderatore.php?azione=toggle_muto&id=<?php echo $utente['id']; ?>"
                       class="pulsante-icona sfondo-arancio" title="Muta/Smuta">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2">
                            <path d="M11 5L6 9H2v6h4l5 4V5z"></path>
                            <line x1="23" y1="9" x2="17" y2="15"></line>
                            <line x1="17" y1="9" x2="23" y2="15"></line>
                        </svg>
                    </a>
                    
                    <?php if($utente['ruolo'] !== 'admin'): ?>
                    <button class="pulsante-icona sfondo-rosso" title="Elimina utente"
                        onclick="apriModaleUtente(<?php echo $utente['id']; ?>, '<?php echo htmlspecialchars($utente['nickname'], ENT_QUOTES); ?>')">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                    <?php else: ?>
                    <span style="font-size: 11px; color: #888; margin-left: 5px; font-weight: bold;">(ADMIN)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- ===== TABELLA COMMENTI ===== -->
    <h2>Ultimi Commenti</h2>
    <table>
        <thead>
            <tr><th>Autore</th><th>Commento</th><th>Post</th><th>Azioni</th></tr>
        </thead>
        <tbody>
            <?php while($commento = mysqli_fetch_assoc($lista_commenti)): ?>
            <tr class="<?php echo ($commento['segnalato'] == 1 ? 'riga-segnalata' : ''); ?>">
                <td><strong><?php echo htmlspecialchars($commento['nickname']); ?></strong></td>
                <td>
                    <?php if($commento['segnalato'] == 1): ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="red" stroke-width="3" style="margin-right:5px; vertical-align:middle;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    <?php endif; ?>
                    "<?php echo htmlspecialchars(substr($commento['contenuto'], 0, 80)); ?>..."
                </td>
                <td>
                    <a href="post.php?id=<?php echo $commento['id_post_originale']; ?>" target="_blank"
                       style="color:#000; text-decoration:none; font-weight:bold;">
                        <?php echo htmlspecialchars($commento['titolo']); ?> ↗
                    </a>
                </td>
                <td>
                    <button class="pulsante-icona sfondo-rosso" title="Elimina commento"
                        onclick="apriModaleCommento(<?php echo $commento['id_commento']; ?>)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                    <?php if($commento['segnalato'] == 1): ?>
                    <a href="moderatore.php?azione=rimuovi_segnalazione&id_comm=<?php echo $commento['id_commento']; ?>"
                       class="pulsante-icona sfondo-verde" title="Archivia segnalazione">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- ===== MODALE: Elimina Utente ===== -->
<div class="modale-sfondo" id="modale-elimina-utente">
    <div class="modale-riquadro">
        <div class="modale-icona pericolo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
        </div>
        <h3>Eliminare l'utente <span id="nome-nella-modale" style="color:#e74c3c;"></span>?</h3>
        <p>Il profilo e tutti i dati collegati saranno rimossi definitivamente.</p>
        <div class="pulsanti-modale">
            <button class="btn-annulla" onclick="chiudiModale('elimina-utente')">Annulla</button>
            <a id="link-elimina-utente" href="#" class="btn-elimina">Elimina</a>
        </div>
    </div>
</div>

<!-- ===== MODALE: Elimina Commento ===== -->
<div class="modale-sfondo" id="modale-elimina-commento">
    <div class="modale-riquadro">
        <div class="modale-icona pericolo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
        </div>
        <h3>Eliminare questo commento?</h3>
        <p>Il commento sarà rimosso in modo definitivo.</p>
        <div class="pulsanti-modale">
            <button class="btn-annulla" onclick="chiudiModale('elimina-commento')">Annulla</button>
            <a id="link-elimina-commento" href="#" class="btn-elimina">Elimina</a>
        </div>
    </div>
</div>

<script>
function apriModaleUtente(id, nickname) {
    document.getElementById('nome-nella-modale').textContent = nickname;
    document.getElementById('link-elimina-utente').href = 'moderatore.php?azione=elimina_utente&id=' + id;
    document.getElementById('modale-elimina-utente').classList.add('aperta');
}

function apriModaleCommento(id) {
    document.getElementById('link-elimina-commento').href = 'moderatore.php?azione=elimina_commento&id_comm=' + id;
    document.getElementById('modale-elimina-commento').classList.add('aperta');
}

function chiudiModale(nomeModale) {
    document.getElementById('modale-' + nomeModale).classList.remove('aperta');
}

/* Chiude la modale cliccando sullo sfondo scuro */
document.querySelectorAll('.modale-sfondo').forEach(function(modale) {
    modale.addEventListener('click', function(e) {
        if (e.target === modale) modale.classList.remove('aperta');
    });
});
</script>

</body>
</html>