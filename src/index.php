<?php
$host = getenv('DB_HOST');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');

$valore = null;
$errore = null;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare('SELECT valore FROM impostazioni WHERE nome = :nome');
    $stmt->execute(['nome' => 'messaggio']);
    $valore = $stmt->fetchColumn();
} catch (PDOException $e) {
    $errore = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Nginx + PHP + MySQL</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 60px auto; }
        .box { padding: 20px; border-radius: 8px; background: #eef6ee; }
        .err { background: #fbeaea; }
    </style>
</head>
<body>
    <h1>Valore dal database</h1>
    <?php if ($errore): ?>
        <div class="box err">Errore di connessione: <?= htmlspecialchars($errore) ?></div>
    <?php elseif ($valore === false): ?>
        <div class="box err">Variabile non trovata nella tabella.</div>
    <?php else: ?>
        <div class="box"><?= htmlspecialchars($valore) ?></div>
    <?php endif; ?>
</body>
</html>