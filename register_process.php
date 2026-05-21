<?php
ini_set('display_errors', 0);
error_reporting(0);

include('db_config.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit();
}

// ── 1. RECUPERO CAMPI ────────────────────────────────────────────────────────
$nickname      = trim($_POST['nickname']  ?? '');
$email         = trim($_POST['email']     ?? '');
$password      = $_POST['password']       ?? '';
$dataCreazione = trim($_POST['dataCreazione'] ?? '');
$privacy_ok    = isset($_POST['privacy']);

// ── 2. CAMPI OBBLIGATORI ─────────────────────────────────────────────────────
// Impedisce inserimenti nulli nel DB e query inutili.
if (empty($nickname) || empty($email) || empty($password)) {
    header("Location: signup.php?msg=error_fields");
    exit();
}

// ── 3. PRIVACY (obbligo GDPR) ────────────────────────────────────────────────
if (!$privacy_ok) {
    header("Location: signup.php?msg=error_privacy");
    exit();
}

// ── 4. NICKNAME — solo sanitizzazione sicurezza ──────────────────────────────
// Blocca caratteri usati in XSS e SQL injection.
// Lunghezza e formato estetico sono già validati lato client.
if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $nickname)) {
    header("Location: signup.php?msg=error_fields");
    exit();
}

// ── 5. EMAIL — formato base ───────────────────────────────────────────────────
// Impedisce di salvare nel DB valori che non sono email (es. stringa vuota
// passata con spazi, o testo senza @). Coincidenza con conferma: UX → client.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: signup.php?msg=error_fields");
    exit();
}

// ── 6. PASSWORD — solo hashing ───────────────────────────────────────────────
// Le regole di forza (lunghezza, maiuscole, simboli) sono UX → client.
// L'unica cosa che conta server-side è che venga hashata prima del salvataggio.
$hashed_password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// ── 7. DATA CREAZIONE — fallback sicuro ──────────────────────────────────────
$data_sql = "NOW()";
if (!empty($dataCreazione)) {
    $dt = DateTime::createFromFormat('Y-m-d H:i:s', $dataCreazione);
    if ($dt !== false) {
        $data_sql = "'" . $dt->format('Y-m-d H:i:s') . "'";
    }
}

// ── 8. IMMAGINE PROFILO — MIME reale obbligatorio ────────────────────────────
// Il tipo MIME dichiarato dal browser è falsificabile: un file .php rinominato
// in .jpg passerebbe un controllo sull'estensione. finfo legge i magic bytes reali.
$nome_immagine = "default.jpg";

if (isset($_FILES['immagine_profilo']) && $_FILES['immagine_profilo']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowed_exts  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $max_size      = 5 * 1024 * 1024;

    $file_tmp  = $_FILES['immagine_profilo']['tmp_name'];
    $file_size = $_FILES['immagine_profilo']['size'];
    $ext       = strtolower(pathinfo($_FILES['immagine_profilo']['name'], PATHINFO_EXTENSION));

    $finfo     = finfo_open(FILEINFO_MIME_TYPE);
    $mime_real = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);

    if (in_array($mime_real, $allowed_types) && in_array($ext, $allowed_exts) && $file_size <= $max_size) {
        $cartella = 'img/upload/profile/';
        if (!is_dir($cartella)) mkdir($cartella, 0755, true);
        $nome_immagine = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file_tmp, $cartella . $nome_immagine)) {
            $nome_immagine = "default.jpg";
        }
    }
}

// ── 9. UNICITÀ NICKNAME / EMAIL ───────────────────────────────────────────────
// Richiede accesso al DB: impossibile farlo lato client in modo affidabile.
$check = $conn->prepare("SELECT id FROM utente WHERE nickname = ? OR email = ? LIMIT 1");
$check->bind_param("ss", $nickname, $email);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    $check->close();
    header("Location: signup.php?msg=error_db");
    exit();
}
$check->close();

// ── 10. INSERIMENTO — prepared statement ─────────────────────────────────────
$sql  = "INSERT INTO utente (nickname, email, password, fotoprofilo, dataCreazione, ruolo)
         VALUES (?, ?, ?, ?, $data_sql, 'utente')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $nickname, $email, $hashed_password, $nome_immagine);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: login.php?msg=reg_ok");
    exit();
} else {
    $stmt->close();
    header("Location: signup.php?msg=error_db");
    exit();
}
?>