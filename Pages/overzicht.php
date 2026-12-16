<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('team_admin');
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
            <header class="teams-page__header">
                <div class="teams-page__breadcrumb" aria-label="Breadcrumb">
                    <span>TEAMBEHEER</span>
                    <span aria-hidden="true">/</span>
                    <span>Vitaal</span>
                </div>
                <p class="teams-page__account"><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Team admin</p>
            </header>

            <section class="teams-page__intro" aria-labelledby="teams-page-title">
                <h1 id="teams-page-title">Samen werken aan balans..</h1>
                <p>Beheer organisaties, teambeheerders en toegang tot de gezondheidsmeter.</p>
            </section>
            <!-- change with php later -->
            <div class="Overzicht">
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
                        <h2>Actieve lidmaatschappen</h2>
                    </div>
                    <div>
                        <p>DEELNAME</p>
                        <h1>75%</h1>
                        <h2>96 van 128 leden deden mee</h2>
                    </div>
                    <div>
                        <p>GROEPSGEMIDDELDE</p>
                        <h1>73 / 100</h1>
                        <h2>Voldoende · alleen geaggregeerd</h2>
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
                            <div class="graph">
                                <p>Voeding</p>
                                <div class="Bar">
                                    <div class="PercentBar_A"></div>
                                </div>
                            </div>
                            <div class="graph">
                                <p>Alcohol</p>
                                <div class="Bar">
                                    <div class="PercentBar_B"></div>
                                </div>
                            </div>
                            <div class="graph">
                                <p>Roken & drugs</p>
                                <div class="Bar">
                                    <div class="PercentBar_A"></div>
                                </div>
                            </div>
                            <div class="graph">
                                <p>Slaap</p>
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
            </div>
        </main>
    </div>
</body>
</html>