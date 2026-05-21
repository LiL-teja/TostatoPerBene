<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Accedi | Tostato Per Bene</title>
</head>
<body>
<header>
    <a href="index.php" class="logo">Tostato <span>Per Bene</span></a>
</header>
<div class="auth-page-container">
    <div class="auth-image-side"><img src="img/page/login.png" ></div>
    <div class="auth-form-side">
        <div class="form-box">
            <h2>Bentornato</h2>
            <?php if(isset($_GET['msg'])): ?>
                <div style="padding:15px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:600; 
                <?php echo ($_GET['msg']=='reg_ok') ? 'background:#d4edda; color:#155724;' : 'background:#f8d7da; color:#721c24;'; ?>">
                    <?php 
                        if($_GET['msg']=='reg_ok') echo "Registrazione ok! Accedi.";
                        if($_GET['msg']=='wrong_pass') echo "Password errata.";
                        if($_GET['msg']=='user_not_found') echo "Utente non trovato.";
                    ?>
                </div>
            <?php endif; ?>
            <form action="login_process.php" method="POST">
                <div class="form-group"><label>Nickname</label><input type="text" name="nickname" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <button type="submit" class="btn-auth">Entra</button>
            </form>
            <div class="auth-switch">Nuovo utente? <a href="signup.php">Registrati</a></div>
        </div>
    </div>
</div>
</body>
</html>