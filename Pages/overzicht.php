<?php
$activePage = 'overzicht';

// require_once __DIR__ . '/../src/bootstrap.php';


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
                <div class="BreadCrumb">
                    <p>TEAMBEHEER / [TEAM NAAM]</p>
                    <p>[Naam] · Team admin</p>
                </div>
            </div>
            <p class="Alt">JOUW TEAM IN BEELD</p>
            <h1>Samen werken aan balans.</h1>
            <!-- change with php later -->
            <p>Hogeschool Utrecht · Groepsinzichten over 8 – 14 december</p>
            <div class="DropDown">
                <!-- ▴ up symbol for later use -->
                <button class="btn__Dropdown">
                    8 – 14 december  ▾
                </button>
                <button class="btn__Dropdown">
                    Alle groepen  ▾
                </button>
            </div>
            <div class="info_area_A">
                <div>
                    <p>TEAMLEDEN</p>
                    <h1>128</h1>
                    <p>Actieve lidmaatschappen</p>
                </div>
                <div>
                    <p>DEELNAME</p>
                    <h1>75%</h1>
                    <p>96 van 128 leden deden mee</p>
                </div>
                <div>
                    <p>GROEPSGEMIDDELDE</p>
                    <h1>73 / 100</h1>
                    <p>Voldoende · alleen geaggregeerd</p>
                </div>
            </div>
            <div class="info_area_B">
                <div class="team_graph">
                    <h1>73 / 100</h1>
                    <div class="graph_area">
                        <div class="graph">
                            <p>Werk & studie</p>
                            <div class="Bar">
                                <div class="PercentBar_A"></div>
                            </div>
                        </div>
                        <div class="graph">
                            <p>Sport & beweging</p>
                            <div class="Bar">
                                <div class="PercentBar_B"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="info">
                    <h1>Inzicht zonder mee te kijken.</h1>
                    <p>Je ziet geen persoonlijke antwoorden, scores of individuele deelname.</p>
                    <p>Kleine groepen worden afgeschermd om herkenning te voorkomen.</p>
                    <p>Privacygrens: 10 deelnemers. Ontwerpkeuze, te toetsen aan het PvE.</p>
                </div>
            </div>
            <div class="groups">
                <h1>Groepen binnen je team</h1>
                <div class="categories">
                    <p>Groep</p>
                    <p>Leden</p>
                    <p>Deelnemers</p>
                    <p>Gemiddelde</p>
                </div>
                <div class="Elements">
                    <p>Groep</p>
                    <p>Leden</p>
                    <p>Deelnemers</p>
                    <p>Gemiddelde</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>