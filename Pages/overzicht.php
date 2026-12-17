<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('team_admin');
$activePage = 'overzicht';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teamoverzicht</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="team-admin-layout team-admin-dashboard-layout">
        <?php require __DIR__ . '/Components/TeamAdminSidebar.php'; ?>

        <main class="team-admin-content team-admin-dashboard">
            <header class="teams-page__header">
                <div class="teams-page__breadcrumb" aria-label="Breadcrumb">
                    <span>Teambeheer</span>
                    <span aria-hidden="true">/</span>
                    <span>Hogeschool Utrecht</span>
                </div>
                <p class="teams-page__account"><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Team admin</p>
            </header>

            <section class="teams-page__intro" aria-labelledby="team-dashboard-title">
                <h1 id="team-dashboard-title">Samen werken aan balans.</h1>
                <p>Hogeschool Utrecht · Groepsinzichten over 8 – 14 december</p>
            </section>

            <div class="team-dashboard-filters" aria-label="Overzicht filters">
                <button type="button">8 – 14 december <span aria-hidden="true">⌄</span></button>
                <button type="button">Alle groepen <span aria-hidden="true">⌄</span></button>
            </div>

            <section class="team-dashboard-stats" aria-label="Teamstatistieken">
                <article class="team-dashboard-stat">
                    <p>Teamleden</p>
                    <strong>128</strong>
                    <span>Actieve lidmaatschappen</span>
                </article>
                <article class="team-dashboard-stat">
                    <p>Deelname</p>
                    <strong>75%</strong>
                    <span>96 van 128 leden deden mee</span>
                </article>
                <article class="team-dashboard-stat">
                    <p>Groepsgemiddelde</p>
                    <strong>73 / 100</strong>
                    <span>Voldoende · alleen geaggregeerd</span>
                </article>
            </section>

            <section class="team-dashboard-insights" aria-label="Groepsinzichten">
                <article class="team-dashboard-scores">
                    <h2>Waar staat je team?</h2>
                    <div class="team-dashboard-scores__list">
                        <div class="team-dashboard-score">
                            <span>Werk &amp; studie</span>
                            <div class="team-dashboard-score__track" role="meter" aria-label="Werk en studie" aria-valuemin="0" aria-valuemax="100" aria-valuenow="68">
                                <span class="is-amber" style="--score: 68%"></span>
                            </div>
                            <strong>68</strong>
                        </div>
                        <div class="team-dashboard-score">
                            <span>Sport &amp; beweging</span>
                            <div class="team-dashboard-score__track" role="meter" aria-label="Sport en beweging" aria-valuemin="0" aria-valuemax="100" aria-valuenow="76">
                                <span style="--score: 76%"></span>
                            </div>
                            <strong>76</strong>
                        </div>
                        <div class="team-dashboard-score">
                            <span>Voeding</span>
                            <div class="team-dashboard-score__track" role="meter" aria-label="Voeding" aria-valuemin="0" aria-valuemax="100" aria-valuenow="70">
                                <span class="is-amber" style="--score: 70%"></span>
                            </div>
                            <strong>70</strong>
                        </div>
                        <div class="team-dashboard-score">
                            <span>Alcohol</span>
                            <div class="team-dashboard-score__track" role="meter" aria-label="Alcohol" aria-valuemin="0" aria-valuemax="100" aria-valuenow="82">
                                <span style="--score: 82%"></span>
                            </div>
                            <strong>82</strong>
                        </div>
                        <div class="team-dashboard-score">
                            <span>Roken &amp; drugs</span>
                            <div class="team-dashboard-score__track" role="meter" aria-label="Roken en drugs" aria-valuemin="0" aria-valuemax="100" aria-valuenow="65">
                                <span class="is-amber" style="--score: 65%"></span>
                            </div>
                            <strong>65</strong>
                        </div>
                        <div class="team-dashboard-score">
                            <span>Slaap</span>
                            <div class="team-dashboard-score__track" role="meter" aria-label="Slaap" aria-valuemin="0" aria-valuemax="100" aria-valuenow="77">
                                <span style="--score: 77%"></span>
                            </div>
                            <strong>77</strong>
                        </div>
                    </div>
                </article>

                <aside class="team-dashboard-privacy" aria-labelledby="team-dashboard-privacy-title">
                    <h2 id="team-dashboard-privacy-title">Inzicht zonder mee te kijken.</h2>
                    <p>Je ziet geen persoonlijke antwoorden, scores of individuele deelname.</p>
                    <p>Kleine groepen worden afgeschermd om herkenning te voorkomen.</p>
                    <small>Privacygrens: 10 deelnemers. Ontwerpkeuze, te toetsen aan het PvE.</small>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>
