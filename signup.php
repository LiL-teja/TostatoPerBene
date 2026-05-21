<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Registrati | Tostato Per Bene</title>
    <style>
        /* --- VALIDAZIONE PASSWORD --- */
        .password-rules {
            margin-top: 10px;
            padding: 12px 14px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid var(--border);
            display: none;
        }
        .password-rules.visible {
            display: block;
        }
        .rule {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #999;
            margin-bottom: 5px;
            transition: color 0.2s;
        }
        .rule:last-child { margin-bottom: 0; }
        .rule .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #ccc;
            flex-shrink: 0;
            transition: background 0.2s;
        }
        .rule.ok { color: #28a745; }
        .rule.ok .dot { background: #28a745; }
        .rule.fail { color: #dc3545; }
        .rule.fail .dot { background: #dc3545; }

        /* --- ERRORI CAMPO --- */
        .field-error {
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
            display: none;
            font-weight: 500;
        }
        .field-error.visible { display: block; }

        /* Input stato errore */
        .form-group input.input-error {
            border-color: #dc3545;
            background: #fff8f8;
        }
        .form-group input.input-ok {
            border-color: #28a745;
        }

        /* --- FORZA PASSWORD --- */
        .strength-bar-wrap {
            display: none;
            margin-top: 8px;
            height: 4px;
            background: #eee;
            border-radius: 2px;
            overflow: hidden;
        }
        .strength-bar-wrap.visible { display: block; }
        .strength-bar {
            height: 100%;
            border-radius: 2px;
            transition: width 0.3s, background 0.3s;
            width: 0%;
        }

        /* --- CHECKBOX PRIVACY --- */
        .privacy-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
            padding: 14px;
            background: #f8f9fa;
            border: 1px solid var(--border);
            border-radius: 8px;
        }
        .privacy-row input[type="checkbox"] {
            width: 18px; height: 18px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: var(--accent);
            flex-shrink: 0;
        }
        .privacy-row input[type="checkbox"]:disabled {
            cursor: not-allowed;
            opacity: 0.4;
        }
        .privacy-label {
            font-size: 13px;
            color: #444;
            line-height: 1.5;
        }
        .privacy-label a {
            color: var(--accent);
            font-weight: 700;
            text-decoration: none;
        }
        .privacy-label a:hover { text-decoration: underline; }
        .privacy-hint {
            font-size: 11px;
            color: #999;
            display: block;
            margin-top: 3px;
            font-style: italic;
        }
        .privacy-hint.opened { display: none; }

        /* --- BANNER ERRORI SERVER --- */
        .server-error {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
        }
        .server-error.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .server-error.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        /* Bottone disabilitato */
        .btn-auth:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">Tostato <span>Per Bene</span></a>
</header>

<div class="auth-page-container">
    <div class="auth-image-side">
        <img src="img/page/sing.png" alt="Crea Account">
    </div>

    <div class="auth-form-side">
        <div class="form-box">
            <h2 style="margin-bottom: 24px;">Crea Account</h2>

            <?php
                $msg_type = '';
                $msg_text = '';
                if (isset($_GET['msg'])) {
                    switch ($_GET['msg']) {
                        case 'error_match':
                            $msg_type = 'error'; $msg_text = 'Email o password non coincidono.'; break;
                        case 'error_db':
                            $msg_type = 'error'; $msg_text = 'Nickname o email già in uso. Scegli altri dati.'; break;
                        case 'error_pass':
                            $msg_type = 'error'; $msg_text = 'La password non rispetta i requisiti di sicurezza.'; break;
                        case 'error_privacy':
                            $msg_type = 'error'; $msg_text = 'Devi accettare la Privacy Policy per registrarti.'; break;
                        case 'error_fields':
                            $msg_type = 'error'; $msg_text = 'Compila tutti i campi obbligatori.'; break;
                    }
                }
                if ($msg_type): ?>
                <div class="server-error <?php echo $msg_type; ?>"><?php echo htmlspecialchars($msg_text); ?></div>
            <?php endif; ?>

            <form id="signup-form" action="register_process.php" method="POST" enctype="multipart/form-data" novalidate>

                <!-- NICKNAME -->
                <div class="form-group">
                    <label>Nickname</label>
                    <input type="text" name="nickname" id="nickname" placeholder="Il tuo nome pubblico" autocomplete="username">
                    <span class="field-error" id="err-nickname"></span>
                </div>

                <!-- EMAIL -->
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="email" placeholder="esempio@mail.com" autocomplete="email">
                    <span class="field-error" id="err-email"></span>
                </div>

                <!-- CONFERMA EMAIL -->
                <div class="form-group">
                    <label>Conferma Email</label>
                    <input type="email" name="email_confirm" id="email_confirm" placeholder="Ripeti email">
                    <span class="field-error" id="err-email-confirm"></span>
                </div>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" autocomplete="new-password">
                    <div class="strength-bar-wrap" id="strength-wrap">
                        <div class="strength-bar" id="strength-bar"></div>
                    </div>
                    <div class="password-rules" id="pw-rules">
                        <div class="rule" id="r-len"><span class="dot"></span>Tra 6 e 16 caratteri</div>
                        <div class="rule" id="r-lower"><span class="dot"></span>Almeno una lettera minuscola</div>
                        <div class="rule" id="r-upper"><span class="dot"></span>Almeno una lettera maiuscola</div>
                        <div class="rule" id="r-num"><span class="dot"></span>Almeno un numero</div>
                        <div class="rule" id="r-sym"><span class="dot"></span>Almeno un simbolo (!@#$%^&*_\-+=)</div>
                        <div class="rule" id="r-space"><span class="dot"></span>Nessuno spazio</div>
                    </div>
                    <span class="field-error" id="err-password"></span>
                </div>

                <!-- CONFERMA PASSWORD -->
                <div class="form-group">
                    <label>Conferma Password</label>
                    <input type="password" name="password_confirm" id="password_confirm" placeholder="Ripeti password" autocomplete="new-password">
                    <span class="field-error" id="err-password-confirm"></span>
                </div>

                <!-- FOTO PROFILO -->
                <div class="form-group">
                    <label>Immagine Profilo <span style="color:#999; font-weight:400;">(opzionale)</span></label>
                    <input type="file" name="immagine_profilo" id="immagine_profilo" accept="image/jpeg,image/png,image/gif,image/webp">
                    <span class="field-error" id="err-foto"></span>
                </div>

                <!-- DATA CREAZIONE (nascosta, compilata da JS) -->
                <input type="hidden" name="dataCreazione" id="dataCreazione">

                <!-- PRIVACY CHECKBOX -->
                <div class="privacy-row">
                    <input type="checkbox" name="privacy" id="privacy-check" disabled>
                    <div class="privacy-label">
                        Ho letto e accetto la
                        <a href="privacy.php" id="privacy-link" target="_blank">Privacy Policy</a>
                        <span class="privacy-hint" id="privacy-hint">Apri prima il link per poter spuntare</span>
                    </div>
                </div>
                <span class="field-error" id="err-privacy"></span>

                <button type="submit" class="btn-auth" id="submit-btn">Registrati</button>
            </form>

            <div class="auth-switch">
                Hai già un account? <a href="login.php">Accedi</a>
            </div>
        </div>
    </div>
</div>

<!-- MODALE UTENTE NON LOGGATO -->
<div class="modal" id="authModal">
    <div class="modal-content">
        <h2>Unisciti alla crew</h2>
        <p>Devi farti un account per interagire.</p>
        <a href="login.php" class="m-btn m-primary">Accedi ora</a>
        <a href="signup.php" class="m-btn m-secondary">Registrati</a>
        <button id="close" style="background:none; border:none; color:gray; cursor:pointer; margin-top:15px;">Chiudi</button>
    </div>
</div>

<script>
// --- SETUP ---
document.getElementById('dataCreazione').value = new Date().toISOString().slice(0, 19).replace('T', ' ');

// Regex caratteri speciali sicuri (simboli permessi)
const SAFE_SYMBOLS = /[!@#$%^&*_\-+=]/;
// Caratteri malevoli da bloccare (quelli non sicuri)
const MALICIOUS = /[<>"'`;\\\/\(\)\[\]\{\}]/;

// --- HELPER ---
function setError(id, msg) {
    const el = document.getElementById(id);
    el.textContent = msg;
    el.classList.toggle('visible', !!msg);
}
function setInputState(inputEl, state) {
    inputEl.classList.remove('input-ok', 'input-error');
    if (state === 'ok')    inputEl.classList.add('input-ok');
    if (state === 'error') inputEl.classList.add('input-error');
}

// --- VALIDAZIONE PASSWORD ---
function checkPasswordRules(pw) {
    return {
        len:   pw.length >= 6 && pw.length <= 16,
        lower: /[a-z]/.test(pw),
        upper: /[A-Z]/.test(pw),
        num:   /[0-9]/.test(pw),
        sym:   SAFE_SYMBOLS.test(pw),
        space: !/\s/.test(pw),
        noMal: !MALICIOUS.test(pw),
    };
}

function updateRuleUI(rules) {
    const map = {
        'r-len':   rules.len,
        'r-lower': rules.lower,
        'r-upper': rules.upper,
        'r-num':   rules.num,
        'r-sym':   rules.sym,
        'r-space': rules.space,
    };
    for (const [id, ok] of Object.entries(map)) {
        const el = document.getElementById(id);
        el.classList.toggle('ok', ok);
        el.classList.toggle('fail', !ok);
    }

    // Barra forza
    const passed = Object.values(rules).filter(Boolean).length;
    const total  = Object.keys(rules).length;
    const pct    = Math.round((passed / total) * 100);
    const bar    = document.getElementById('strength-bar');
    bar.style.width = pct + '%';
    if (pct < 40) bar.style.background = '#dc3545';
    else if (pct < 75) bar.style.background = '#ffc107';
    else bar.style.background = '#28a745';
}

function isPasswordValid(pw) {
    const r = checkPasswordRules(pw);
    return r.len && r.lower && r.upper && r.num && r.sym && r.space && r.noMal;
}

const pwInput = document.getElementById('password');
pwInput.addEventListener('focus', () => {
    document.getElementById('pw-rules').classList.add('visible');
    document.getElementById('strength-wrap').classList.add('visible');
});
pwInput.addEventListener('input', () => {
    const pw = pwInput.value;
    const rules = checkPasswordRules(pw);
    updateRuleUI(rules);

    if (pw.length === 0) {
        setInputState(pwInput, '');
        setError('err-password', '');
        return;
    }
    if (rules.noMal === false) {
        setInputState(pwInput, 'error');
        setError('err-password', 'La password contiene caratteri non permessi.');
        return;
    }
    if (isPasswordValid(pw)) {
        setInputState(pwInput, 'ok');
        setError('err-password', '');
    } else {
        setInputState(pwInput, 'error');
    }

    // Ricontrolla conferma se già compilata
    const confirm = document.getElementById('password_confirm');
    if (confirm.value.length > 0) validatePasswordConfirm();
});

// --- CONFERMA PASSWORD ---
function validatePasswordConfirm() {
    const pw  = pwInput.value;
    const con = document.getElementById('password_confirm');
    if (con.value.length === 0) return true;
    if (pw !== con.value) {
        setInputState(con, 'error');
        setError('err-password-confirm', 'Le password non coincidono.');
        return false;
    }
    setInputState(con, 'ok');
    setError('err-password-confirm', '');
    return true;
}
document.getElementById('password_confirm').addEventListener('input', validatePasswordConfirm);

// --- NICKNAME ---
document.getElementById('nickname').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) {
        setInputState(this, 'error');
        setError('err-nickname', 'Il nickname è obbligatorio.');
        return;
    }
    if (val.length < 3 || val.length > 30) {
        setInputState(this, 'error');
        setError('err-nickname', 'Il nickname deve essere tra 3 e 30 caratteri.');
        return;
    }
    if (MALICIOUS.test(val)) {
        setInputState(this, 'error');
        setError('err-nickname', 'Il nickname contiene caratteri non permessi.');
        return;
    }
    setInputState(this, 'ok');
    setError('err-nickname', '');
});

// --- EMAIL ---
const emailInput = document.getElementById('email');
const emailConfirm = document.getElementById('email_confirm');

function validateEmail(el, errId) {
    const val = el.value.trim();
    if (!val) {
        setInputState(el, 'error');
        setError(errId, 'L\'email è obbligatoria.');
        return false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
        setInputState(el, 'error');
        setError(errId, 'Formato email non valido.');
        return false;
    }
    setInputState(el, 'ok');
    setError(errId, '');
    return true;
}

emailInput.addEventListener('blur', () => {
    validateEmail(emailInput, 'err-email');
    if (emailConfirm.value.length > 0) checkEmailMatch();
});
emailConfirm.addEventListener('input', checkEmailMatch);

function checkEmailMatch() {
    if (!emailConfirm.value) return;
    if (emailInput.value.trim() !== emailConfirm.value.trim()) {
        setInputState(emailConfirm, 'error');
        setError('err-email-confirm', 'Le email non coincidono.');
    } else {
        setInputState(emailConfirm, 'ok');
        setError('err-email-confirm', '');
    }
}

// --- FOTO ---
document.getElementById('immagine_profilo').addEventListener('change', function() {
    if (!this.files.length) return;
    const file = this.files[0];
    const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    const maxSize = 5 * 1024 * 1024; // 5MB

    if (!allowed.includes(file.type)) {
        setError('err-foto', 'Formato non valido. Usa JPG, PNG, GIF o WEBP.');
        this.value = '';
        return;
    }
    if (file.size > maxSize) {
        setError('err-foto', 'Immagine troppo grande. Massimo 5MB.');
        this.value = '';
        return;
    }
    setError('err-foto', '');
});

// --- PRIVACY LINK ---
// L'utente deve APRIRE il link prima di poter spuntare
const privacyLink = document.getElementById('privacy-link');
const privacyCheck = document.getElementById('privacy-check');
const privacyHint  = document.getElementById('privacy-hint');

privacyLink.addEventListener('click', () => {
    // Abilita la checkbox dopo che il link è stato cliccato
    setTimeout(() => {
        privacyCheck.disabled = false;
        privacyHint.classList.add('opened');
    }, 800); // piccolo delay per simulare apertura reale
});

// --- SUBMIT COMPLETO ---
document.getElementById('signup-form').addEventListener('submit', function(e) {
    e.preventDefault();
    let valid = true;

    // Nickname
    const nick = document.getElementById('nickname').value.trim();
    if (!nick || nick.length < 3 || nick.length > 30 || MALICIOUS.test(nick)) {
        setInputState(document.getElementById('nickname'), 'error');
        setError('err-nickname', 'Nickname non valido (3-30 caratteri, nessun carattere speciale).');
        valid = false;
    }

    // Email
    if (!validateEmail(emailInput, 'err-email')) valid = false;

    // Conferma email
    if (emailInput.value.trim() !== emailConfirm.value.trim()) {
        setInputState(emailConfirm, 'error');
        setError('err-email-confirm', 'Le email non coincidono.');
        valid = false;
    }

    // Password
    const pw = pwInput.value;
    if (!isPasswordValid(pw)) {
        setInputState(pwInput, 'error');
        setError('err-password', 'La password non rispetta tutti i requisiti.');
        document.getElementById('pw-rules').classList.add('visible');
        document.getElementById('strength-wrap').classList.add('visible');
        updateRuleUI(checkPasswordRules(pw));
        valid = false;
    }

    // Conferma password
    if (pw !== document.getElementById('password_confirm').value) {
        setInputState(document.getElementById('password_confirm'), 'error');
        setError('err-password-confirm', 'Le password non coincidono.');
        valid = false;
    }

    // Privacy
    if (!privacyCheck.checked) {
        setError('err-privacy', privacyCheck.disabled
            ? 'Devi prima aprire e leggere la Privacy Policy.'
            : 'Devi accettare la Privacy Policy per continuare.'
        );
        valid = false;
    } else {
        setError('err-privacy', '');
    }

    if (!valid) return;

    // Tutto ok: invia
    this.submit();
});
</script>

</body>
</html>