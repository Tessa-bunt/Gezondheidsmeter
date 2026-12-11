<?php

require_once __DIR__ . '/../../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = '';
$password = '';

if (isset($_POST['E_mail'])) {
    $username = trim($_POST['E_mail']);
}

if (isset($_POST['Password'])) {
    $password = $_POST['Password'];
}

if ($username === '' || $password === '') {
    header('Location: ../Login.php?error=' . urlencode('Vul je E_mail en wachtwoord in.'));
    exit;
} else {
    //temporary sql
    $sql = 'SELECT username FROM gm_users WHERE username = :username';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':username' => $username]);
    $Data = $stmt->fetch(PDO::FETCH_ASSOC);

    header('Location: ../Login.php?=' . urlencode(htmlspecialchars($Data["username"])));
    exit;
}



try {
    $user = $authService->login($username, $password);
    header('Location: ' . ($user->isAdmin ? 'admin/admin-home.php' : 'partij-home.php'));
    exit;
} catch (Exception $exception) {
    header('Location: login.php?error=' . urlencode('De gebruikersnaam of het wachtwoord is onjuist.'));
    exit;
}
