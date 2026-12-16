<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$loginError = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="LoginPage">
        <div class="Merkpaneel">
            <div class="Logo">
                <h1>Vitaal</h1>
                <p>GEZOND MET AANDACHT</p>
            </div>
            <h4>
               Ruimte voor  <br>
               een gezonder <br>
               team.
            </h4>
            <p>De omgeving voor teambeheerders en de aanbieder van <br>
                de gezondheidsmeter.</p>
            <div Class="TextArea">
                <h2>Samen inzicht. Persoonlijk privé.</h2>
                <p>Beheerders zien alleen groepsgemiddelden. De antwoorden en scores van een gebruiker blijven van de gebruiker.</p>
            </div>
        </div>
        <form class="Beheerder_inloggen" method="post" action="../login">
            <span class="Alt"><p>BEHEEROMGEVING</p></span>
            <h3>Welkom terug.</h3>
            <p class="SubText">Log in met je beheerdersaccount.</p>
            <?php if ($loginError !== null): ?>
                <p class="SubText" role="alert"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="E-mail">Zakelijke E-mail</label>
                <input name="username" class="input_field--primary" id="E-mail" placeholder="Vul hier uw E-mail adres in..." autocomplete="username" required>
            <label for="password">Wachtwoord</label>
                <input name="password" class="input_field--primary" type="password" id="password" placeholder="Vul hier uw wachtwoord in..." autocomplete="current-password">
            <a href="#">Wachtwoord vergeten?</a>
            <input class="btn__primary" type="submit" value="Veilig inloggen">
            <div Class="TextArea">
                <h2>Samen inzicht. Persoonlijk privé.</h2>
                <p>Beheerders zien alleen groepsgemiddelden. De antwoorden en scores van een gebruiker blijven van de gebruiker.</p>
            </div>
            <p class="SubText">Gebruiker? Open de Vitaal-app..</p>
        </form>
    </div>
</body>
</html>