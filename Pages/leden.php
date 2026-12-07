<?php
$activePage = 'leden';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="team-admin-layout">
        <?php require __DIR__ . '/Components/TeamAdminSidebar.php'; ?>

        <main class="team-admin-content">
            <div class="Contextbalk">
                <div class="directory">
                    <p>TEAMBEHEER / [TEAM NAAM]</p>
                    <p>[Naam] · Team admin</p>
                </div>
            </div>
            <p class="Alt">JOUW TEAM IN BEELD</p>
            <h1>Een team begint bij mensen.</h1>
            <p>Beheer lidmaatschappen en uitnodigingen, niet de gezondheid van individuele leden.</p>
            <div class="Search">
                <input type="text" placeholder="Zoek op naam of e-mailadres…" id="SearchEmail">
                <button class="btn__Small">+ Lid uitnodigen</button>
            </div>
            <div class="leden_area">
                <h1>Leden · #</h1>
                <div class="Leden">
                    <div class="categories">
                        <p>Groep</p>
                        <p>Leden</p>
                        <p>Deelnemers</p>
                        <p>Gemiddelde</p>
                        <p>Gemiddelde</p>
                    </div>
                    <div class="Elements">
                        <p>Groep</p>
                        <p>Leden</p>
                        <p>Deelnemers</p>
                        <p>Gemiddelde</p>
                        <p>Gemiddelde</p>
                    </div>
                    <div class="Elements">
                        <p>Groep</p>
                        <p>Leden</p>
                        <p>Deelnemers</p>
                        <p>Gemiddelde</p>
                        <p>Gemiddelde</p>
                    </div>
                    <div class="Elements">
                        <p>Groep</p>
                        <p>Leden</p>
                        <p>Deelnemers</p>
                        <p>Gemiddelde</p>
                        <p>Gemiddelde</p>
                    </div>
                    <div class="Elements">
                        <p>Groep</p>
                        <p>Leden</p>
                        <p>Deelnemers</p>
                        <p>Gemiddelde</p>
                        <p>Gemiddelde</p>
                    </div>
                </div>
            </div>
            <div class="invite">
                <h1>Samen deelnemen</h1>
                <button class="btn__invite">Genereer link</button>
                <p>Een lid verwijderen trekt alleen teamtoegang in. Persoonlijke gezondheidsgegevens blijven privé.</p>
                <p>Geen persoonlijke gezondheidsgegevens in deze lijst.</p>
            </div>
        </main>
    </div>
</body>
</html>