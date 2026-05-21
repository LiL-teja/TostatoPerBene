<?php session_start(); ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Disclosure Tecnologica | Tostato Per Bene</title>
    <style>
        .doc-container { background: white; padding: 50px; border: 1px solid var(--border); border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .doc-section { margin-bottom: 35px; }
        .doc-section h2 { font-size: 1.4rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; color: #111; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .doc-section p { line-height: 1.8; text-align: justify; color: #333; }
        .legal-note { font-style: italic; border-left: 3px solid var(--accent); padding-left: 20px; margin: 30px 0; color: #555; }
    </style>
</head>
<body>

<header>
    <?php 
        $home_link = isset($_SESSION['id_utente']) ? 'dashboard.php' : 'index.php'; 
    ?>
    <a href="<?php echo $home_link; ?>" class="logo">TOSTATO <span>PER BENE</span></a>
    <div class="nav-icons">
        <a href="javascript:history.back()" style="text-decoration: none; font-size: 24px; color: var(--accent); font-weight: bold;">←</a>
    </div>
</header>

<main style="max-width: 900px; padding: 60px 20px;">
    <div class="doc-container">
        <h1 style="font-size: 2.2rem; margin-bottom: 10px; text-align: center;">Dichiarazione sull'Utilizzo di Sistemi di Intelligenza Artificiale</h1>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 50px;">Versione 2.0 | Standard di Trasparenza Editoriale</p>

        <section class="doc-section">
            <h2>1. Scopo e Ambito di Applicazione</h2>
            <p>La presente dichiarazione definisce i protocolli adottati dalla piattaforma **Tostato Per Bene** in merito all'integrazione di sistemi di Intelligenza Artificiale (IA) nei flussi di lavoro editoriali e creativi. Il Titolare riconosce l'importanza della trasparenza come pilastro del rapporto di fiducia con l'utente finale.</p>
        </section>

        <section class="doc-section">
            <h2>2. Protocollo di Generazione Visiva</h2>
            <p>Tutte le risorse grafiche e fotografiche presenti sul sito, laddove non espressamente attribuite a fotografi umani o archivi stock, sono il risultato di processi di sintesi algoritmica. Utilizziamo modelli di diffusione latente per la creazione di immagini atte a esemplificare concetti gastronomici, atmosfere urbane e contesti di Street Food. Tale scelta è dettata dalla volontà di offrire un'esperienza estetica d'avanguardia senza compromettere l'originalità dei temi trattati.</p>
        </section>

        <section class="doc-section">
            <h2>3. Supporto Linguistico e Sintattico</h2>
            <p>I testi pubblicati possono essere sottoposti a processi di revisione tramite modelli linguistici di grandi dimensioni (LLM). Tali sistemi intervengono esclusivamente nelle seguenti fasi: correzione orto-sintattica, ottimizzazione della leggibilità, strutturazione logica dei paragrafi e analisi dei metadati SEO. È escluso l'utilizzo di IA per la generazione automatica di opinioni critiche, valutazioni sensoriali o resoconti di esperienze dirette, i quali restano di esclusiva proprietà intellettuale e responsabilità degli autori umani.</p>
        </section>

        <div class="legal-note">
            "L'Intelligenza Artificiale agisce come strumento di potenziamento tecnico, ma l'indirizzo creativo, la validazione dei fatti e la responsabilità editoriale finale risiedono inderogabilmente nell'essere umano."
        </div>

        <section class="doc-section">
            <h2>4. Verifica e Fact-Checking</h2>
            <p>Nonostante l'ausilio tecnologico, **Tostato Per Bene** si impegna a verificare manualmente ogni informazione riportata. L'utente è consapevole che l'utilizzo dell'IA è finalizzato al miglioramento della forma espositiva e non alla creazione di contenuti fittizi che possano indurre in errore il consumatore o il lettore riguardo alla qualità di esercizi commerciali o prodotti alimentari.</p>
        </section>
    </div>
</main>
</body>
</html>