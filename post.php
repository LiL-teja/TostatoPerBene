<?php 
session_start(); 
require_once 'db_config.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php"); exit();
}

$id_post = intval($_GET['id']);
if ($id_post <= 0) {
    header("Location: dashboard.php"); exit();
}

// Recupero dati post
$result = mysqli_query($conn, "SELECT * FROM post WHERE id = $id_post");
if ($result->num_rows > 0) {
    $post = mysqli_fetch_assoc($result);
} else {
    header("Location: dashboard.php"); exit();
}

// Controllo se l'utente è mutato
$is_muted = false;
if (isset($_SESSION['id_utente'])) {
    $id_utente_corrente = $_SESSION['id_utente'];
    $res_muto = mysqli_query($conn, "SELECT mutato FROM utente WHERE id = $id_utente_corrente");
    if ($res_muto && $row_muto = mysqli_fetch_assoc($res_muto)) {
        $is_muted = ($row_muto['mutato'] == 1);
    }
}

// --- AZIONI RAPIDE ---

// A. Segnalazione
if (isset($_GET['segnala']) && isset($_SESSION['id_utente'])) {
    $id_comm = intval($_GET['segnala']);
    mysqli_query($conn, "UPDATE commento SET segnalato = 1 WHERE id_commento = $id_comm");
    header("Location: post.php?id=$id_post"); exit();
}

// B. Azioni Admin
if (isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin') {
    if (isset($_GET['elimina_post'])) {
        mysqli_query($conn, "DELETE FROM commento WHERE articolo_rif = $id_post");
        mysqli_query($conn, "DELETE FROM post WHERE id = $id_post");
        header("Location: dashboard.php"); exit();
    }
    if (isset($_GET['elimina_comm'])) {
        $id_comm = intval($_GET['elimina_comm']);
        mysqli_query($conn, "DELETE FROM commento WHERE id_commento = $id_comm");
        header("Location: post.php?id=$id_post"); exit();
    }
    if (isset($_GET['muta_utente'])) {
        $id_u = intval($_GET['muta_utente']);
        mysqli_query($conn, "UPDATE utente SET mutato = 1 WHERE id = $id_u");
        header("Location: post.php?id=$id_post"); exit();
    }
}

// C. Inserimento commento — il filtro parolacce è solo lato client
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['testo_commento']) && !$is_muted) {
    $testo = trim($_POST['testo_commento']);
    if (!empty($testo)) {
        $stmt = $conn->prepare("INSERT INTO commento (contenuto, dataCommento, autore, articolo_rif) VALUES (?, NOW(), ?, ?)");
        $stmt->bind_param("sii", $testo, $_SESSION['id_utente'], $id_post);
        $stmt->execute();
        $stmt->close();
        header("Location: post.php?id=$id_post#commenta"); exit();
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title><?php echo htmlspecialchars($post['titolo']); ?> | Tostato Per Bene</title>
    <style>
        /* --- MODALI GENERICHE --- */
        .modal-confirm {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }
        .modal-confirm.open { display: flex; }
        .modal-confirm-box {
            background: white;
            padding: 32px 28px;
            border-radius: 14px;
            text-align: center;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
        .modal-confirm-icon {
            width: 48px; height: 48px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .modal-confirm-icon.danger { background: #fff0f0; }
        .modal-confirm-icon.warning { background: #fff8ec; }
        .modal-confirm-box h3 { margin: 0 0 8px; font-size: 1.1rem; color: #111; }
        .modal-confirm-box p { font-size: 0.88rem; color: #666; margin: 0 0 24px; line-height: 1.5; }
        .modal-confirm-btns { display: flex; gap: 10px; justify-content: center; }
        .btn-mc-cancel {
            background: #f0f0f0; color: #444; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 600; transition: background 0.15s;
        }
        .btn-mc-cancel:hover { background: #e0e0e0; }
        .btn-mc-confirm-red {
            background: #e74c3c; color: white; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 700; transition: opacity 0.15s;
        }
        .btn-mc-confirm-red:hover { opacity: 0.88; }
        .btn-mc-confirm-orange {
            background: #f27a21; color: white; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 700; transition: opacity 0.15s;
        }
        .btn-mc-confirm-orange:hover { opacity: 0.88; }

        /* --- FILTRO PAROLACCE --- */
        .comment-warning {
            display: none;
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #856404;
            margin-top: 8px;
            align-items: center;
            gap: 8px;
        }
        .comment-warning.visible { display: flex; }
        #char-count {
            font-size: 11px;
            color: #aaa;
            text-align: right;
            margin-top: 4px;
        }
        #char-count.over { color: #e74c3c; font-weight: 600; }
    </style>
</head>
<body>

<header style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100;">
    <?php $home_link = isset($_SESSION['nickname']) ? 'dashboard.php' : 'index.php'; ?>
    <a href="<?php echo $home_link; ?>" class="logo" style="text-decoration: none; color: #333; font-weight: bold;">Tostato <span style="color: #f27a21;">Per Bene</span></a>
    <div class="nav-icons">
        <a href="<?php echo $home_link; ?>" style="text-decoration: none; font-size: 24px; color: var(--accent); font-weight: bold;">←</a>
    </div>
</header>

<main style="max-width: 800px; padding: 40px 20px; margin: 0 auto;">
    <span class="post-tag"><?php echo htmlspecialchars($post['tag']); ?></span>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="font-size: 3rem; margin: 0;"><?php echo htmlspecialchars($post['titolo']); ?></h1>
        <?php if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] == 'admin'): ?>
            <button onclick="openModal('deletePost')" style="background: none; border: none; cursor: pointer;" title="Elimina post">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
            </button>
        <?php endif; ?>
    </div>

    <div class="post-hero-img">
        <img src="img/upload/post/<?php echo htmlspecialchars($post['img']); ?>" style="width: 100%; border-radius: 10px;">
    </div>
    <article style="line-height: 1.8; font-size: 1.1rem; color: #333; margin-top: 20px;">
        <p><?php echo nl2br(htmlspecialchars($post['contenuto'])); ?></p>
    </article>

    <hr style="margin: 50px 0; border: 0; border-top: 1px solid #ddd;">

    <section class="comment-section" id="commenta">
        <h3>Commenti</h3>
        
        <?php if(isset($_SESSION['id_utente'])): ?>
            <?php if($is_muted): ?>
                <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 20px;">Sei stato mutato. Non puoi commentare.</div>
            <?php else: ?>
                <form method="POST" id="comment-form" onsubmit="return checkComment(event)">
                    <textarea id="textarea-commento" name="testo_commento" required maxlength="1000"
                        placeholder="Scrivi il tuo commento..."
                        style="width: 100%; height: 90px; padding: 10px; border-radius: 8px; border: 1px solid #ddd; resize: vertical; font-family: inherit; font-size: 0.95rem;"
                        oninput="updateCharCount(this)"></textarea>
                    <div id="char-count">0 / 1000</div>
                    <div class="comment-warning" id="comment-warning">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#856404" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <span id="warning-text">Il commento contiene una parola non consentita.</span>
                    </div>
                    <button type="submit" id="submit-comment"
                        style="padding: 10px 20px; background: #f27a21; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; font-weight: 600;">
                        Invia commento
                    </button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <div style="background: #fff8f3; border: 1px solid #f27a21; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 0.95rem;">
                <a href="login.php" style="color: #f27a21; font-weight: 700;">Accedi</a> o <a href="signup.php" style="color: #f27a21; font-weight: 700;">registrati</a> per lasciare un commento.
            </div>
        <?php endif; ?>

        <div class="comments-list" style="margin-top: 40px;">
            <?php
            $sql_commenti = "SELECT c.*, u.nickname, u.fotoprofilo, u.mutato as utente_mutato, u.id as id_aut, u.ruolo as ruolo_aut 
                             FROM commento c JOIN utente u ON c.autore = u.id 
                             WHERE c.articolo_rif = $id_post ORDER BY c.id_commento DESC";
            $res_commenti = mysqli_query($conn, $sql_commenti);

            while($c = mysqli_fetch_assoc($res_commenti)): 
                $percorso_foto = "img/upload/profile/".$c['fotoprofilo']; 
            ?>
                <div class="comment-item" style="display: flex; gap: 15px; margin-bottom: 20px; padding: 15px; border-radius: 8px; background: #fdfdfd; border: 1px solid #eee;">
                    <img src="<?php echo $percorso_foto; ?>" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;">
                    
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h4 style="margin: 0; color: #111;">
                                <?php echo htmlspecialchars($c['nickname']); ?>
                                <?php if($c['ruolo_aut'] == 'admin'): ?>
                                    <span style="font-size: 10px; background: #333; color: #fff; padding: 2px 6px; border-radius: 4px; margin-left: 5px; vertical-align: middle;">MOD</span>
                                <?php endif; ?>
                            </h4>
                            
                            <div class="actions" style="display: flex; gap: 12px; align-items: center;">
                                <?php if(isset($_SESSION['id_utente']) && $_SESSION['ruolo'] !== 'admin' && $_SESSION['id_utente'] != $c['id_aut']): ?>
                                    <a href="post.php?id=<?php echo $id_post; ?>&segnala=<?php echo $c['id_commento']; ?>" title="Segnala">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    </a>
                                <?php endif; ?>

                                <?php if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] == 'admin'): ?>
                                    <button onclick="openModal('deleteComm', <?php echo $c['id_commento']; ?>)"
                                        style="background:none; border:none; cursor:pointer; padding:0;" title="Elimina commento">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                    <?php if($c['id_aut'] != $_SESSION['id_utente'] && $c['utente_mutato'] == 0): ?>
                                        <button onclick="openModal('muteUser', <?php echo $c['id_aut']; ?>)"
                                            style="background:none; border:none; cursor:pointer; padding:0;" title="Muta utente">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f27a21" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"></path><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p style="margin: 8px 0; color: #444; font-size: 0.95rem;"><?php echo nl2br(htmlspecialchars($c['contenuto'])); ?></p>
                        <small style="color: #bbb; font-size: 11px;"><?php echo date('d/m H:i', strtotime($c['dataCommento'])); ?></small>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<!-- ===== MODALE ELIMINA POST ===== -->
<div class="modal-confirm" id="modal-deletePost">
    <div class="modal-confirm-box">
        <div class="modal-confirm-icon danger">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
        </div>
        <h3>Eliminare questo post?</h3>
        <p>Verranno rimossi anche tutti i commenti collegati. Azione irreversibile.</p>
        <div class="modal-confirm-btns">
            <button class="btn-mc-cancel" onclick="closeModal('deletePost')">Annulla</button>
            <a href="post.php?id=<?php echo $id_post; ?>&elimina_post=1" class="btn-mc-confirm-red" style="text-decoration:none;">Elimina</a>
        </div>
    </div>
</div>

<!-- ===== MODALE ELIMINA COMMENTO ===== -->
<div class="modal-confirm" id="modal-deleteComm">
    <div class="modal-confirm-box">
        <div class="modal-confirm-icon danger">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
        </div>
        <h3>Eliminare questo commento?</h3>
        <p>Il commento sarà rimosso definitivamente.</p>
        <div class="modal-confirm-btns">
            <button class="btn-mc-cancel" onclick="closeModal('deleteComm')">Annulla</button>
            <a id="link-deleteComm" href="#" class="btn-mc-confirm-red" style="text-decoration:none;">Elimina</a>
        </div>
    </div>
</div>

<!-- ===== MODALE MUTA UTENTE ===== -->
<div class="modal-confirm" id="modal-muteUser">
    <div class="modal-confirm-box">
        <div class="modal-confirm-icon warning">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f27a21" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"></path><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>
        </div>
        <h3>Mutare questo utente?</h3>
        <p>L'utente non potrà più inviare commenti. Potrai annullare dal pannello moderatore.</p>
        <div class="modal-confirm-btns">
            <button class="btn-mc-cancel" onclick="closeModal('muteUser')">Annulla</button>
            <a id="link-muteUser" href="#" class="btn-mc-confirm-orange" style="text-decoration:none;">Muta</a>
        </div>
    </div>
</div>

<script>
// --- GESTIONE MODALI ---
function openModal(type, id) {
    if (type === 'deletePost') {
        document.getElementById('modal-deletePost').classList.add('open');
    } else if (type === 'deleteComm') {
        document.getElementById('link-deleteComm').href = 'post.php?id=<?php echo $id_post; ?>&elimina_comm=' + id;
        document.getElementById('modal-deleteComm').classList.add('open');
    } else if (type === 'muteUser') {
        document.getElementById('link-muteUser').href = 'post.php?id=<?php echo $id_post; ?>&muta_utente=' + id;
        document.getElementById('modal-muteUser').classList.add('open');
    }
}
function closeModal(type) {
    document.getElementById('modal-' + type).classList.remove('open');
}
// Chiudi cliccando fuori
document.querySelectorAll('.modal-confirm').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
});

// --- FILTRO PAROLACCE LATO CLIENT ---
const PAROLE_VIETATE = [
    'cazzo','cazza','cazzi','cazzone','cazzata','cazzate',
    'vaffanculo','fanculo','vaffan','affanculo',
    'stronzo','stronza','stronzi','stronze','stronzata','stronzate',
    'merda','merde','merdoso','merdosa',
    'coglione','cogliona','coglioni',
    'figlio di puttana','figlia di puttana','puttana','puttane','puttaniere',
    'troia','troie','troione',
    'bastardo','bastarda','bastardi','bastarde',
    'imbecille','imbecilli','deficiente','deficienti',
    'ritardato','ritardata','ritardati',
    'minchia','minchione','minchioni',
    'porco','porcodio',
    'sborra','sborrone',
    'frocio','froci','finocchio','finocchi',
    'negro','negra','negri','negre',
    'fuck','fucker','fucking','fucked',
    'shit','shitty','bullshit',
    'bitch','bitches',
    'asshole','dick','cock','pussy',
    'nigger','nigga','whore','slut',
    'bastard','motherfucker','cunt','twat',
];

function containsBadWord(text) {
    const lower = text.toLowerCase();
    return PAROLE_VIETATE.find(p => lower.includes(p.toLowerCase())) || null;
}

function checkComment(e) {
    const testo = document.getElementById('textarea-commento').value;
    const warning = document.getElementById('comment-warning');
    const warningText = document.getElementById('warning-text');
    const trovata = containsBadWord(testo);
    if (trovata) {
        e.preventDefault();
        warningText.textContent = 'Il commento contiene una parola non consentita. Correggilo prima di inviare.';
        warning.classList.add('visible');
        return false;
    }
    warning.classList.remove('visible');
    return true;
}

function updateCharCount(el) {
    const count = document.getElementById('char-count');
    const n = el.value.length;
    count.textContent = n + ' / 1000';
    count.classList.toggle('over', n > 950);

    // Controlla parolacce in tempo reale
    const warning = document.getElementById('comment-warning');
    const trovata = containsBadWord(el.value);
    if (trovata) {
        document.getElementById('warning-text').textContent = 'Parola non consentita rilevata: modifica il testo prima di inviare.';
        warning.classList.add('visible');
    } else {
        warning.classList.remove('visible');
    }
}

// --- AUTOFOCUS sulla textarea se arriva da #commenta ---
if (window.location.hash === '#commenta') {
    const textarea = document.getElementById('textarea-commento');
    if (textarea) {
        setTimeout(() => {
            textarea.focus();
            textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 100);
    }
}
</script>

</body>
</html>