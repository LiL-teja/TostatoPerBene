<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Tostato Per Bene | Home</title>
    <style>
        /* --- OVERLAY BLOCCO PAGINA --- */
        #page-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 9998;
            pointer-events: all;
        }
        #page-overlay.hidden {
            display: none;
        }

        /* --- BANNER COOKIE --- */
        #cookie-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1a1a1a;
            color: #f0f0f0;
            z-index: 9999;
            transform: translateY(100%);
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #cookie-banner.show {
            transform: translateY(0);
        }
        .cookie-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 22px 5%;
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }
        .cookie-text {
            flex: 1;
            min-width: 240px;
        }
        .cookie-text strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 5px;
            letter-spacing: 0.3px;
        }
        .cookie-text p {
            font-size: 12.5px;
            color: #aaa;
            line-height: 1.6;
            margin: 0;
        }
        .cookie-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-shrink: 0;
        }
        .btn-cookie-accept {
            background: var(--accent);
            color: white;
            border: none;
            padding: 11px 24px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            white-space: nowrap;
        }
        .btn-cookie-accept:hover {
            opacity: 0.88;
            transform: scale(1.02);
        }
        .btn-cookie-refuse {
            background: transparent;
            color: #888;
            border: 1px solid #444;
            padding: 11px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
            white-space: nowrap;
        }
        .btn-cookie-refuse:hover {
            border-color: #777;
            color: #ccc;
        }
        @media (max-width: 640px) {
            .cookie-inner { gap: 14px; }
            .cookie-actions { width: 100%; flex-direction: column; }
            .btn-cookie-accept,
            .btn-cookie-refuse { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<!-- OVERLAY: copre tutta la pagina, blocca i click finché non si accetta -->
<div id="page-overlay"></div>

<!-- ===================== BANNER COOKIE ===================== -->
<div id="cookie-banner" role="dialog" aria-modal="true" aria-label="Consenso cookie">
    <div class="cookie-inner">
        <div class="cookie-text">
            <strong>Questo sito utilizza cookie tecnici necessari</strong>
            <p>
                Per continuare a navigare devi accettare l'uso di cookie strettamente necessari
                al funzionamento del sito (identificatori di sessione e preferenze di base).
                <strong style="color:#ddd;">Nessun dato personale</strong> viene tracciato o ceduto a terzi.
            </p>
        </div>
        <div class="cookie-actions">
            <button class="btn-cookie-refuse" onclick="refuseCookies()">Rifiuta</button>
            <button class="btn-cookie-accept" onclick="acceptCookies()">Accetta e continua</button>
        </div>
    </div>
</div>
<!-- ========================================================= -->

<header>
    <a href="index.php" class="logo">Tostato <span>Per Bene</span></a>
    <div class="search-container">
        <svg class="icon-svg" viewBox="0 0 24 24" style="width:18px">
            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke="currentColor" fill="none" stroke-width="2"></path>
        </svg>
        <input type="text" placeholder="Cerca post...">
    </div>
    <div class="nav-icons">
        <div class="protected" style="cursor: pointer; display: flex; align-items: center;">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"></path>
            </svg>
        </div>
    </div>
</header>

<main>
    <h1>Gli ultimi tentativi</h1>
    <div class="posts-grid">
    <?php 
    include('db_config.php');
    $sql = "SELECT * FROM post ORDER BY dataPubb DESC LIMIT 3";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            ?>
            <article class="post-card protected" style="cursor:pointer;">
                <div class="post-img">
                    <img src="img/upload/post/<?php echo htmlspecialchars($row['img']); ?>" alt="<?php echo htmlspecialchars($row['titolo']); ?>">
                </div>
                <div class="post-content">
                    <span class="post-tag"><?php echo htmlspecialchars($row['tag']); ?></span>
                    <h2 class="post-title">
                        <?php echo htmlspecialchars($row['titolo']); ?>
                    </h2>
                    <div class="post-footer">
                        <a href="login.php" class="footer-action" style="text-decoration:none; color:inherit;">Commenta</a>
                    </div>
                </div>
            </article>
            <?php
        }
    }
    ?>
    </div>

    <button class="btn-load protected">Mostra altri post</button>
</main>

<!-- MODALE LOGIN -->
<div class="modal" id="authModal">
    <div class="modal-content">
        <h2>Unisciti alla crew</h2>
        <p>Devi farti un account per interagire.</p>
        <a href="login.php" class="m-btn m-primary">Accedi ora</a>
        <a href="signup.php" class="m-btn m-secondary">Registrati</a>
        <button id="close" style="background:none; border:none; color:gray; cursor:pointer; margin-top:15px;">Magari più tardi</button>
    </div>
</div>

<script>
    // --- COOKIE ---
    function acceptCookies() {
        // Rimuove overlay bloccante
        document.getElementById('page-overlay').classList.add('hidden');

        // Abbassa e rimuove il banner
        const banner = document.getElementById('cookie-banner');
        banner.style.transition = 'transform 0.35s cubic-bezier(0.4, 0, 0.6, 1)';
        banner.style.transform = 'translateY(100%)';
        setTimeout(() => banner.remove(), 400);

        // Solo dopo l'accettazione i .protected diventano cliccabili
        attachProtected();
    }

    function refuseCookies() {
        // Torna alla pagina precedente; se non c'è storia, va su Google
        if (history.length > 1) {
            history.back();
        } else {
            window.location.href = 'https://www.google.com';
        }
    }

    // --- MODALE LOGIN ---
    const modal = document.getElementById('authModal');
    const closeBtn = document.getElementById('close');

    function attachProtected() {
        document.querySelectorAll('.protected').forEach(el => {
            el.onclick = (e) => {
                e.preventDefault();
                modal.style.display = 'flex';
            };
        });
    }

    closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = 'none';
    }

    // --- AVVIO ---
    window.addEventListener('DOMContentLoaded', () => {
        // L'overlay è già attivo via CSS (blocca subito i click)
        // Il banner sale dopo 400ms
        setTimeout(() => {
            document.getElementById('cookie-banner').classList.add('show');
        }, 400);

        // I .protected NON vengono attivati finché non si accetta
        // (attachProtected viene chiamato solo dentro acceptCookies)
    });
</script>

</body>
</html>