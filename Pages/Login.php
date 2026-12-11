<!DOCTYPE html>
<html lang="en">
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
        <form class="Beheerder_inloggen" method="post" action="logic/verwerk_login.php">
            <span class="Alt"><p>BEHEEROMGEVING</p></span>
            <h3>Welkom terug.</h3>
            <p class="SubText">Log in met je beheerdersaccount.</p>
            <label for="E-mail">Zakelijke E-mail</label>
                <input name="E_mail" class="input_field--primary" type="text" id="E-mail" placeholder="Vul hier uw E-mail adres in...">
            <label for="password">Wachtwoord</label>
                <input name="Password" class="input_field--primary" type="password" id="password" placeholder="Vul hier uw wachtwoord in...">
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