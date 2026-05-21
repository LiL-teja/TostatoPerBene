<?php session_start(); ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Informativa Privacy | Tostato Per Bene</title>
    <style>
        .legal-doc { background: white; padding: 60px; border: 1px solid #ddd; line-height: 1.6; color: #222; }
        .legal-doc h1 { font-size: 1.8rem; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .legal-doc h2 { font-size: 1.2rem; margin-top: 40px; margin-bottom: 15px; text-transform: uppercase; }
        .legal-doc p { margin-bottom: 15px; text-align: justify; }
        .legal-doc ul { margin-left: 25px; margin-bottom: 20px; }
        .legal-doc li { margin-bottom: 8px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table td, .data-table th { border: 1px solid #ccc; padding: 10px; font-size: 0.9rem; }
    </style>
</head>
<body>

<header>
    <?php 
        // Se esiste una sessione utente, manda alla dashboard, altrimenti alla index
        $home_link = isset($_SESSION['id_utente']) ? 'dashboard.php' : 'index.php'; 
    ?>
    <a href="<?php echo $home_link; ?>" class="logo">TOSTATO <span>PER BENE</span></a>
    <div class="nav-icons">
        <a href="javascript:history.back()" style="text-decoration: none; font-size: 24px; color: var(--accent); font-weight: bold;">←</a>
    </div>
</header>

<main style="max-width: 1000px; padding: 40px 20px;">
    <article class="legal-doc">
        <h1>Informativa sul Trattamento dei Dati Personali (GDPR)</h1>
        <p>Ai sensi dell'art. 13 del Regolamento UE 2016/679 (General Data Protection Regulation), la presente informativa illustra le modalità e le finalità del trattamento dei dati personali degli utenti che interagiscono con il portale **Tostato Per Bene**.</p>

        <h2>1. Titolare del Trattamento</h2>
        <p>Il titolare del trattamento è l'Amministratore del sito web, contattabile per qualsiasi istanza relativa alla privacy direttamente tramite le funzionalità di messaggistica interna del portale o all'indirizzo associato al dominio di registrazione.</p>

        <h2>2. Tipologia di Dati Trattati</h2>
        <p>Il sistema raccoglie unicamente i dati necessari alla creazione e gestione del profilo utente. Nello specifico:</p>
        <ul>
            <li><strong>Dati di Registrazione:</strong> Nickname, indirizzo email e password.</li>
            <li><strong>Dati di Profilazione Tecnica:</strong> Fotoprofilo e data di creazione dell'account.</li>
            <li><strong>Dati di Navigazione:</strong> Indirizzi IP, log di accesso e identificativi di sessione (PHPSESSID).</li>
        </ul>

        <h2>3. Finalità e Base Giuridica</h2>
        <p>Il trattamento è finalizzato esclusivamente alla fornitura dei servizi richiesti dall'utente (registrazione, partecipazione alla community, pubblicazione di commenti). La base giuridica del trattamento è costituita dall'esecuzione di un contratto di cui l'interessato è parte o dall'esecuzione di misure precontrattuali.</p>

        <h2>4. Sicurezza dei Dati</h2>
        <p>Vengono adottate misure di sicurezza tecniche e organizzative idonee a garantire un livello di sicurezza adeguato al rischio. In particolare, le password degli utenti sono sottoposte a processo di hashing tramite appostiti algoritmi rendendo le credenziali illeggibili anche in caso di accesso non autorizzato al database.</p>

        <h2>5. Conservazione dei Dati</h2>
        <p>I dati personali saranno conservati per il solo tempo necessario all'espletamento dei servizi. In caso di richiesta esplicita di cancellazione, i dati saranno rimossi in modo definitivo e irreversibile dai nostri sistemi server.</p>

        <h2>6. Diritti dell'Utente</h2>
        <p>L'utente dispone dei diritti sanciti dagli artt. 15-22 del GDPR, tra cui il diritto di accesso, rettifica, cancellazione (diritto all'oblio) e limitazione del trattamento. Le richieste possono essere inoltrate via email o tramite i canali di assistenza previsti nella Dashboard.</p>
    </article>
</main>
</body>
</html>