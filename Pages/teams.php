<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('super_admin');
$activePage = 'teams';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teams</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="super-admin-layout teams-layout">
        <?php require __DIR__ . '/Components/superAdminSidebar.php'; ?>

        <main class="super-admin-content teams-page">
            <header class="teams-page__header">
                <div class="teams-page__breadcrumb">
                    <span>Platformbeheer</span>
                    <span>/</span>
                    <span>Vitaal</span>
                </div>
                <p class="teams-page__account"><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Super admin</p>
            </header>

            <section class="teams-page__intro">
                <p class="teams-page__eyebrow">Platformbeheer</p>
                <h1 id="teams-page-title">Alle teams. Eén overzicht.</h1>
                <p>Beheer organisaties, teambeheerders en toegang tot de gezondheidsmeter.</p>
            </section>

            <section class="teams-stats">
                <article class="teams-stat">
                    <p>Actieve teams</p>
                    <strong>24</strong>
                    <span>Scholen en organisaties</span>
                </article>
                <article class="teams-stat">
                    <p>Gebruikers</p>
                    <strong>1.842</strong>
                    <span>Lid van een actief team</span>
                </article>
                <article class="teams-stat">
                    <p>Uitnodigingen</p>
                    <strong>8</strong>
                    <span>Nog niet geaccepteerd</span>
                </article>
            </section>

            <div class="teams-toolbar">
                <label class="teams-search">
                    <span class="visually-hidden">Zoek op team of organisatie</span>
                    <input type="search" placeholder="Zoek op team of organisatie...">
                </label>
                <button class="teams-button" type="button">+ Nieuw team</button>
            </div>

            <section class="teams-table-card">
                <div class="teams-table-scroll">
                    <table class="teams-table">
                        <thead>
                            <tr>
                                <th scope="col">Team</th>
                                <th scope="col">Team admin</th>
                                <th scope="col">Leden</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actie</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Hogeschool Utrecht</th>
                                <td>Sanne de Vries</td>
                                <td>128</td>
                                <td>Actief</td>
                                <td><a href="#team-hogeschool-utrecht">Beheren</a></td>
                            </tr>
                            <tr>
                                <th scope="row">Studio Noord</th>
                                <td>David Meijer</td>
                                <td>42</td>
                                <td>Actief</td>
                                <td><a href="#team-studio-noord">Beheren</a></td>
                            </tr>
                            <tr>
                                <th scope="row">ROC Midden</th>
                                <td>Fatima El Idrissi</td>
                                <td>310</td>
                                <td>Actief</td>
                                <td><a href="#team-roc-midden">Beheren</a></td>
                            </tr>
                            <tr>
                                <th scope="row">Gemeente Amersfoort</th>
                                <td>Eva de Groot</td>
                                <td>85</td>
                                <td>Actief</td>
                                <td><a href="#team-gemeente-amersfoort">Beheren</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav class="teams-pagination" aria-label="Paginering">
                    <span>1–4 van 24 teams</span>
                    <div>
                        <a href="#vorige-pagina" aria-label="Vorige pagina">‹</a>
                        <a class="is-current" href="#pagina-1" aria-current="page">1</a>
                        <a href="#pagina-2">2</a>
                        <a href="#pagina-3">3</a>
                        <span aria-hidden="true">…</span>
                        <a href="#pagina-6">6</a>
                        <a href="#volgende-pagina" aria-label="Volgende pagina">›</a>
                    </div>
                </nav>
            </section>

            <section class="teams-bottom">
                <form class="teams-create-card">
                    <h2>Nieuw team</h2>
                    <label for="team-name">Teamnaam</label>
                    <input id="team-name" name="team-name" type="text" placeholder="Bijvoorbeeld ROC Oost">
                    <label for="team-admin-email">E-mail team admin</label>
                    <input id="team-admin-email" name="team-admin-email" type="email" placeholder="beheerder@organisatie.nl">
                    <button class="teams-button" type="button">Team maken en admin uitnodigen</button>
                </form>

                <aside class="teams-privacy-card">
                    <h2>Toegang beheren.<br>Niet meekijken.</h2>
                    <p>Je beheert alle teams, de vragen en artikelen. Ook als super admin zie je geen individuele gezondheidsgegevens.</p>
                    <p>Team pauzeren of verwijderen vraagt om een bevestiging. Teamleden worden geïnformeerd.</p>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>